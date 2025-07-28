import { useState } from "react";
import { useParams } from "react-router-dom";
import { ChatHeader } from "@/components/ChatHeader";
import { MessageList, type Message } from "@/components/MessageList";
import { MessageInput } from "@/components/MessageInput";

// Mock data
const mockRooms = [
  { id: "1", name: "general" },
  { id: "2", name: "random" },
  { id: "3", name: "tech-talk" },
  { id: "4", name: "announcements" },
];

const mockMessages: Record<string, Message[]> = {
  "1": [
    {
      id: "1",
      sender: "Alice",
      content: "Hey everyone! Welcome to the general chat.",
      timestamp: new Date(Date.now() - 1000 * 60 * 30),
    },
    {
      id: "2",
      sender: "Bob",
      content: "Thanks Alice! Great to be here.",
      timestamp: new Date(Date.now() - 1000 * 60 * 25),
    },
    {
      id: "3",
      sender: "Charlie",
      content: "This is a really nice chat interface! Clean and simple.",
      timestamp: new Date(Date.now() - 1000 * 60 * 20),
    },
  ],
  "2": [
    {
      id: "4",
      sender: "Diana",
      content: "Random thoughts go here! 🎲",
      timestamp: new Date(Date.now() - 1000 * 60 * 15),
    },
  ],
  "3": [
    {
      id: "5",
      sender: "Eve",
      content: "Anyone working on interesting projects lately?",
      timestamp: new Date(Date.now() - 1000 * 60 * 10),
    },
    {
      id: "6",
      sender: "Frank",
      content: "I'm building a React chat app, actually!",
      timestamp: new Date(Date.now() - 1000 * 60 * 5),
    },
  ],
  "4": [],
};

export const ChatPage = () => {
  const { roomId } = useParams<{ roomId: string }>();
  const [messages, setMessages] = useState(mockMessages);

  const currentRoom = mockRooms.find(room => room.id === roomId);
  const currentMessages = messages[roomId || "1"] || [];

  const handleSendMessage = (content: string) => {
    const newMessage: Message = {
      id: Date.now().toString(),
      sender: "You",
      content,
      timestamp: new Date(),
    };

    setMessages(prev => ({
      ...prev,
      [roomId || "1"]: [...(prev[roomId || "1"] || []), newMessage],
    }));
  };

  if (!currentRoom) {
    return (
      <div className="flex-1 flex items-center justify-center">
        <div className="text-center space-y-2">
          <h2 className="text-xl font-semibold">Room not found</h2>
          <p className="text-muted-foreground">The conversation you're looking for doesn't exist.</p>
        </div>
      </div>
    );
  }

  return (
    <div className="flex-1 flex flex-col h-full">
      <ChatHeader roomName={currentRoom.name} />
      <MessageList messages={currentMessages} />
      <MessageInput 
        onSendMessage={handleSendMessage}
        placeholder={`Message #${currentRoom.name}`}
      />
    </div>
  );
};