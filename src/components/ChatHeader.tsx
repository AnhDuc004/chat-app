import { Hash } from "lucide-react";

interface ChatHeaderProps {
  roomName: string;
}

export const ChatHeader = ({ roomName }: ChatHeaderProps) => {
  return (
    <div className="bg-card border-b border-border px-4 py-3 flex items-center gap-2">
      <Hash className="w-5 h-5 text-muted-foreground" />
      <h1 className="text-lg font-semibold text-foreground">{roomName}</h1>
    </div>
  );
};