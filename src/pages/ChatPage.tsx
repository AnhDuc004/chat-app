import { useState, useEffect, useMemo, useCallback } from "react";
import { useRef } from "react";
import { useParams } from "react-router-dom";
import api from "@/lib/axios";
import { createEcho } from "@/lib/echo";
import { PresenceProvider } from "@/components/PresenceProvider";
import { ChatHeader } from "@/components/ChatHeader";
import { MessageList, type Message } from "@/components/MessageList";
import { MessageInput } from "@/components/MessageInput";
import { usePresence } from '@/hooks/usePresence';
import { useNotificationSystem } from '@/hooks/useNotificationSystem';

export const ChatPage = () => {
  const { roomId } = useParams<{ roomId: string }>();
  const [messages, setMessages] = useState<Message[]>([]);
  const [roomName, setRoomName] = useState<string>("Room");
  const [members, setMembers] = useState<any[]>([]);
  const [createdBy, setCreatedBy] = useState<number | null>(null);
  const [currentUser, setCurrentUser] = useState<any>(null);
  const { isUserOnline } = usePresence();

  // Enhanced notification system
  const { showNotification, stopNotifications, isTabVisible } = useNotificationSystem({
    soundEnabled: true,
    titleBlinkEnabled: true,
    soundUrl: '/sounds/ding.mp3',
    blinkInterval: 1000,
    newMessageTitle: `💬 ${roomName} - Tin nhắn mới!`
  });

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

  const membersWithPresence = useMemo(() => {
    return members.map((member) => ({
      ...member,
      isOnline: isUserOnline(member.id)
    }));
  }, [members, isUserOnline]);

  // Fetch current user info
  useEffect(() => {
    const fetchCurrentUser = async () => {
      if (!token) return;
      try {
        const res = await api.get('/user/profile');
        setCurrentUser(res.data.data);
      } catch (err) {
        console.error("Error loading user info:", err);
      }
    };

    fetchCurrentUser();
  }, [token]);

  // Fetch room members
  const fetchRoomMembers = useCallback(async () => {
    if (!roomId) return;
    try {
      const res = await api.get(`/user/rooms/${roomId}/members`);
      setMembers(res.data.data);
    } catch (err) {
      console.error("Error loading members:", err);
    }
  }, [roomId]);

  useEffect(() => {
    fetchRoomMembers();
  }, [fetchRoomMembers]);

  // Fetch messages
  useEffect(() => {
    const fetchMessages = async () => {
      if (!roomId) return;

      try {
        const res = await api.get(`/user/rooms/${roomId}/messages?per_page=50`);
        const rawMessages = res.data.data.data;

        if (rawMessages.length > 0) {
          const room = rawMessages[0].room;
          setRoomName(room.name);
          setCreatedBy(room.created_by);
        }

        const parsedMessages: Message[] = rawMessages.map((msg: any) => ({
          id: String(msg.id),
          sender: msg.user?.username || msg.user?.name || `User ${msg.user_id}`,
          avatar: msg.user?.avatar
            ? `http://localhost:8000/storage/avatar/${msg.user.avatar}`
            : null,
          content: msg.content,
          timestamp: new Date(msg.sent_at),
          isOwnMessage: String(msg.user_id) === String(currentUserId),
          type: msg.type || 'text',
          file: msg.file || []
        }));

        setMessages(parsedMessages);
      } catch (err) {
        console.error("Failed to load messages:", err);
      }
    };

    fetchMessages();
  }, [roomId, currentUserId]);

  const isAdmin = currentUserId !== null && createdBy !== null && String(currentUserId) === String(createdBy);

  // Enhanced WebSocket listener with notification system
  useEffect(() => {
    if (!roomId || !token || !echo || !currentUserId) return;

    const channel = echo.private(`chat.${roomId}`);

    const listener = (event: any) => {
      const isOwn = String(event.user_id) === String(currentUserId);
      const newMsg: Message = {
        id: String(event.id),
        sender: event.user?.username || event.user?.name || `User ${event.user_id}`,
        avatar: event.user?.avatar
          ? `http://localhost:8000/storage/avatar/${event.user.avatar}`
          : null,
        content: event.content,
        timestamp: new Date(event.sent_at || Date.now()),
        isOwnMessage: isOwn,
        type: event.type || 'text',
        file: event.files || []
      };

      // Show notification using enhanced system
      showNotification(isOwn);

      setMessages((prev) => [
        ...prev.filter(
          (msg) =>
            !(msg.id.startsWith("temp-") && msg.isOwnMessage && msg.type === newMsg.type)
        ),
        newMsg
      ]);
    };

    channel.listen("MessageSent", listener);

    return () => {
      channel.stopListening("MessageSent");
      echo.leave(`chat.${roomId}`);
    };
  }, [roomId, token, echo, currentUserId, showNotification]);

  // Stop notifications when tab becomes visible
  useEffect(() => {
    if (isTabVisible) {
      stopNotifications();
    }
  }, [isTabVisible, stopNotifications]);

  const handleDeleteMessage = async (id: string) => {
    try {
      await api.delete(`/user/messages/${id}`);
      setMessages((prev) => prev.filter((msg) => msg.id !== id));
    } catch (err) {
      console.error("Delete message failed:", err);
      alert("Không thể xoá tin nhắn.");
    }
  };

  const handleEditMessage = async (id: string, newContent: string) => {
    try {
      await api.patch(`/user/messages/${id}`, {
        id,
        content: newContent
      });

      setMessages((prev) =>
        prev.map((msg) =>
          msg.id === id ? { ...msg, content: newContent } : msg
        )
      );
    } catch (err) {
      console.error("Edit message failed:", err);
      alert("Không thể chỉnh sửa tin nhắn.");
    }
  };

  const handleSendMessage = async (
    content: string,
    file?: File | null,
    type: string = "text"
  ) => {
    try {
      const allowedTypes = ["text", "image", "video", "pdf", "emoji"];
      if (!allowedTypes.includes(type)) {
        alert("Loại file này chưa được hỗ trợ!");
        return;
      }

      let metadata: Record<string, any> = {};
      let tempFileData = null;

      if (file) {
        const formData = new FormData();
        formData.append("file", file);
        formData.append("type", type);

        const uploadRes = await api.post("/user/uploads", formData, {
          headers: { "Content-Type": "multipart/form-data" },
        });

        metadata.file_id = uploadRes.data.file_id;
        tempFileData = [{
          id: Date.now(),
          type: type,
          original_name: uploadRes.data.original_name,
          path: uploadRes.data.url,
          mime_type: uploadRes.data.mime_type
        }];

        setMessages((prev) => [
          ...prev,
          {
            id: "temp-" + Date.now(),
            sender: currentUser?.username || currentUser?.name || "You",
            avatar: currentUser?.avatar
              ? `http://localhost:8000/storage/avatar/${currentUser.avatar}`
              : null,
            content,
            timestamp: new Date(),
            isOwnMessage: true,
            type: type as "text" | "image" | "file" | "pdf" | "video" | "emoji",
            file: tempFileData || []
          }
        ]);
      }


      await api.post("/user/messages", {
        room_id: roomId,
        content,
        type,
        metadata: Object.keys(metadata).length > 0 ? metadata : undefined,
      });

    } catch (error: any) {
      console.error("Failed to send message:", error);
      if (error.response?.data?.errors?.type) {
        alert("Loại file này chưa được hỗ trợ!");
      } else {
        alert("Không thể gửi tin nhắn.");
      }
      throw error;
    }
  };

  const handleMembersUpdate = () => {
    fetchRoomMembers();
  };

  if (!roomId) {
    return (
      <div className="flex-1 flex items-center justify-center">
        <div className="text-center space-y-2">
          <h2 className="text-xl font-semibold">Room not found</h2>
          <p className="text-muted-foreground">
            The conversation you're looking for doesn't exist.
          </p>
        </div>
      </div>
    );
  }

  return (
    <PresenceProvider>
      <div className="flex-1 flex flex-col h-full">
        <div className="sticky top-0 z-10 flex-shrink-1 pl-5">
          <ChatHeader
            roomId={roomId}
            roomName={roomName}
            members={membersWithPresence}
            isAdmin={isAdmin}
            currentUserId={String(currentUserId || "")}
            onMembersUpdate={handleMembersUpdate}
          />
        </div>

        <div className="flex-1 overflow-y-auto pl-5">
          <MessageList
            messages={messages}
            onDeleteMessage={handleDeleteMessage}
            onEditMessage={handleEditMessage}
          />
        </div>

        <div className="sticky bottom-0 z-10 flex-shrink-0 pl-5">
          <MessageInput
            onSendMessage={handleSendMessage}
            placeholder={`Message #${roomName}`}
          />
        </div>
      </div>
    </PresenceProvider>
  );
};