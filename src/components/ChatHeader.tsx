import { Hash, Users, MoreHorizontal, Phone, Video, Search } from "lucide-react";
import { Button } from "@/components/ui/button";
import { Tooltip, TooltipContent, TooltipTrigger } from "@/components/ui/tooltip";

interface ChatHeaderProps {
  roomName: string;
  memberCount?: number;
}

export const ChatHeader = ({ roomName, memberCount }: ChatHeaderProps) => {
  const handleSearch = () => {
    console.log("Search in conversation");
  };

  const handleCall = () => {
    console.log("Start voice call");
  };

  const handleVideoCall = () => {
    console.log("Start video call");
  };

  const handleShowMembers = () => {
    console.log("Show members");
  };

  const handleMoreOptions = () => {
    console.log("Show more options");
  };

  return (
    <div className="bg-white border-b border-gray-200 px-4 py-3 flex items-center justify-between shadow-sm">
      {/* Left section - Room info */}
      <div className="flex items-center gap-3">
        <div className="flex items-center gap-2">
          <Hash className="w-5 h-5 text-gray-500" />
          <h1 className="text-lg font-semibold text-gray-900">{roomName}</h1>
        </div>

        {memberCount && (
          <div className="flex items-center gap-1 text-sm text-gray-500">
            <Users className="w-4 h-4" />
            <span>{memberCount}</span>
          </div>
        )}
      </div>

      {/* Right section - Actions */}
      <div className="flex items-center gap-1">
        <Tooltip>
          <TooltipTrigger asChild>
            <Button variant="ghost" size="icon" className="h-8 w-8" onClick={handleSearch}>
              <Search className="h-4 w-4" />
            </Button>
          </TooltipTrigger>
          <TooltipContent>Search in conversation</TooltipContent>
        </Tooltip>

        <Tooltip>
          <TooltipTrigger asChild>
            <Button variant="ghost" size="icon" className="h-8 w-8" onClick={handleCall}>
              <Phone className="h-4 w-4" />
            </Button>
          </TooltipTrigger>
          <TooltipContent>Voice call</TooltipContent>
        </Tooltip>

        <Tooltip>
          <TooltipTrigger asChild>
            <Button variant="ghost" size="icon" className="h-8 w-8" onClick={handleVideoCall}>
              <Video className="h-4 w-4" />
            </Button>
          </TooltipTrigger>
          <TooltipContent>Video call</TooltipContent>
        </Tooltip>

        <Tooltip>
          <TooltipTrigger asChild>
            <Button variant="ghost" size="icon" className="h-8 w-8" onClick={handleShowMembers}>
              <Users className="h-4 w-4" />
            </Button>
          </TooltipTrigger>
          <TooltipContent>Show members</TooltipContent>
        </Tooltip>

        <Tooltip>
          <TooltipTrigger asChild>
            <Button variant="ghost" size="icon" className="h-8 w-8" onClick={handleMoreOptions}>
              <MoreHorizontal className="h-4 w-4" />
            </Button>
          </TooltipTrigger>
          <TooltipContent>More options</TooltipContent>
        </Tooltip>
      </div>
    </div>
  );
};
