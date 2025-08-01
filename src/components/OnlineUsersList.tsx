import React from 'react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { ScrollArea } from '@/components/ui/scroll-area';
import { AvatarWithPresence } from '@/components/PresenceIndicator';
import { usePresenceContext } from '@/components/PresenceProvider';

interface OnlineUser {
    id: number;
    name: string;
    username?: string;
    avatar?: string;
}

interface OnlineUsersListProps {
    users?: OnlineUser[];
    className?: string;
}

export const OnlineUsersList: React.FC<OnlineUsersListProps> = ({
    users = [],
    className
}) => {
    const { userPresences, getUserPresence } = usePresenceContext();

    // Filter online users
    const onlineUsers = users.filter(user => {
        const presence = getUserPresence(user.id);
        return presence?.status === 'online';
    });

    const awayUsers = users.filter(user => {
        const presence = getUserPresence(user.id);
        return presence?.status === 'away';
    });

    const busyUsers = users.filter(user => {
        const presence = getUserPresence(user.id);
        return presence?.status === 'busy';
    });

    const offlineUsers = users.filter(user => {
        const presence = getUserPresence(user.id);
        return !presence || presence.status === 'offline';
    });

    const renderUserGroup = (
        title: string,
        userList: OnlineUser[],
        badgeVariant: "default" | "secondary" | "destructive" | "outline" = "default"
    ) => {
        if (userList.length === 0) return null;

        return (
            <div className="space-y-2">
                <div className="flex items-center justify-between">
                    <h4 className="text-sm font-medium text-muted-foreground">{title}</h4>
                    <Badge variant={badgeVariant} className="text-xs">
                        {userList.length}
                    </Badge>
                </div>
                <div className="space-y-2">
                    {userList.map(user => {
                        const presence = getUserPresence(user.id);
                        return (
                            <div
                                key={user.id}
                                className="flex items-center space-x-3 p-2 rounded-lg hover:bg-muted/50 transition-colors cursor-pointer"
                            >
                                <AvatarWithPresence
                                    src={user.avatar ? `http://localhost:8000/storage/avatar/${user.avatar}` : undefined}
                                    fallback={user.name.charAt(0).toUpperCase()}
                                    presence={presence}
                                    size="sm"
                                />
                                <div className="flex-1 min-w-0">
                                    <p className="text-sm font-medium truncate">
                                        {user.username || user.name}
                                    </p>
                                    {presence?.custom_message && (
                                        <p className="text-xs text-muted-foreground truncate">
                                            {presence.custom_message}
                                        </p>
                                    )}
                                </div>
                            </div>
                        );
                    })}
                </div>
            </div>
        );
    };

    return (
        <Card className={className}>
            <CardHeader className="pb-3">
                <CardTitle className="text-lg">Members</CardTitle>
                <div className="flex items-center space-x-2 text-sm text-muted-foreground">
                    <span>{users.length} total</span>
                    <span>•</span>
                    <span>{onlineUsers.length} online</span>
                </div>
            </CardHeader>
            <CardContent className="pt-0">
                <ScrollArea className="h-[400px] pr-4">
                    <div className="space-y-4">
                        {renderUserGroup("Online", onlineUsers, "default")}
                        {renderUserGroup("Away", awayUsers, "secondary")}
                        {renderUserGroup("Busy", busyUsers, "destructive")}
                        {renderUserGroup("Offline", offlineUsers, "outline")}
                    </div>
                </ScrollArea>
            </CardContent>
        </Card>
    );
};

// Component đơn giản chỉ hiển thị số lượng người online
export const OnlineCount: React.FC<{ users: OnlineUser[] }> = ({ users }) => {
    const { getUserPresence } = usePresenceContext();

    const onlineCount = users.filter(user => {
        const presence = getUserPresence(user.id);
        return presence?.status === 'online';
    }).length;

    return (
        <Badge variant="secondary" className="text-xs">
            <div className="w-2 h-2 bg-green-500 rounded-full mr-1"></div>
            {onlineCount} online
        </Badge>
    );
};