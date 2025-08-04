import { useState, useEffect, useCallback, useMemo } from 'react';
import api from '@/lib/axios';
import { createEcho } from '@/lib/echo';
import { useRef } from 'react';

export type PresenceStatus = 'online' | 'offline' | 'away' | 'busy';

export interface UserPresence {
    user_id: number;
    status: PresenceStatus;
    custom_message: string | null;
    last_seen: string;
}

export interface UsePresenceReturn {
    userPresences: Map<number, UserPresence>;
    currentUserPresence: UserPresence | null;
    updatePresence: (status: PresenceStatus, customMessage?: string) => Promise<void>;
    getUserPresence: (userId: number) => UserPresence | null;
    isUserOnline: (userId: number) => boolean;
    loading: boolean;
    error: string | null;
}

export const usePresence = (): UsePresenceReturn => {
    const [userPresences, setUserPresences] = useState<Map<number, UserPresence>>(new Map());
    const [currentUserPresence, setCurrentUserPresence] = useState<UserPresence | null>(null);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState<string | null>(null);
    const customMessageRef = useRef<string | null>(null);
    const token = useMemo(() => localStorage.getItem("access_token"), []);
    const currentUserId = useMemo(() => {
        if (!token) return null;
        try {
            const payload = JSON.parse(atob(token.split('.')[1]));
            return payload.sub;
        } catch (error) {
            console.error("Error decoding token:", error);
            return null;
        }
    }, [token]);

    const echo = useMemo(() => {
        if (!token) return null;
        return createEcho(token);
    }, [token]);

    // Fetch current user presence
    const fetchCurrentUserPresence = useCallback(async () => {
        if (!token) return;

        try {
            const response = await api.get('/user/presence');
            const presence = response.data.data;

            customMessageRef.current = presence.custom_message;

            setCurrentUserPresence(presence);

            // Cập nhật vào map chung
            setUserPresences(prev => {
                const newMap = new Map(prev);
                newMap.set(presence.user_id, presence);
                return newMap;
            });
        } catch (err) {
            console.error('Error fetching current user presence:', err);
            setError('Failed to fetch current user presence');
        }
    }, [token]);

    // Fetch all users presence
    const fetchAllUsersPresence = useCallback(async () => {
        if (!token) return;

        try {
            const response = await api.get('/user/presence/users');
            const presences: UserPresence[] = response.data.data;

            const presenceMap = new Map<number, UserPresence>();
            presences.forEach(presence => {
                presenceMap.set(presence.user_id, presence);
            });

            setUserPresences(presenceMap);
        } catch (err) {
            console.error('Error fetching users presence:', err);
            setError('Failed to fetch users presence');
        }
    }, [token]);

    // Update presence
    const updatePresence = useCallback(async (status: PresenceStatus, customMessage?: string) => {
        if (!token) return;

        // Nếu customMessage được truyền, thì lưu lại
        if (customMessage !== undefined) {
            customMessageRef.current = customMessage;
        }

        // Dùng lại message cũ nếu không truyền mới
        const finalCustomMessage = customMessageRef.current;

        // Tránh gọi API nếu không thay đổi gì
        if (
            currentUserPresence &&
            currentUserPresence.status === status &&
            currentUserPresence.custom_message === finalCustomMessage
        ) {
            return;
        }

        try {
            const response = await api.post('/user/presence', {
                status,
                custom_message: finalCustomMessage,
            });

            const updatedPresence = response.data.data;
            setCurrentUserPresence(updatedPresence);

            setUserPresences(prev => {
                const newMap = new Map(prev);
                newMap.set(updatedPresence.user_id, updatedPresence);
                return newMap;
            });

            setError(null);
        } catch (err) {
            console.error('Error updating presence:', err);
            setError('Failed to update presence');
            throw err;
        }
    }, [token, currentUserPresence]);


    // Get specific user presence
    const getUserPresence = useCallback((userId: number): UserPresence | null => {
        return userPresences.get(userId) || null;
    }, [userPresences]);

    // Check if user is online
    const isUserOnline = useCallback((userId: number): boolean => {
        const presence = userPresences.get(userId);
        return presence?.status === 'online';
    }, [userPresences]);

    // Initialize data
    useEffect(() => {
        const initializePresence = async () => {
            if (!token || !currentUserId) {
                setLoading(false);
                return;
            }

            setLoading(true);
            try {
                await Promise.all([
                    fetchCurrentUserPresence(),
                    fetchAllUsersPresence()
                ]);
            } catch (err) {
                console.error('Error initializing presence:', err);
            } finally {
                setLoading(false);
            }
        };

        initializePresence();
    }, [token, currentUserId, fetchCurrentUserPresence, fetchAllUsersPresence]);

    // Setup real-time presence updates
    useEffect(() => {
        if (!echo || !token) return;

        const channel = echo.join('presence-users');

        const handlePresenceUpdate = (event: UserPresence) => {
            console.log('Presence updated:', event);

            setUserPresences(prev => {
                const newMap = new Map(prev);
                newMap.set(event.user_id, event);
                return newMap;
            });

            // Nếu là current user thì cập nhật current presence
            if (currentUserId && event.user_id === parseInt(currentUserId)) {
                setCurrentUserPresence(event);
            }
        };

        // Listen for presence updates
        channel.listen('presence.updated', handlePresenceUpdate);

        // Handle joining/leaving
        channel.here((users: any[]) => {
            console.log('Users currently in presence channel:', users);
        });

        channel.joining((user: any) => {
            console.log('User joined presence channel:', user);
        });

        channel.leaving((user: any) => {
            console.log('User left presence channel:', user);
        });

        return () => {
            channel.stopListening('presence.updated');
            echo.leave('presence-users');
        };
    }, [echo, token, currentUserId]);

    // Auto update presence when user becomes active/inactive
    useEffect(() => {
        let activityTimer: NodeJS.Timeout;
        let visibilityTimeout: NodeJS.Timeout;
        let isActive = true;

        const resetActivityTimer = () => {
            if (activityTimer) {
                clearTimeout(activityTimer);
                clearTimeout(visibilityTimeout);

            }

            if (!isActive) {
                isActive = true;
                updatePresence('online').catch(console.error);
            }

            // Set user as away after 5 minutes of inactivity
            activityTimer = setTimeout(() => {
                isActive = false;
                updatePresence('away').catch(console.error);
            }, 5 * 60 * 1000); // 5 minutes
        };

        // Events that indicate user activity
        const events = ['mousedown', 'mousemove', 'keypress', 'scroll', 'touchstart'];

        events.forEach(event => {
            document.addEventListener(event, resetActivityTimer, true);
        });

        // Initialize timer
        resetActivityTimer();

        // Handle page visibility change
        const handleVisibilityChange = () => {
            clearTimeout(visibilityTimeout);

            if (document.hidden) {
                visibilityTimeout = setTimeout(() => {
                    updatePresence('away').catch(console.error);
                    isActive = false;
                }, 30000);
            } else {
                updatePresence('online').catch(console.error);
                resetActivityTimer();
            }
        };

        document.addEventListener('visibilitychange', handleVisibilityChange);

        // Handle page unload - set offline
        const handleBeforeUnload = () => {
            updatePresence('offline').catch(console.error);
        };

        window.addEventListener('beforeunload', handleBeforeUnload);

        return () => {
            if (activityTimer) {
                clearTimeout(activityTimer);
            }

            events.forEach(event => {
                document.removeEventListener(event, resetActivityTimer, true);
            });

            document.removeEventListener('visibilitychange', handleVisibilityChange);
            window.removeEventListener('beforeunload', handleBeforeUnload);
        };
    }, [updatePresence]);

    return {
        userPresences,
        currentUserPresence,
        updatePresence,
        getUserPresence,
        isUserOnline,
        loading,
        error
    };
};