import { useState, useEffect, useCallback, useMemo } from 'react';
import { createEcho } from '@/lib/echo';
import { usePresenceContext } from '@/components/PresenceProvider';

interface RoomPresenceUser {
    id: number;
    username: string;
    avatar: string | null;
    email: string;
}

interface UseRoomPresenceReturn {
    onlineUsers: Map<number, RoomPresenceUser>;
    isUserOnlineInRoom: (userId: number) => boolean;
    getOnlineUsersCount: () => number;
    getOnlineUsersList: () => RoomPresenceUser[];
    loading: boolean;
}

export const useRoomPresence = (roomId: string): UseRoomPresenceReturn => {
    const [onlineUsers, setOnlineUsers] = useState<Map<number, RoomPresenceUser>>(new Map());
    const [loading, setLoading] = useState(true);
    const { getUserPresence } = usePresenceContext();

    const token = useMemo(() => localStorage.getItem("access_token"), []);

    const echo = useMemo(() => {
        if (!token) return null;
        return createEcho(token);
    }, [token]);

    // Check if user is online in this specific room
    const isUserOnlineInRoom = useCallback((userId: number): boolean => {
        return onlineUsers.has(userId);
    }, [onlineUsers]);

    // Get count of online users in room
    const getOnlineUsersCount = useCallback((): number => {
        return onlineUsers.size;
    }, [onlineUsers]);

    // Get list of online users in room
    const getOnlineUsersList = useCallback((): RoomPresenceUser[] => {
        return Array.from(onlineUsers.values());
    }, [onlineUsers]);

    // Setup room-specific presence channel
    useEffect(() => {
        if (!echo || !token || !roomId) {
            setLoading(false);
            return;
        }

        setLoading(true);

        // Join room-specific presence channel
        const channel = echo.join(`chat.${roomId}`);

        const handleHere = (users: RoomPresenceUser[]) => {
            console.log(`Users currently in room ${roomId}:`, users);

            const usersMap = new Map<number, RoomPresenceUser>();
            users.forEach(user => {
                usersMap.set(user.id, user);
            });

            setOnlineUsers(usersMap);
            setLoading(false);
        };

        const handleJoining = (user: RoomPresenceUser) => {
            console.log(`User ${user.username} joined room ${roomId}:`, user);

            setOnlineUsers(prev => {
                const newMap = new Map(prev);
                newMap.set(user.id, user);
                return newMap;
            });
        };

        const handleLeaving = (user: RoomPresenceUser) => {
            console.log(`User ${user.username} left room ${roomId}:`, user);

            setOnlineUsers(prev => {
                const newMap = new Map(prev);
                newMap.delete(user.id);
                return newMap;
            });
        };

        // Handle joining/leaving
        channel.here(handleHere);
        channel.joining(handleJoining);
        channel.leaving(handleLeaving);

        // Handle errors
        channel.error((error: any) => {
            console.error(`Error in room ${roomId} presence channel:`, error);
            setLoading(false);
        });

        return () => {
            console.log(`Leaving room ${roomId} presence channel`);
            echo.leave(`chat.${roomId}`);
        };
    }, [echo, token, roomId]);

    return {
        onlineUsers,
        isUserOnlineInRoom,
        getOnlineUsersCount,
        getOnlineUsersList,
        loading
    };
};