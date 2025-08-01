import React from 'react';
import { Badge } from '@/components/ui/badge';
import { cn } from '@/lib/utils';
import { PresenceStatus, UserPresence } from '@/hooks/usePresence';

interface PresenceIndicatorProps {
    presence: UserPresence | null;
    size?: 'sm' | 'md' | 'lg';
    showText?: boolean;
    showCustomMessage?: boolean;
    className?: string;
}

export const PresenceIndicator: React.FC<PresenceIndicatorProps> = ({
    presence,
    size = 'md',
    showText = false,
    showCustomMessage = false,
    className
}) => {
    if (!presence) return null;

    const getStatusColor = (status: PresenceStatus) => {
        switch (status) {
            case 'online':
                return 'bg-green-500';
            case 'away':
                return 'bg-yellow-500';
            case 'busy':
                return 'bg-red-500';
            case 'offline':
            default:
                return 'bg-gray-400';
        }
    };

    const getStatusText = (status: PresenceStatus) => {
        switch (status) {
            case 'online':
                return 'Online';
            case 'away':
                return 'Away';
            case 'busy':
                return 'Busy';
            case 'offline':
            default:
                return 'Offline';
        }
    };

    const getSizeClasses = (size: 'sm' | 'md' | 'lg') => {
        switch (size) {
            case 'sm':
                return 'w-2 h-2';
            case 'lg':
                return 'w-4 h-4';
            case 'md':
            default:
                return 'w-3 h-3';
        }
    };

    const getLastSeenText = (lastSeen: string) => {
        const now = new Date();
        const lastSeenDate = new Date(lastSeen);
        const diffInMinutes = Math.floor((now.getTime() - lastSeenDate.getTime()) / (1000 * 60));

        if (diffInMinutes < 1) return 'Just now';
        if (diffInMinutes < 60) return `${diffInMinutes}m ago`;

        const diffInHours = Math.floor(diffInMinutes / 60);
        if (diffInHours < 24) return `${diffInHours}h ago`;

        const diffInDays = Math.floor(diffInHours / 24);
        return `${diffInDays}d ago`;
    };

    if (showText) {
        return (
            <div className={cn('flex items-center space-x-2', className)}>
                <div className={cn(
                    'rounded-full border-2 border-white',
                    getStatusColor(presence.status),
                    getSizeClasses(size)
                )} />
                <div className="flex flex-col">
                    <span className="text-sm font-medium">
                        {getStatusText(presence.status)}
                    </span>
                    {showCustomMessage && presence.custom_message && (
                        <span className="text-xs text-muted-foreground">
                            {presence.custom_message}
                        </span>
                    )}
                    {presence.status === 'offline' && (
                        <span className="text-xs text-muted-foreground">
                            Last seen {getLastSeenText(presence.last_seen)}
                        </span>
                    )}
                </div>
            </div>
        );
    }

    return (
        <div className={cn('relative', className)}>
            <div
                className={cn(
                    'rounded-full border-2 border-white',
                    getStatusColor(presence.status),
                    getSizeClasses(size)
                )}
                title={`${getStatusText(presence.status)}${presence.custom_message ? `: ${presence.custom_message}` : ''}`}
            />
        </div>
    );
};

// Component để hiển thị presence với avatar
interface AvatarWithPresenceProps {
    src?: string | null;
    fallback?: string;
    presence?: UserPresence | null;
    size?: 'sm' | 'md' | 'lg' | 'xl';
    className?: string;
}

export const AvatarWithPresence: React.FC<AvatarWithPresenceProps> = ({
    src,
    fallback = 'U',
    presence,
    size = 'md',
    className
}) => {
    const getAvatarSize = (size: 'sm' | 'md' | 'lg' | 'xl') => {
        switch (size) {
            case 'sm':
                return 'h-8 w-8';
            case 'lg':
                return 'h-16 w-16';
            case 'xl':
                return 'h-20 w-20';
            case 'md':
            default:
                return 'h-10 w-10';
        }
    };

    const getPresenceSize = (size: 'sm' | 'md' | 'lg' | 'xl') => {
        switch (size) {
            case 'sm':
                return 'sm';
            case 'lg':
            case 'xl':
                return 'lg';
            case 'md':
            default:
                return 'md';
        }
    };

    return (
        <div className={cn('relative inline-block', className)}>
            <div className={cn(
                'rounded-full overflow-hidden bg-gray-200 flex items-center justify-center',
                getAvatarSize(size)
            )}>
                {src ? (
                    <img
                        src={src}
                        alt="Avatar"
                        className="w-full h-full object-cover"
                    />
                ) : (
                    <span className="text-gray-600 font-medium">
                        {fallback.charAt(0).toUpperCase()}
                    </span>
                )}
            </div>

            {presence && (
                <div className="absolute -bottom-0.5 -right-0.5">
                    <PresenceIndicator
                        presence={presence}
                        size={getPresenceSize(size)}
                    />
                </div>
            )}
        </div>
    );
};