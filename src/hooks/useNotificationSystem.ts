import { useRef, useCallback, useEffect } from 'react';
import { usePageVisibility } from './usePageVisibility';

interface NotificationOptions {
    soundEnabled?: boolean;
    titleBlinkEnabled?: boolean;
    soundUrl?: string;
    blinkInterval?: number;
    newMessageTitle?: string;
}

export function useNotificationSystem(options: NotificationOptions = {}) {
    const {
        soundEnabled = true,
        titleBlinkEnabled = true,
        soundUrl = '/sounds/ding.mp3',
        blinkInterval = 1000,
        newMessageTitle = '💬 Tin nhắn mới!'
    } = options;

    const isTabVisible = usePageVisibility();
    const audioRef = useRef<HTMLAudioElement | null>(null);
    const blinkIntervalRef = useRef<NodeJS.Timeout | null>(null);
    const originalTitleRef = useRef(document.title);
    const unreadCountRef = useRef(0);

    // Initialize audio
    useEffect(() => {
        if (!soundEnabled) return;

        audioRef.current = new Audio(soundUrl);
        audioRef.current.preload = 'auto';

        // Auto-unlock audio on first user interaction
        const unlockAudio = () => {
            audioRef.current?.play().then(() => {
                audioRef.current?.pause();
                audioRef.current!.currentTime = 0;
            }).catch(() => { });
            window.removeEventListener('click', unlockAudio);
            window.removeEventListener('touchstart', unlockAudio);
        };

        window.addEventListener('click', unlockAudio);
        window.addEventListener('touchstart', unlockAudio);

        return () => {
            window.removeEventListener('click', unlockAudio);
            window.removeEventListener('touchstart', unlockAudio);
        };
    }, [soundEnabled, soundUrl]);

    // Stop notifications when tab becomes visible
    useEffect(() => {
        if (isTabVisible) {
            stopNotifications();
        }
    }, [isTabVisible]);

    const playNotificationSound = useCallback(() => {
        if (!soundEnabled || !audioRef.current) return;

        audioRef.current.currentTime = 0;
        audioRef.current.play().catch((error) => {
            console.warn('Could not play notification sound:', error);
        });
    }, [soundEnabled]);

    const startTitleBlink = useCallback(() => {
        if (!titleBlinkEnabled || blinkIntervalRef.current) return;

        const titleWithCount = unreadCountRef.current > 1
            ? `(${unreadCountRef.current}) ${newMessageTitle}`
            : newMessageTitle;

        blinkIntervalRef.current = setInterval(() => {
            document.title = document.title === titleWithCount
                ? originalTitleRef.current
                : titleWithCount;
        }, blinkInterval);
    }, [titleBlinkEnabled, newMessageTitle, blinkInterval]);

    const stopNotifications = useCallback(() => {
        // Stop title blinking
        if (blinkIntervalRef.current) {
            clearInterval(blinkIntervalRef.current);
            blinkIntervalRef.current = null;
            document.title = originalTitleRef.current;
        }

        // Reset unread count
        unreadCountRef.current = 0;
    }, []);

    const showNotification = useCallback((isOwnMessage: boolean = false) => {
        // Don't show notification for own messages or when tab is visible
        if (isOwnMessage || isTabVisible) return;

        // Increment unread count
        unreadCountRef.current += 1;

        // Play sound
        playNotificationSound();

        // Start title blinking
        startTitleBlink();

        // Request browser notification permission if not granted
        if ('Notification' in window && Notification.permission === 'default') {
            Notification.requestPermission();
        }

        // Show browser notification if permission granted
        if ('Notification' in window && Notification.permission === 'granted') {
            const notification = new Notification('Tin nhắn mới', {
                body: 'Bạn có tin nhắn mới trong chat',
                icon: '/favicon.ico',
                tag: 'chat-message', // Prevents multiple notifications
                silent: true // We handle sound ourselves
            });

            // Auto close notification after 5 seconds
            setTimeout(() => notification.close(), 5000);
        }
    }, [isTabVisible, playNotificationSound, startTitleBlink]);

    // Cleanup on unmount
    useEffect(() => {
        return () => {
            stopNotifications();
        };
    }, [stopNotifications]);

    return {
        showNotification,
        stopNotifications,
        isTabVisible,
        unreadCount: unreadCountRef.current
    };
}
