// lib/echo.ts
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

declare global {
    interface Window {
        Pusher: any;
    }
}

window.Pusher = Pusher;

export const createEcho = (token: string) => {
    return new Echo({
        broadcaster: 'pusher',
        key: import.meta.env.VITE_PUSHER_APP_KEY!,
        cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER!,
        forceTLS: true,
        encrypted: true,
        authEndpoint: 'http://localhost:8000/api/broadcasting/auth',
        auth: {
            headers: {
                Authorization: `Bearer ${token}`,
            },
        },
    });
};
