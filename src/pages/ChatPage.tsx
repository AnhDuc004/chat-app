import { useState, useEffect, useMemo } from "react";
import { useParams } from "react-router-dom";
import api from "@/lib/axios";
import { createEcho } from "@/lib/echo"; // đổi từ import echo

import { ChatHeader } from "@/components/ChatHeader";
import { MessageList, type Message } from "@/components/MessageList";
import { MessageInput } from "@/components/MessageInput";

export const ChatPage = () => {
  const { roomId } = useParams<{ roomId: string }>();
  const [messages, setMessages] = useState<Message[]>([]);
  const [roomName, setRoomName] = useState<string>("Room");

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

  useEffect(() => {
    const fetchMessages = async () => {
      if (!roomId) return;

      try {
        const res = await api.get(`/user/rooms/${roomId}/messages?per_page=50`);

        const rawMessages = res.data.data.data;


        if (rawMessages.length > 0) {
          setRoomName(rawMessages[0].room.name);
        }

        const parsedMessages: Message[] = rawMessages.map((msg: any) => ({
          id: String(msg.id),
          sender: msg.user?.username || `User ${msg.user_id}`,
          avatar: msg.user?.avatar
            ? `http://localhost:8000/storage/avatar/${msg.user.avatar}`
            : null,
          content: msg.content,
          timestamp: new Date(msg.sent_at),
          isOwnMessage: String(msg.user_id) === String(currentUserId),
          type: msg.type || 'text', // Thêm type
          file: msg.file || [] // Thêm file array
        }));

        setMessages(parsedMessages);
      } catch (err) {
        console.error("Failed to load messages:", err);
      }
    };

    fetchMessages();
  }, [roomId, currentUserId]);

  useEffect(() => {
    if (!roomId || !token || !echo || !currentUserId) return;

    const channel = echo.private(`chat.${roomId}`);

    const listener = (event: any) => {

      const isOwn = String(event.user_id) === String(currentUserId);
      const newMsg: Message = {
        id: String(event.id),
        sender: event.user?.username || `User ${event.user_id}`,
        avatar: event.user?.avatar
          ? `http://localhost:8000/storage/avatar/${event.user.avatar}`
          : null,
        content: event.content,
        timestamp: new Date(event.sent_at || Date.now()),
        isOwnMessage: isOwn,
        type: event.type || 'text', // Thêm type
        file: event.files || [] // Thêm file array
      };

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
  }, [roomId, token, echo, currentUserId]);

  const handleDeleteMessage = async (id: string) => {
    try {
      await api.delete(`/user/messages/${id}`);
      setMessages((prev) => prev.filter((msg) => msg.id !== id));
    } catch (err) {
      console.error("Xoá tin nhắn thất bại:", err);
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
      console.error("Chỉnh sửa tin nhắn thất bại:", err);
      alert("Không thể chỉnh sửa tin nhắn.");
    }
  };

  const handleSendMessage = async (
    content: string,
    file?: File | null,
    type: string = "text"
  ) => {
    try {
      // Chỉ cho phép các loại type hợp lệ
      const allowedTypes = ["text", "image", "video", "pdf", "emoji"];
      if (!allowedTypes.includes(type)) {
        alert("Loại file này chưa được hỗ trợ!");
        return;
      }

      let metadata: Record<string, any> = {};
      let tempFileData = null;

      // Bước 1: Upload file nếu có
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

        // Chỉ thêm tin nhắn tạm nếu có file
        setMessages((prev) => [
          ...prev,
          {
            id: "temp-" + Date.now(),
            sender: "Bạn",
            avatar: null,
            content,
            timestamp: new Date(),
            isOwnMessage: true,
            type: type as "text" | "image" | "file" | "pdf" | "video" | "emoji",
            file: tempFileData || []
          }
        ]);
      }
      console.log("Gửi tin nhắn với type:", type);

      // Bước 2: Gửi message với metadata chứa file_id
      await api.post("/user/messages", {
        room_id: roomId,
        content,
        type,
        metadata: Object.keys(metadata).length > 0 ? metadata : undefined,
      });

    } catch (error: any) {
      console.error("Failed to send message:", error);
      if (error.response) {
        console.error("Chi tiết lỗi 422:", error.response.data);
      }
      if (error.response?.data?.errors?.type) {
        alert("Loại file này chưa được hỗ trợ!");
      } else {
        alert("Không thể gửi tin nhắn.");
      }
      throw error;
    }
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
    <div className="flex-1 flex flex-col h-full">
      <div className="sticky top-0 z-10 flex-shrink-1 pl-5">
        <ChatHeader roomName={roomName} />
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
  );
};