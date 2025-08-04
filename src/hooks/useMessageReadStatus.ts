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

    // Fetch initial read status for messages
    const fetchMessageReadStatus = useCallback(async (messageIds: string[]) => {
        if (!messageIds.length) return;

        try {
            const response = await api.post('/user/messages/read-status', {
                message_ids: messageIds,
                room_id: roomId
            });

            const readStatusData = response.data.data;
            const newReadStatus = new Map(messageReadStatus);

            readStatusData.forEach((status: any) => {
                newReadStatus.set(String(status.message_id), {
                    messageId: String(status.message_id),
                    readBy: status.read_by.map((reader: any) => ({
                        userId: reader.user_id,
                        username: reader.username,
                        avatar: reader.avatar ? `http://localhost:8000/storage/avatar/${reader.avatar}` : null,
                        readAt: new Date(reader.read_at)
                    }))
                });
            });

            setMessageReadStatus(newReadStatus);
        } catch (error) {
            console.error('Error fetching message read status:', error);
        }
    }, [roomId, messageReadStatus]);

    // Fetch room members for read status UI
    const fetchRoomMembers = useCallback(async () => {
        try {
            const response = await api.get(`/user/rooms/${roomId}/members`);
            setRoomMembers(response.data.data);
        } catch (error) {
            console.error('Error fetching room members:', error);
        }
    }, [roomId]);

    // Mark message as read
    const markMessageAsRead = useCallback(async (messageId: string) => {
        try {
            await api.post('/user/messages/mark-read', {
                message_id: messageId,
                room_id: roomId
            });
        } catch (error) {
            console.error('Error marking message as read:', error);
        }
    }, [roomId]);

    // Mark multiple messages as read (for bulk operations)
    const markMessagesAsRead = useCallback(async (messageIds: string[]) => {
        if (!messageIds.length) return;

        try {
            await api.post('/user/messages/mark-read-bulk', {
                message_ids: messageIds,
                room_id: roomId
            });
        } catch (error) {
            console.error('Error marking messages as read:', error);
        }
    }, [roomId]);

    // Listen for real-time message read events
    useEffect(() => {
        if (!token || !roomId) return;

        const echo = createEcho(token);
        const channel = echo.channel('chat-room');

        const handleMessageRead = (event: any) => {
            const { message_id, user_id } = event;

            // Don't update if it's the current user (they already marked it as read)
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

    return {
        messageReadStatus,
        fetchMessageReadStatus,
        markMessageAsRead,
        markMessagesAsRead,
        getMessageReadStatus,
        getUnreadUsers,
        roomMembers
    };
};