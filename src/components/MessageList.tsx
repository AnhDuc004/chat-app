import { useEffect, useRef, useState } from "react";

export interface UserInfo {
  id: string;
  name: string;
  avatar?: string;
}

export interface Message {
  id: string;
  sender: string;
  senderName?: string;
  content: string;
  timestamp: Date;
  avatar?: string | null;
  isOwnMessage?: boolean;
  type?: 'text' | 'image' | 'file' | 'pdf' | 'video' | 'emoji';
  file?: Array<{
    id: number;
    type: string;
    original_name: string;
    path: string;
    mime_type: string;
  }>;
}

interface MessageListProps {
  messages: Message[];
  currentUser?: UserInfo;
  users?: Map<string, UserInfo>;
  onDeleteMessage?: (id: string) => void;
  onEditMessage?: (id: string, newContent: string) => Promise<void>;
  // Read status props
  messageReadStatus?: Map<string, any>;
  getMessageReadStatus?: (messageId: string) => any;
  getMessageReadCount?: (messageId: string) => number;
  getMessageReaders?: (messageId: string) => any[];
  isMessageReadByUser?: (messageId: string, userId: number) => boolean;
  loadMessageReadStatus?: (messageId: string) => void;
  onMessageVisible?: (messageId: string) => void;
  currentUserId?: number | null;
}

export const MessageList = ({
  messages,
  onDeleteMessage,
  onEditMessage,
  messageReadStatus,
  getMessageReadStatus,
  getMessageReadCount,
  getMessageReaders,
  isMessageReadByUser,
  loadMessageReadStatus,
  onMessageVisible,
  currentUserId
}: MessageListProps) => {
  const messagesEndRef = useRef<HTMLDivElement>(null);
  const [hoveredMessageId, setHoveredMessageId] = useState<string | null>(null);
  const [openMenuId, setOpenMenuId] = useState<string | null>(null);
  const [editingMessageId, setEditingMessageId] = useState<string | null>(null);
  const [editingContent, setEditingContent] = useState<string>("");
  const [isSubmitting, setIsSubmitting] = useState<boolean>(false);
  const [showReadStatusId, setShowReadStatusId] = useState<string | null>(null);
  const editInputRef = useRef<HTMLTextAreaElement>(null);
  const observerRef = useRef<IntersectionObserver | null>(null);
  const visibleMessages = useRef<Set<string>>(new Set());

  const currentUserId_for_messages = messages[0]?.sender;

  const scrollToBottom = () => {
    messagesEndRef.current?.scrollIntoView({ behavior: "smooth" });
  };

  useEffect(() => {
    const timeout = setTimeout(() => {
      scrollToBottom();
    }, 100);

    return () => clearTimeout(timeout);
  }, [messages]);

  // Optimized Intersection Observer để track message visibility
  useEffect(() => {
    if (!onMessageVisible) return;

    observerRef.current = new IntersectionObserver(
      (entries) => {
        const visibleMessageIds: string[] = [];

        entries.forEach((entry) => {
          const messageId = entry.target.getAttribute('data-message-id');
          if (!messageId) return;

          if (entry.isIntersecting) {
            if (!visibleMessages.current.has(messageId)) {
              visibleMessages.current.add(messageId);
              visibleMessageIds.push(messageId);

              // Load read status for the message when it becomes visible
              if (loadMessageReadStatus) {
                loadMessageReadStatus(messageId);
              }
            }
          } else {
            visibleMessages.current.delete(messageId);
          }
        });

        // Batch mark messages as read
        if (visibleMessageIds.length > 0) {
          visibleMessageIds.forEach(messageId => {
            onMessageVisible(messageId);
          });
        }
      },
      {
        threshold: 0.5,
        rootMargin: '50px'
      }
    );

    return () => {
      observerRef.current?.disconnect();
    };
  }, [onMessageVisible, loadMessageReadStatus]);

  const formatTime = (timestamp: Date) => {
    return timestamp.toLocaleTimeString([], {
      hour: '2-digit',
      minute: '2-digit'
    });
  };

  const getFileIcon = (type: string, mimeType?: string) => {
    const fileType = type.toLowerCase();

    if (fileType === 'image' || mimeType?.startsWith('image/')) {
      return (
        <div className="w-8 h-8 rounded-lg bg-gradient-to-br from-green-100 to-green-200 flex items-center justify-center">
          <svg className="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
        </div>
      );
    }

    if (fileType === 'pdf' || mimeType === 'application/pdf') {
      return (
        <div className="w-8 h-8 rounded-lg bg-gradient-to-br from-red-100 to-red-200 flex items-center justify-center">
          <svg className="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
          </svg>
        </div>
      );
    }

    if (fileType === 'video' || mimeType?.startsWith('video/')) {
      return (
        <div className="w-8 h-8 rounded-lg bg-gradient-to-br from-purple-100 to-purple-200 flex items-center justify-center">
          <svg className="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
          </svg>
        </div>
      );
    }

    return (
      <div className="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center">
        <svg className="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
      </div>
    );
  };

  // Close menu when clicking outside
  useEffect(() => {
    const handleClickOutside = (e: MouseEvent) => {
      const target = e.target as HTMLElement;
      if (!target.closest('.dropdown-menu') && !target.closest('.menu-button')) {
        setOpenMenuId(null);
      }
      if (!target.closest('.read-status-popup')) {
        setShowReadStatusId(null);
      }
      if (
        editingMessageId &&
        !target.closest('.edit-container') &&
        !target.closest('.menu-button')
      ) {
        handleCancelEdit();
      }
    };
    document.addEventListener('click', handleClickOutside);
    return () => document.removeEventListener('click', handleClickOutside);
  }, [editingMessageId]);

  // Focus on edit input when editing starts
  useEffect(() => {
    if (editingMessageId && editInputRef.current) {
      editInputRef.current.focus();
      const length = editInputRef.current.value.length;
      editInputRef.current.setSelectionRange(length, length);
    }
  }, [editingMessageId]);

  const handleStartEdit = (messageId: string, currentContent: string) => {
    setEditingMessageId(messageId);
    setEditingContent(currentContent);
    setOpenMenuId(null);
  };

  const handleSaveEdit = async (messageId: string) => {
    if (!editingContent.trim() || editingContent.trim() === messages.find(m => m.id === messageId)?.content) {
      handleCancelEdit();
      return;
    }

    setIsSubmitting(true);
    try {
      if (onEditMessage) {
        await onEditMessage(messageId, editingContent.trim());
      }
      setEditingMessageId(null);
      setEditingContent("");
    } catch (error) {
      console.error('Error editing message:', error);
    } finally {
      setIsSubmitting(false);
    }
  };

  const handleCancelEdit = () => {
    if (isSubmitting) return;
    setEditingMessageId(null);
    setEditingContent("");
  };

  const ActionButton = ({ onClick, children, className = "" }: any) => (
    <button
      onClick={onClick}
      className={`p-2 rounded-full bg-white/95 backdrop-blur-sm shadow-lg border border-gray-200/50 hover:bg-gray-50 hover:shadow-xl transition-all duration-300 hover:scale-105 ${className}`}
    >
      {children}
    </button>
  );

  // ✅ Component hiển thị avatar người đọc dưới tin nhắn
  const ReadersAvatars = ({ messageId, isOwnMessage }: { messageId: string; isOwnMessage: boolean }) => {
    if (!getMessageReaders) return null;

    const readers = getMessageReaders(messageId);

    if (!readers || readers.length === 0) return null;

    // Hiển thị tối đa 3 avatar, nếu nhiều hơn thì hiển thị +số
    const displayReaders = readers.slice(0, 3);
    const remainingCount = Math.max(0, readers.length - 3);

    return (
      <div className={`flex items-center gap-1 mt-2 ${isOwnMessage ? 'justify-end mr-2' : 'justify-start ml-2'}`}>
        <div className="flex -space-x-1">
          {displayReaders.map((reader, index) => (
            <div
              key={reader.userId}
              className="relative group"
              style={{ zIndex: displayReaders.length - index }}
            >
              {reader.avatar ? (
                <img
                  src={reader.avatar}
                  alt={reader.username}
                  className="w-4 h-4 rounded-full border border-white shadow-sm hover:scale-110 transition-transform duration-200"
                  title={`Đã xem bởi ${reader.username}`}
                />
              ) : (
                <div
                  className="w-4 h-4 rounded-full bg-gradient-to-br from-indigo-400 to-purple-400 border border-white shadow-sm flex items-center justify-center text-white text-[8px] font-bold hover:scale-110 transition-transform duration-200"
                  title={`Đã xem bởi ${reader.username}`}
                >
                  {reader.username.charAt(0).toUpperCase()}
                </div>
              )}
            </div>
          ))}

          {remainingCount > 0 && (
            <div
              className="w-4 h-4 rounded-full bg-gray-400 border border-white shadow-sm flex items-center justify-center text-white text-[8px] font-bold"
              title={`Và ${remainingCount} người khác`}
            >
              +{remainingCount}
            </div>
          )}
        </div>

        {readers.length > 0 && (
          <span className="text-[10px] text-gray-400 ml-1">
            {readers.length === 1 ? 'Đã xem' : `${readers.length} đã xem`}
          </span>
        )}
      </div>
    );
  };

  // ✅ Render Read Status component (detailed popup)
  const ReadStatusIndicator = ({ messageId, isOwnMessage }: { messageId: string; isOwnMessage: boolean }) => {
    if (!isOwnMessage || !getMessageReadStatus || !getMessageReadCount) return null;

    const readStatus = getMessageReadStatus(messageId);
    const readCount = getMessageReadCount(messageId);

    if (!readStatus || readCount === 0) {
      return (
        <div className="flex items-center gap-1 mt-1">
          <svg className="w-3 h-3 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M5 13l4 4L19 7" />
          </svg>
          <span className="text-xs text-white/60">Gửi</span>
        </div>
      );
    }

    return (
      <div className="flex items-center gap-1 mt-1">
        <button
          onClick={(e) => {
            e.stopPropagation();
            setShowReadStatusId(showReadStatusId === messageId ? null : messageId);
          }}
          className="flex items-center gap-1 hover:bg-white/20 rounded px-1 py-0.5 transition-colors duration-200"
        >
          <svg className="w-3 h-3 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M5 13l4 4L19 7" />
          </svg>
          <svg className="w-3 h-3 text-blue-200 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M5 13l4 4L19 7" />
          </svg>
          <span className="text-xs text-blue-200">{readCount}</span>
        </button>

        {/* Read Status Popup */}
        {showReadStatusId === messageId && (
          <div className="read-status-popup absolute bottom-full right-0 mb-2 w-64 bg-white/95 backdrop-blur-xl shadow-2xl rounded-2xl border border-gray-200/50 z-30 animate-in fade-in-0 zoom-in-95 duration-300">
            <div className="p-4">
              <div className="text-sm font-semibold text-gray-800 mb-3 flex items-center gap-2">
                <svg className="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                Đã xem ({readCount})
              </div>
              <div className="space-y-2 max-h-32 overflow-y-auto">
                {readStatus.readBy.map((reader: any) => (
                  <div key={reader.userId} className="flex items-center gap-3">
                    {reader.avatar ? (
                      <img
                        src={reader.avatar}
                        alt={reader.username}
                        className="w-6 h-6 rounded-full object-cover border border-gray-200"
                      />
                    ) : (
                      <div className="w-6 h-6 rounded-full bg-gradient-to-br from-indigo-400 to-purple-400 flex items-center justify-center text-white text-xs font-bold">
                        {reader.username.charAt(0).toUpperCase()}
                      </div>
                    )}
                    <div className="flex-1 min-w-0">
                      <div className="text-sm font-medium text-gray-800 truncate">
                        {reader.username}
                      </div>
                      <div className="text-xs text-gray-500">
                        {new Date(reader.readAt).toLocaleTimeString([], {
                          hour: '2-digit',
                          minute: '2-digit'
                        })}
                      </div>
                    </div>
                  </div>
                ))}
              </div>
            </div>
          </div>
        )}
      </div>
    );
  };

  const renderFileAttachment = (file: any, index: number, isOwnMessage: boolean) => {
    const filePath = file.path.startsWith('http') ? file.path : `http://localhost:8000/storage/${file.path}`;

    if (file.type === 'image') {
      return (
        <div key={file.id || index} className="relative group">
          <div className="rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 bg-white/10 backdrop-blur-sm border border-white/20">
            <img
              src={filePath}
              alt={file.original_name}
              className="max-w-xs max-h-64 w-full h-auto object-cover cursor-pointer group-hover:scale-105 transition-transform duration-300"
              onClick={() => window.open(filePath, '_blank')}
            />
            <div className="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-colors duration-300 rounded-2xl" />
            <div className="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
              <div className="bg-black/50 backdrop-blur-sm rounded-full p-1.5">
                <svg className="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
              </div>
            </div>
          </div>
          <div className={`text-xs mt-2 opacity-70 ${isOwnMessage ? 'text-white' : 'text-gray-600'}`}>
            {file.original_name}
          </div>
        </div>
      );
    }

    return (
      <div key={file.id || index} className="group">
        <a
          href={filePath}
          target="_blank"
          rel="noopener noreferrer"
          className={`flex items-center gap-3 p-4 rounded-2xl border transition-all duration-300 hover:shadow-lg hover:scale-[1.02] ${isOwnMessage
            ? 'bg-white/10 backdrop-blur-sm border-white/20 hover:bg-white/20'
            : 'bg-gray-50 hover:bg-gray-100 border-gray-200 hover:border-gray-300'
            }`}
        >
          {getFileIcon(file.type, file.mime_type)}
          <div className="flex-1 min-w-0">
            <div className={`font-medium text-sm truncate ${isOwnMessage ? 'text-white' : 'text-gray-900'}`}>
              {file.original_name}
            </div>
            <div className={`text-xs mt-1 ${isOwnMessage ? 'text-white/70' : 'text-gray-500'}`}>
              {file.type.toUpperCase()} • {file.mime_type}
            </div>
          </div>
          <div className={`p-2 rounded-full transition-colors duration-200 ${isOwnMessage
            ? 'bg-white/10 group-hover:bg-white/20'
            : 'bg-gray-200 group-hover:bg-gray-300'
            }`}>
            <svg className={`w-4 h-4 ${isOwnMessage ? 'text-white' : 'text-gray-600'}`} fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
        </a>
      </div>
    );
  };

  return (
    <div className="flex-1 overflow-y-auto p-6 space-y-6 bg-gradient-to-br from-gray-50 via-blue-50/30 to-indigo-50/20 relative">
      {messages.length === 0 ? (
        <div className="text-center py-20">
          <div className="w-24 h-24 mx-auto mb-6 rounded-full bg-gradient-to-br from-blue-100 to-indigo-100 flex items-center justify-center">
            <svg className="w-10 h-10 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
            </svg>
          </div>
          <div className="text-xl font-semibold text-gray-700 mb-2">
            Chưa có tin nhắn nào
          </div>
          <div className="text-sm text-gray-500">
            Hãy bắt đầu cuộc trò chuyện!
          </div>
        </div>
      ) : (
        messages.map((message) => {
          const isOwn = message.isOwnMessage;
          const isHovered = hoveredMessageId === message.id;
          const isEditing = editingMessageId === message.id;

          return (
            <div
              key={message.id}
              className="w-full"
              data-message-id={message.id}
              ref={(el) => {
                if (el && observerRef.current) {
                  observerRef.current.observe(el);
                }
              }}
            >
              {isOwn ? (
                // ========== TIN NHẮN CỦA MÌNH ==========
                <div className="flex justify-end mb-4">
                  <div className="flex flex-col items-end max-w-[80%] lg:max-w-[70%]">
                    <div
                      className="relative group"
                      onMouseEnter={() => setHoveredMessageId(message.id)}
                      onMouseLeave={() => setHoveredMessageId(null)}
                    >
                      <div className="bg-gradient-to-br from-blue-500 via-blue-600 to-indigo-600 text-white px-5 py-4 rounded-3xl rounded-br-lg shadow-xl">
                        {isEditing ? (
                          // Edit mode
                          <div className="edit-container space-y-4" onClick={(e) => e.stopPropagation()}>
                            <textarea
                              ref={editInputRef}
                              value={editingContent}
                              onChange={(e) => setEditingContent(e.target.value)}
                              className="w-full min-w-[250px] bg-white/15 backdrop-blur-sm text-white placeholder-white/70 border border-white/30 rounded-xl px-4 py-3 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-white/40 focus:border-white/50 transition-all duration-300"
                              placeholder="Nhập nội dung mới..."
                              rows={Math.max(2, Math.ceil(editingContent.length / 40))}
                              disabled={isSubmitting}
                              onKeyDown={(e) => {
                                if (e.key === 'Enter' && (e.ctrlKey || e.metaKey)) {
                                  e.preventDefault();
                                  handleSaveEdit(message.id);
                                } else if (e.key === 'Escape') {
                                  e.preventDefault();
                                  handleCancelEdit();
                                }
                              }}
                            />
                            <div className="flex items-center justify-end gap-3">
                              <button
                                onClick={handleCancelEdit}
                                disabled={isSubmitting}
                                className="px-4 py-2 text-sm bg-white/15 hover:bg-white/25 text-white rounded-xl transition-all duration-300 border border-white/30 disabled:opacity-50 disabled:cursor-not-allowed font-medium"
                              >
                                Hủy
                              </button>
                              <button
                                onClick={() => handleSaveEdit(message.id)}
                                disabled={isSubmitting || !editingContent.trim() || editingContent.trim() === message.content}
                                className="px-4 py-2 text-sm bg-white text-blue-600 hover:bg-gray-100 rounded-xl transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed font-semibold flex items-center gap-2 shadow-lg"
                              >
                                {isSubmitting ? (
                                  <>
                                    <svg className="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                    </svg>
                                    Đang lưu...
                                  </>
                                ) : (
                                  'Lưu'
                                )}
                              </button>
                            </div>
                            <div className="text-xs text-white/70 text-center bg-white/10 rounded-lg p-2">
                              <kbd className="px-2 py-1 bg-white/20 rounded text-xs font-mono">Ctrl+Enter</kbd> để lưu, <kbd className="px-2 py-1 bg-white/20 rounded text-xs font-mono">Esc</kbd> để hủy
                            </div>
                          </div>
                        ) : (
                          // Display mode
                          <div className="space-y-3">
                            {/* Text content */}
                            {message.content && (
                              <div className="text-sm leading-relaxed break-words">
                                {message.content}
                              </div>
                            )}

                            {/* File attachments */}
                            {message.file && message.file.length > 0 && (
                              <div className="space-y-3 mt-4">
                                {message.file.map((file, index) =>
                                  renderFileAttachment(file, index, true)
                                )}
                              </div>
                            )}
                          </div>
                        )}
                      </div>

                      {/* Message tail */}
                      <div className="absolute -bottom-0 -right-0 w-4 h-4 bg-indigo-600 transform rotate-45 translate-x-2 translate-y-2 rounded-sm" />

                      {/* Action buttons */}
                      {isHovered && !isEditing && (
                        <div className="absolute -left-24 top-1/2 -translate-y-1/2 flex items-center gap-2 opacity-0 animate-in fade-in-0 duration-300 group-hover:opacity-100">
                          <ActionButton
                            onClick={(e: any) => {
                              e.stopPropagation();
                              alert("Tính năng emoji reaction chưa được triển khai");
                            }}
                            className="text-gray-600 hover:text-yellow-500"
                          >
                            <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                          </ActionButton>
                          <ActionButton
                            onClick={(e: any) => {
                              e.stopPropagation();
                              alert("Tính năng trả lời chưa được triển khai");
                            }}
                            className="text-gray-600 hover:text-blue-500"
                          >
                            <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                            </svg>
                          </ActionButton>
                          <ActionButton
                            onClick={(e: any) => {
                              e.stopPropagation();
                              setOpenMenuId(openMenuId === message.id ? null : message.id);
                            }}
                            className="text-gray-600 hover:text-gray-800 menu-button"
                          >
                            <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                            </svg>
                          </ActionButton>
                        </div>
                      )}

                      {/* Dropdown menu */}
                      {openMenuId === message.id && !isEditing && (
                        <div className="dropdown-menu absolute -left-48 top-0 w-44 bg-white/95 backdrop-blur-xl shadow-2xl rounded-2xl overflow-hidden border border-gray-200/50 z-20 animate-in fade-in-0 zoom-in-95 duration-300">
                          <button
                            onClick={() => handleStartEdit(message.id, message.content)}
                            className="w-full px-5 py-4 text-left text-sm hover:bg-blue-50/80 flex items-center gap-3 transition-all duration-200 edit-container font-medium"
                          >
                            <svg className="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Chỉnh sửa
                          </button>
                          <button
                            onClick={() => {
                              if (onDeleteMessage) onDeleteMessage(message.id);
                              setOpenMenuId(null);
                            }}
                            className="w-full px-5 py-4 text-left text-sm text-red-600 hover:bg-red-50/80 flex items-center gap-3 transition-all duration-200 font-medium"
                          >
                            <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            Xóa
                          </button>
                          <button
                            onClick={() => {
                              navigator.clipboard.writeText(message.content);
                              setOpenMenuId(null);
                            }}
                            className="w-full px-5 py-4 text-left text-sm hover:bg-gray-50/80 flex items-center gap-3 transition-all duration-200 font-medium"
                          >
                            <svg className="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                            Sao chép
                          </button>
                        </div>
                      )}
                    </div>

                    {/* ✅ Avatar người đọc dưới tin nhắn của mình */}
                    <ReadersAvatars messageId={message.id} isOwnMessage={true} />

                    {/* ✅ Read Status Indicator cho tin nhắn của mình */}
                    <ReadStatusIndicator messageId={message.id} isOwnMessage={true} />

                    {/* Timestamp */}
                    <div className="text-xs text-gray-500 mt-2 mr-2 font-medium">
                      {formatTime(message.timestamp)}
                    </div>
                  </div>
                </div>
              ) : (
                // ========== TIN NHẮN CỦA NGƯỜI KHÁC ==========
                <div className="flex justify-start mb-4">
                  <div className="flex items-start gap-4 max-w-[80%] lg:max-w-[70%]">
                    {/* Avatar */}
                    <div className="flex-shrink-0">
                      {message.avatar ? (
                        <img
                          src={message.avatar}
                          alt={message.sender}
                          className="w-11 h-11 rounded-full object-cover border-3 border-white shadow-lg ring-2 ring-gray-100"
                        />
                      ) : (
                        <div className="w-11 h-11 rounded-full bg-gradient-to-br from-indigo-400 via-purple-400 to-pink-400 flex items-center justify-center text-white font-bold text-sm shadow-lg ring-2 ring-white">
                          {message.sender.charAt(0).toUpperCase()}
                        </div>
                      )}
                    </div>

                    <div className="flex flex-col flex-1">
                      {/* Sender name */}
                      <div className="text-xs font-bold text-gray-700 mb-2 ml-2">
                        {message.sender}
                      </div>

                      <div
                        className="relative group"
                        onMouseEnter={() => setHoveredMessageId(message.id)}
                        onMouseLeave={() => setHoveredMessageId(null)}
                      >
                        {/* Message content */}
                        <div className="bg-white/90 backdrop-blur-sm text-gray-800 px-5 py-4 rounded-3xl rounded-bl-lg shadow-xl border border-gray-100/50">
                          <div className="space-y-3">
                            {/* Text content */}
                            {message.content && (
                              <div className="text-sm leading-relaxed break-words">
                                {message.content}
                              </div>
                            )}

                            {/* File attachments */}
                            {message.file && message.file.length > 0 && (
                              <div className="space-y-3 mt-4">
                                {message.file.map((file, index) =>
                                  renderFileAttachment(file, index, false)
                                )}
                              </div>
                            )}
                          </div>
                        </div>

                        {/* Message tail */}
                        <div className="absolute -bottom-0 -left-0 w-4 h-4 bg-white/90 border-l border-b border-gray-100/50 transform rotate-45 -translate-x-2 translate-y-2 rounded-sm" />

                        {/* Action buttons */}
                        {isHovered && (
                          <div className="absolute -right-24 top-1/2 -translate-y-1/2 flex items-center gap-2 opacity-0 animate-in fade-in-0 duration-300 group-hover:opacity-100">
                            <ActionButton
                              onClick={(e: any) => {
                                e.stopPropagation();
                                alert("Tính năng emoji reaction chưa được triển khai");
                              }}
                              className="text-gray-600 hover:text-yellow-500"
                            >
                              <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                              </svg>
                            </ActionButton>
                            <ActionButton
                              onClick={(e: any) => {
                                e.stopPropagation();
                                alert("Tính năng trả lời chưa được triển khai");
                              }}
                              className="text-gray-600 hover:text-blue-500"
                            >
                              <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                              </svg>
                            </ActionButton>
                            <ActionButton
                              onClick={(e: any) => {
                                e.stopPropagation();
                                setOpenMenuId(openMenuId === message.id ? null : message.id);
                              }}
                              className="text-gray-600 hover:text-gray-800 menu-button"
                            >
                              <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                              </svg>
                            </ActionButton>
                          </div>
                        )}

                        {/* Dropdown menu */}
                        {openMenuId === message.id && (
                          <div className="dropdown-menu absolute -right-48 top-0 w-44 bg-white/95 backdrop-blur-xl shadow-2xl rounded-2xl overflow-hidden border border-gray-200/50 z-20 animate-in fade-in-0 zoom-in-95 duration-300">
                            <button
                              onClick={() => {
                                alert("Tính năng trả lời chưa được triển khai");
                                setOpenMenuId(null);
                              }}
                              className="w-full px-5 py-4 text-left text-sm hover:bg-blue-50/80 flex items-center gap-3 transition-all duration-200 font-medium"
                            >
                              <svg className="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                              </svg>
                              Trả lời
                            </button>
                            <button
                              onClick={() => {
                                navigator.clipboard.writeText(message.content);
                                setOpenMenuId(null);
                              }}
                              className="w-full px-5 py-4 text-left text-sm hover:bg-gray-50/80 flex items-center gap-3 transition-all duration-200 font-medium"
                            >
                              <svg className="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                              </svg>
                              Sao chép
                            </button>
                            <button
                              onClick={() => {
                                alert("Tính năng forward chưa được triển khai");
                                setOpenMenuId(null);
                              }}
                              className="w-full px-5 py-4 text-left text-sm hover:bg-gray-50/80 flex items-center gap-3 transition-all duration-200 font-medium"
                            >
                              <svg className="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                              </svg>
                              Chuyển tiếp
                            </button>
                          </div>
                        )}
                      </div>

                      {/* ✅ Avatar người đọc dưới tin nhắn của người khác (không hiển thị vì logic hiện tại) */}
                      {/* Có thể thêm logic riêng nếu cần thiết */}

                      {/* Timestamp */}
                      <div className="text-xs text-gray-500 mt-2 ml-2 font-medium">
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