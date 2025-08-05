import { useState, useEffect, useCallback } from 'react';
import api from '@/lib/axios';
import { createEcho } from '@/lib/echo';

interface MessageReadStatus {
    messageId: string;
    readBy: Array<{
        userId: number;
        username: string;
        avatar?: string;
        readAt: Date;
    }>;
}

interface UseMessageReadStatusProps {
    roomId: string;
    currentUserId: number;
    token: string;
}

export const useMessageReadStatus = ({ roomId, currentUserId, token }: UseMessageReadStatusProps) => {
    const [messageReadStatus, setMessageReadStatus] = useState<Map<string, MessageReadStatus>>(new Map());
    const [roomMembers, setRoomMembers] = useState<any[]>([]);
    const [markedMessages, setMarkedMessages] = useState<Set<string>>(new Set());
    const [fetchedMessages, setFetchedMessages] = useState<Set<string>>(new Set());

    // Fetch room members for read status UI
    const fetchRoomMembers = useCallback(async () => {
        try {
            const response = await api.get(`/user/rooms/${roomId}/members`);
            setRoomMembers(response.data.data);
        } catch (error) {
            console.error('Error fetching room members:', error);
        }
    }, [roomId]);

    // Fetch readers for a specific message (only once per message)
    const fetchMessageReaders = useCallback(async (messageId: string) => {
        // Prevent duplicate fetches
        if (fetchedMessages.has(messageId)) {
            return;
        }

        try {
            setFetchedMessages(prev => new Set(prev).add(messageId));

            const response = await api.get(`/user/messages/${messageId}/readers`);
            const readers = response.data.data;

            setMessageReadStatus(prev => {
                const newStatus = new Map(prev);
                newStatus.set(messageId, {
                    messageId,
                    readBy: readers.map((reader: any) => ({
                        userId: reader.user_id,
                        username: reader.username || reader.name,
                        avatar: reader.avatar ? `http://localhost:8000/storage/avatar/${reader.avatar}` : null,
                        readAt: new Date(reader.read_at)
                    }))
                });
                return newStatus;
            });
        } catch (error) {
            console.error('Error fetching message readers:', error);
            // Remove from fetched set if error occurred
            setFetchedMessages(prev => {
                const newSet = new Set(prev);
                newSet.delete(messageId);
                return newSet;
            });
        }
    }, [fetchedMessages]);

    // Mark message as read (prevent duplicate API calls)
    const markMessageAsRead = useCallback(async (messageId: string) => {
        // Prevent duplicate marking
        if (markedMessages.has(messageId)) {
            return;
        }

        try {
            setMarkedMessages(prev => new Set(prev).add(messageId));
            await api.post(`/user/messages/${messageId}/read`);

            // Only fetch readers if we haven't fetched them yet
            if (!fetchedMessages.has(messageId)) {
                await fetchMessageReaders(messageId);
            }
        } catch (error) {
            console.error('Error marking message as read:', error);
            // Remove from marked set if error occurred
            setMarkedMessages(prev => {
                const newSet = new Set(prev);
                newSet.delete(messageId);
                return newSet;
            });
        }
    }, [markedMessages, fetchedMessages, fetchMessageReaders]);

    // Mark multiple messages as read when scrolling (optimized)
    const markVisibleMessagesAsRead = useCallback(async (messageIds: string[]) => {
        if (!messageIds.length) return;

        // Filter out already marked messages
        const unmarkedMessages = messageIds.filter(id => !markedMessages.has(id));
        if (!unmarkedMessages.length) return;

        try {
            // Mark messages in state first to prevent duplicate calls
            setMarkedMessages(prev => {
                const newSet = new Set(prev);
                unmarkedMessages.forEach(id => newSet.add(id));
                return newSet;
            });

            // Mark each message as read
            await Promise.all(
                unmarkedMessages.map(messageId =>
                    api.post(`/user/messages/${messageId}/read`).catch(err => {
                        console.warn(`Failed to mark message ${messageId} as read:`, err);
                        // Remove from marked set if failed
                        setMarkedMessages(prev => {
                            const newSet = new Set(prev);
                            newSet.delete(messageId);
                            return newSet;
                        });
                    })
                )
            );
        } catch (error) {
            console.error('Error marking messages as read:', error);
        }
    }, [markedMessages]);

    // Listen for real-time message read events
    useEffect(() => {
        if (!token || !roomId) return;

        const echo = createEcho(token);
        const channel = echo.channel('chat-room');

        const handleMessageRead = (event: any) => {
            console.log('📖 Message read event:', event);

            const { message_id, user_id } = event;

            // Don't update if it's the current user
            if (user_id === currentUserId) return;

            setMessageReadStatus(prev => {
                const newStatus = new Map(prev);
                const messageStatus = newStatus.get(String(message_id));

                if (messageStatus) {
                    // Check if user already in readBy list
                    const existingReader = messageStatus.readBy.find(reader => reader.userId === user_id);
                    if (!existingReader) {
                        // Find user info from room members
                        const user = roomMembers.find(member => member.id === user_id);
                        if (user) {
                            messageStatus.readBy.push({
                                userId: user_id,
                                username: user.username || user.name,
                                avatar: user.avatar ? `http://localhost:8000/storage/avatar/${user.avatar}` : null,
                                readAt: new Date()
                            });
                        }
                    }
                } else {
                    // Create new read status entry
                    const user = roomMembers.find(member => member.id === user_id);
                    if (user) {
                        newStatus.set(String(message_id), {
                            messageId: String(message_id),
                            readBy: [{
                                userId: user_id,
                                username: user.username || user.name,
                                avatar: user.avatar ? `http://localhost:8000/storage/avatar/${user.avatar}` : null,
                                readAt: new Date()
                            }]
                        });
                    }
                }

                return newStatus;
            });
        };

        channel.listen('message.read', handleMessageRead);

        return () => {
            channel.stopListening('message.read');
            echo.leave('chat-room');
        };
    }, [token, roomId, currentUserId, roomMembers]);

    // Fetch room members on mount
    useEffect(() => {
        fetchRoomMembers();
    }, [fetchRoomMembers]);

    // Get read status for a specific message
    const getMessageReadStatus = useCallback((messageId: string) => {
        return messageReadStatus.get(messageId);
    }, [messageReadStatus]);

    // Get users who haven't read the message
    const getUnreadUsers = useCallback((messageId: string) => {
        const readStatus = messageReadStatus.get(messageId);
        if (!readStatus) return roomMembers.filter(member => member.id !== currentUserId);

        const readUserIds = readStatus.readBy.map(reader => reader.userId);
        return roomMembers.filter(member =>
            member.id !== currentUserId && !readUserIds.includes(member.id)
        );
    }, [messageReadStatus, roomMembers, currentUserId]);

    // Check if message is read by specific user
    const isMessageReadByUser = useCallback((messageId: string, userId: number) => {
        const readStatus = messageReadStatus.get(messageId);
        return readStatus?.readBy.some(reader => reader.userId === userId) || false;
    }, [messageReadStatus]);

    // Get read count for message
    const getMessageReadCount = useCallback((messageId: string) => {
        const readStatus = messageReadStatus.get(messageId);
        return readStatus?.readBy.length || 0;
    }, [messageReadStatus]);

    // Get readers for avatar display (excluding current user)
    const getMessageReaders = useCallback((messageId: string) => {
        const readStatus = messageReadStatus.get(messageId);
        if (!readStatus) return [];

        return readStatus.readBy.filter(reader => reader.userId !== currentUserId);
    }, [messageReadStatus, currentUserId]);

    // Load read status for a message if not already loaded
    const loadMessageReadStatus = useCallback((messageId: string) => {
        if (!fetchedMessages.has(messageId)) {
            fetchMessageReaders(messageId);
        }
    }, [fetchedMessages, fetchMessageReaders]);

    return {
        messageReadStatus,
        fetchMessageReaders,
        markMessageAsRead,
        markVisibleMessagesAsRead,
        getMessageReadStatus,
        getUnreadUsers,
        isMessageReadByUser,
        getMessageReadCount,
        getMessageReaders,
        loadMessageReadStatus,
        roomMembers
    };
};