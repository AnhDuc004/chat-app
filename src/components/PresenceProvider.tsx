import React, { createContext, useContext, ReactNode } from 'react';
import { usePresence, UsePresenceReturn } from '@/hooks/usePresence';

interface PresenceProviderProps {
    children: ReactNode;
    token?: string | null;
}

const PresenceContext = createContext<UsePresenceReturn | null>(null);

export const PresenceProvider: React.FC<PresenceProviderProps> = ({
    children,
    token
}) => {
    const presenceValue = usePresence(token);

    return (
        <PresenceContext.Provider value={presenceValue}>
            {children}
        </PresenceContext.Provider>
    );
};

export const usePresenceContext = (): UsePresenceReturn => {
    const context = useContext(PresenceContext);
    if (!context) {
        throw new Error('usePresenceContext must be used within a PresenceProvider');
    }
    return context;
};

// Connection Status Component
export const ConnectionStatus: React.FC = () => {
    const { connectionStatus, error, retryConnection } = usePresenceContext();

    if (connectionStatus === 'connected') return null;

    const getStatusColor = () => {
        switch (connectionStatus) {
            case 'connecting':
            case 'reconnecting':
                return 'bg-yellow-500';
            case 'disconnected':
                return 'bg-red-500';
            default:
                return 'bg-gray-500';
        }
    };

    const getStatusText = () => {
        switch (connectionStatus) {
            case 'connecting':
                return 'Connecting...';
            case 'reconnecting':
                return 'Reconnecting...';
            case 'disconnected':
                return 'Disconnected';
            default:
                return 'Unknown status';
        }
    };

    return (
        <div className="fixed top-4 right-4 z-50">
            <div className={`${getStatusColor()} text-white px-4 py-2 rounded-lg shadow-lg flex items-center space-x-2`}>
                <div className="w-2 h-2 bg-white rounded-full animate-pulse"></div>
                <span className="text-sm font-medium">{getStatusText()}</span>
                {error && (
                    <span className="text-xs opacity-75">({error})</span>
                )}
                {connectionStatus === 'disconnected' && (
                    <button
                        onClick={retryConnection}
                        className="text-xs underline ml-2 hover:no-underline"
                    >
                        Retry
                    </button>
                )}
            </div>
        </div>
    );
};