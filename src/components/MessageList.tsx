import { useEffect, useRef } from "react";

export interface Message {
  id: string;
  sender: string;
  content: string;
  timestamp: Date;
  avatar?: string | null;
  isOwnMessage?: boolean;
}

interface MessageListProps {
  messages: Message[];
}

export const MessageList = ({ messages }: MessageListProps) => {
  const messagesEndRef = useRef<HTMLDivElement>(null);

  const scrollToBottom = () => {
    messagesEndRef.current?.scrollIntoView({ behavior: "smooth" });
  };

  useEffect(() => {
    scrollToBottom();
  }, [messages]);

  const formatTime = (timestamp: Date) => {
    return timestamp.toLocaleTimeString([], {
      hour: '2-digit',
      minute: '2-digit'
    });
  };

  return (
    <div className="flex-1 overflow-y-auto p-6 space-y-4 bg-gray-50">
      {messages.length === 0 ? (
        <div className="text-center text-gray-400 py-12">
          <div className="text-6xl mb-4">💬</div>
          <div className="text-lg font-medium text-gray-500 mb-2">
            No messages yet
          </div>
          <div className="text-sm text-gray-400">
            Start the conversation!
          </div>
        </div>
      ) : (
        messages.map((message) => {
          const isOwn = message.isOwnMessage;

          return (
            <div key={message.id} className="w-full">
              {isOwn ? (
                // ========== TIN NHẮN CỦA MÌNH - BÊN PHẢI ==========
                <div className="flex justify-end mb-3">
                  <div className="flex flex-col items-end max-w-[75%] lg:max-w-[60%]">
                    <div className="group relative">
                      <div className="bg-gradient-to-br from-blue-500 to-blue-600 text-white px-4 py-3 rounded-2xl rounded-br-md shadow-lg">
                        <div className="text-sm leading-relaxed break-words">
                          {message.content}
                        </div>
                      </div>

                      {/* Đuôi bubble */}
                      <div className="absolute -bottom-0 -right-0 w-4 h-4 bg-blue-600 transform rotate-45 translate-x-2 translate-y-2 rounded-sm"></div>
                    </div>

                    {/* Thời gian */}
                    <div className="text-xs text-gray-400 mt-2 mr-2">
                      {formatTime(message.timestamp)}
                    </div>
                  </div>
                </div>
              ) : (
                // ========== TIN NHẮN CỦA NGƯỜI KHÁC - BÊN TRÁI ==========
                <div className="flex justify-start mb-3">
                  <div className="flex items-start gap-3 max-w-[75%] lg:max-w-[60%]">
                    {/* Avatar */}
                    <div className="flex-shrink-0">
                      {message.avatar ? (
                        <img
                          src={message.avatar}
                          alt={message.sender}
                          className="w-10 h-10 rounded-full object-cover border-2 border-white shadow-md"
                        />
                      ) : (
                        <div className="w-10 h-10 rounded-full bg-gradient-to-br from-gray-400 to-gray-500 flex items-center justify-center text-white font-semibold text-sm shadow-md">
                          {message.sender.charAt(0).toUpperCase()}
                        </div>
                      )}
                    </div>

                    <div className="flex flex-col flex-1">
                      {/* Tên người gửi */}
                      <div className="text-xs font-semibold text-gray-600 mb-1 ml-1">
                        {message.sender}
                      </div>

                      <div className="group relative">
                        {/* Nội dung tin nhắn */}
                        <div className="bg-white text-gray-800 px-4 py-3 rounded-2xl rounded-bl-md shadow-lg border border-gray-100">
                          <div className="text-sm leading-relaxed break-words">
                            {message.content}
                          </div>
                        </div>

                        {/* Đuôi bubble */}
                        <div className="absolute -bottom-0 -left-0 w-4 h-4 bg-white border-l border-b border-gray-100 transform rotate-45 -translate-x-2 translate-y-2 rounded-sm"></div>
                      </div>

                      {/* Thời gian */}
                      <div className="text-xs text-gray-400 mt-2 ml-1">
                        {formatTime(message.timestamp)}
                      </div>
                    </div>
                  </div>
                </div>
              )}
            </div>
          );
        })
      )}

      {/* Scroll anchor */}
      <div ref={messagesEndRef} className="h-1" />
    </div>
  );
};