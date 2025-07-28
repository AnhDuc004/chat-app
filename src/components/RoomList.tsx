import { Hash } from "lucide-react";

interface Room {
  id: string;
  name: string;
}

interface RoomListProps {
  rooms: Room[];
  activeRoom: string;
  onRoomSelect: (roomId: string) => void;
}

export const RoomList = ({ rooms, activeRoom, onRoomSelect }: RoomListProps) => {
  return (
    <div className="bg-chat-sidebar-bg text-chat-sidebar-text w-60 h-full flex flex-col">
      <div className="p-4 border-b border-chat-sidebar-hover">
        <h2 className="text-lg font-semibold text-white">Chat Rooms</h2>
      </div>
      
      <div className="flex-1 overflow-y-auto p-2">
        {rooms.map((room) => (
          <button
            key={room.id}
            onClick={() => onRoomSelect(room.id)}
            className={`w-full flex items-center gap-2 px-3 py-2 rounded-md text-left transition-colors ${
              activeRoom === room.id
                ? "bg-primary text-primary-foreground"
                : "hover:bg-chat-sidebar-hover"
            }`}
          >
            <Hash className="w-4 h-4" />
            <span className="truncate">{room.name}</span>
          </button>
        ))}
      </div>
    </div>
  );
};