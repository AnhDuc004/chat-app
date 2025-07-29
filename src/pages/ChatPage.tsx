import { useState, useEffect } from "react";
import { useParams } from "react-router-dom";
import axios from "axios";

import { ChatHeader } from "@/components/ChatHeader";
import { MessageList, type Message } from "@/components/MessageList";
import { MessageInput } from "@/components/MessageInput";

export const ChatPage = () => {
  const { roomId } = useParams<{ roomId: string }>();
  const [messages, setMessages] = useState<Message[]>([]);
  const [roomName, setRoomName] = useState<string>("Room");

  // Function để decode JWT và lấy user ID
  const getCurrentUserId = (): string | null => {
    const token = localStorage.getItem("access_token");
    if (!token) return null;

    try {
      // Decode JWT payload (phần giữa của token)
      const payload = JSON.parse(atob(token.split('.')[1]));
      return payload.sub; // 'sub' là user ID trong JWT
    } catch (error) {
      console.error("Error decoding token:", error);
      return null;
    }
  };

  useEffect(() => {
    const fetchMessages = async () => {
      if (!roomId) return;

      try {
        const token = localStorage.getItem("access_token");
        const currentUserId = getCurrentUserId();

        // Debug: In ra để kiểm tra
        console.log("Current User ID từ JWT:", currentUserId);

        const res = await axios.get(
          `http://localhost:8000/api/user/rooms/${roomId}/messages?per_page=50`,
          {
            headers: {
              Authorization: `Bearer ${token}`,
            },
          }
        );

        const rawMessages = res.data.data.data;

        if (rawMessages.length > 0) {
          setRoomName(rawMessages[0].room.name);
        }

        const parsedMessages: Message[] = rawMessages.map((msg: any) => {
          // Debug: In ra để kiểm tra
          console.log("Message user_id:", msg.user_id, "Current user_id:", currentUserId);

          const isOwn = String(msg.user_id) === String(currentUserId);

          return {
            id: String(msg.id),
            sender: msg.user?.username || `User ${msg.user_id}`,
            avatar: msg.user?.avatar
              ? `http://localhost:8000/storage/avatar/${msg.user.avatar}`
              : null,
            content: msg.content,
            timestamp: new Date(msg.sent_at),
            isOwnMessage: isOwn
          };
        });

        console.log("Parsed messages:", parsedMessages);
        setMessages(parsedMessages);
      } catch (err) {
        console.error("Failed to load messages:", err);
      }
    };

    fetchMessages();
  }, [roomId]);

  const handleSendMessage = (content: string) => {
    const currentUserId = getCurrentUserId();

    const newMessage: Message = {
      id: Date.now().toString(),
      sender: "You",
      content,
      timestamp: new Date(),
      isOwnMessage: true, // Quan trọng: Phải set true cho tin nhắn mới
    };

    setMessages((prev) => [...prev, newMessage]);

    // TODO: Gửi lên API nếu cần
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
      {/* Header cố định */}
      <div className="sticky top-0 z-10 flex-shrink-1 pl-5">
        <ChatHeader roomName={roomName} />
      </div>

      {/* Message list có thể scroll */}
      <div className="flex-1 overflow-y-auto pl-5">
        <MessageList messages={messages} />
      </div>

      {/* Input cố định */}
      <div className="sticky bottom-0 z-10 flex-shrink-0 pl-5">
        <MessageInput onSendMessage={handleSendMessage} placeholder={`Message #${roomName}`} />
      </div>
    </div>
  );
};
