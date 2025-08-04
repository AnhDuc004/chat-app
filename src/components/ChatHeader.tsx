import { useState, useEffect, useCallback } from "react";
import { Hash, Users, MoreHorizontal, Phone, Video, Search, Plus, X, Loader2, UserCheck, Crown, Shield } from "lucide-react";
import { Button } from "@/components/ui/button";
import { Tooltip, TooltipContent, TooltipTrigger } from "@/components/ui/tooltip";
import { Dialog, DialogContent, DialogHeader, DialogTitle } from "@/components/ui/dialog";
import { Input } from "@/components/ui/input";
import { Badge } from "@/components/ui/badge";
import { useToast } from "@/components/ui/use-toast";
import api from "@/lib/axios";
import { usePresenceContext } from "@/components/PresenceProvider";
import { useRoomPresence } from "@/hooks/useRoomPresence";
import {
  AlertDialog,
  AlertDialogTrigger,
  AlertDialogContent,
  AlertDialogHeader,
  AlertDialogTitle,
  AlertDialogDescription,
  AlertDialogFooter,
  AlertDialogCancel,
  AlertDialogAction
} from "@/components/ui/alert-dialog";


interface Member {
  id: string;
  username: string;
  avatar?: string;
  email?: string;
  role?: 'admin' | 'moderator' | 'member';
  isOnline?: boolean;
  lastSeen?: Date;
}

interface User {
  id: string;
  username: string;
  email: string;
  avatar?: string;
  name?: string;
}

interface ChatHeaderProps {
  roomId: string;
  roomName: string;
  members: Member[];
  currentUserId: string;
  isAdmin?: boolean;
  onMembersUpdate?: () => void;
}

export const ChatHeader = ({
  roomId,
  roomName,
  members,
  currentUserId,
  isAdmin = false,
  onMembersUpdate
}: ChatHeaderProps) => {
  const { toast } = useToast();
  const [showMembersModal, setShowMembersModal] = useState(false);
  const [searchQuery, setSearchQuery] = useState("");
  const [activeTab, setActiveTab] = useState<'members' | 'add'>('members');
  const [loading, setLoading] = useState(false);
  const [searchLoading, setSearchLoading] = useState(false);
  const [availableUsers, setAvailableUsers] = useState<User[]>([]);

  // Use both global presence and room-specific presence
  const { getUserPresence } = usePresenceContext();
  const {
    isUserOnlineInRoom,
    getOnlineUsersCount: getRoomOnlineCount,
    getOnlineUsersList: getRoomOnlineUsers,
    loading: roomPresenceLoading
  } = useRoomPresence(roomId);

  // Debounced search for users
  const searchUsers = useCallback(async (query: string) => {
    if (query.trim().length < 2) {
      setAvailableUsers([]);
      return;
    }

    setSearchLoading(true);
    try {
      const response = await api.get('/user/search', {
        params: { query: query.trim() }
      });

      // Filter out users already in the room
      const usersNotInRoom = response.data.data.filter((user: User) =>
        !members.some(member => member.id === user.id)
      );

      setAvailableUsers(usersNotInRoom);
    } catch (error: any) {
      console.error('Error searching users:', error);
      toast({
        title: "Search Error",
        description: error.response?.data?.message || "Failed to search users",
        variant: "destructive"
      });
      setAvailableUsers([]);
    } finally {
      setSearchLoading(false);
    }
  }, [members, toast]);

  // Debounced search effect for add tab
  useEffect(() => {
    if (activeTab === 'add' && searchQuery.trim()) {
      const timeout = setTimeout(() => {
        searchUsers(searchQuery);
      }, 300);
      return () => clearTimeout(timeout);
    } else if (activeTab === 'add') {
      setAvailableUsers([]);
    }
  }, [searchQuery, activeTab, searchUsers]);

  // Reset search when switching tabs
  useEffect(() => {
    setSearchQuery("");
    setAvailableUsers([]);
  }, [activeTab]);

  // Reset form when modal closes
  useEffect(() => {
    if (!showMembersModal) {
      setSearchQuery("");
      setAvailableUsers([]);
      setActiveTab('members');
    }
  }, [showMembersModal]);

  const handleSearch = () => {
    toast({
      title: "Coming Soon",
      description: "Search in conversation feature will be available soon",
    });
  };

  const handleCall = () => {
    toast({
      title: "Coming Soon",
      description: "Voice call feature will be available soon",
    });
  };

  const handleVideoCall = () => {
    toast({
      title: "Coming Soon",
      description: "Video call feature will be available soon",
    });
  };

  const handleShowMembers = () => {
    setShowMembersModal(true);
  };

  const handleMoreOptions = () => {
    toast({
      title: "Coming Soon",
      description: "More options will be available soon",
    });
  };

  const handleAddMember = async (userId: string) => {
    if (!isAdmin) {
      toast({
        title: "Permission Denied",
        description: "You don't have permission to add members to this room",
        variant: "destructive"
      });
      return;
    }

    setLoading(true);
    try {
      const response = await api.post(`/user/rooms/${roomId}/members`, {
        user_ids: [parseInt(userId)]
      });

      if (response.data.success && response.data.status === 200) {
        const addedMembers = response.data.data || [];
        const addedCount = addedMembers.length;

        if (addedCount > 0) {
          toast({
            title: "Success!",
            description: `Successfully added ${addedCount} member(s) to the room`,
          });

          // Refresh members list
          onMembersUpdate?.();

          // Remove user from available list
          setAvailableUsers(prev => prev.filter(user => user.id !== userId));

          // Clear search to show updated results
          setSearchQuery("");
        }
      }
    } catch (error: any) {
      console.error('Error adding member:', error);

      let errorMessage = "Failed to add member";

      if (error.response?.status === 403) {
        errorMessage = "You don't have permission to add members";
      } else if (error.response?.status === 422) {
        errorMessage = "Invalid data provided";
      } else if (error.response?.data?.message) {
        errorMessage = error.response.data.message;
      }

      toast({
        title: "Error",
        description: errorMessage,
        variant: "destructive"
      });
    } finally {
      setLoading(false);
    }
  };

  const handleRemoveMember = async (userId: string) => {
    try {
      const response = await api.delete(`/user/rooms/${roomId}/members`, {
        data: { user_ids: [userId] }
      });

      if (response.data.success && response.data.status === 200) {
        toast({
          title: "Member removed",
          description: `Removed user ${userId} from room.`,
        });
        onMembersUpdate?.();
      }
    } catch (err) {
      console.error("Xoá thành viên thất bại:", err);
      toast({
        title: "Error",
        description: err?.response?.data?.message || "Cannot remove member",
        variant: "destructive"
      });
    }
  };


  const handleChangeRole = async (userId: string, newRole: 'admin' | 'moderator' | 'member') => {
    toast({
      title: "Coming Soon",
      description: "Change role feature will be available soon (API not implemented)",
      variant: "destructive"
    });
  };

  // Check if member is online in this room
  const isMemberOnlineInRoom = useCallback((memberId: string) => {
    return isUserOnlineInRoom(parseInt(memberId));
  }, [isUserOnlineInRoom]);

  // Get member presence info from global presence system
  const getMemberPresence = useCallback((memberId: string) => {
    return getUserPresence(parseInt(memberId));
  }, [getUserPresence]);

  // Filter members based on search query
  const filteredMembers = members.filter(member =>
    member.username.toLowerCase().includes(searchQuery.toLowerCase()) ||
    member.email?.toLowerCase().includes(searchQuery.toLowerCase())
  );

  // Filter available users based on search query (when searching)
  const filteredAvailableUsers = availableUsers.filter(user =>
    user.username.toLowerCase().includes(searchQuery.toLowerCase()) ||
    user.email?.toLowerCase().includes(searchQuery.toLowerCase())
  );

  const getRoleIcon = (role?: string) => {
    switch (role) {
      case 'admin':
        return <Crown className="w-4 h-4 text-yellow-500" />;
      case 'moderator':
        return <Shield className="w-4 h-4 text-blue-500" />;
      default:
        return null;
    }
  };

  const getRoleBadge = (role?: string) => {
    switch (role) {
      case 'admin':
        return <Badge variant="secondary" className="bg-yellow-100 text-yellow-800 text-xs">Admin</Badge>;
      case 'moderator':
        return <Badge variant="secondary" className="bg-blue-100 text-blue-800 text-xs">Moderator</Badge>;
      default:
        return <Badge variant="outline" className="text-xs">Member</Badge>;
    }
  };

  // Get online members count in this room
  const getOnlineMembersCount = useCallback(() => {
    if (roomPresenceLoading) return 0;
    return getRoomOnlineCount();
  }, [getRoomOnlineCount, roomPresenceLoading]);

  // Get member status text with proper presence info
  const getMemberStatusText = useCallback((member: Member) => {
    const isOnlineInRoom = isMemberOnlineInRoom(member.id);
    const presence = getMemberPresence(member.id);

    if (isOnlineInRoom) {
      // User is online in this specific room
      if (presence?.status === 'away') {
        return { text: 'Away (in room)', color: 'text-yellow-600' };
      } else if (presence?.status === 'busy') {
        return { text: 'Busy (in room)', color: 'text-red-600' };
      } else {
        return { text: 'Online (in room)', color: 'text-green-600' };
      }
    } else if (presence?.status === 'online') {
      // User is online globally but not in this room
      return { text: 'Online (elsewhere)', color: 'text-blue-600' };
    } else {
      // User is offline
      const lastSeen = presence?.last_seen;
      if (lastSeen) {
        const lastSeenDate = new Date(lastSeen);
        return {
          text: `Last seen ${lastSeenDate.toLocaleDateString()}`,
          color: 'text-gray-400'
        };
      }
      return { text: 'Offline', color: 'text-gray-400' };
    }
  }, [isMemberOnlineInRoom, getMemberPresence]);

  return (
    <>
      <div className="bg-white border-b border-gray-200 px-4 py-3 flex items-center justify-between shadow-sm">
        {/* Left section - Room info */}
        <div className="flex items-center gap-4">
          <div className="flex items-center gap-2">
            <Hash className="w-5 h-5 text-gray-500" />
            <h1 className="text-lg font-semibold text-gray-900 truncate max-w-xs">
              {roomName}
            </h1>
          </div>

          <div className="flex items-center gap-3 text-sm text-gray-500">
            <div className="flex items-center gap-1">
              <Users className="w-4 h-4" />
              <span>{members.length}</span>
            </div>

            <div className="flex items-center gap-1">
              <div className="w-2 h-2 bg-green-500 rounded-full"></div>
              <span>{getOnlineMembersCount()} in room</span>
            </div>
          </div>

          {/* Avatar stack */}
          <div className="flex items-center -space-x-2">
            {members.slice(0, 3).map((member, index) => {
              const isOnlineInRoom = isMemberOnlineInRoom(member.id);
              const presence = getMemberPresence(member.id);
              const isOnlineGlobally = presence?.status === 'online' || presence?.status === 'away' || presence?.status === 'busy';

              return (
                <Tooltip key={member.id}>
                  <TooltipTrigger asChild>
                    <div className="relative">
                      <img
                        className="w-8 h-8 rounded-full object-cover border-2 border-white shadow-sm hover:scale-110 transition-transform duration-200"
                        src={
                          member.avatar
                            ? `http://localhost:8000/storage/avatar/${member.avatar}`
                            : "/default-avatar.png"
                        }
                        alt={member.username}
                        style={{ zIndex: 10 - index }}
                      />
                      {/* Show different indicators for room vs global online status */}
                      {isOnlineInRoom ? (
                        <div className={`absolute -bottom-0.5 -right-0.5 w-3 h-3 rounded-full border-2 border-white ${presence?.status === 'away' ? 'bg-yellow-500' :
                          presence?.status === 'busy' ? 'bg-red-500' : 'bg-green-500'
                          }`}></div>
                      ) : isOnlineGlobally ? (
                        <div className="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-blue-500 rounded-full border-2 border-white"></div>
                      ) : null}
                    </div>
                  </TooltipTrigger>
                  <TooltipContent>
                    <div className="text-center">
                      <div className="font-medium">{member.username}</div>
                      <div className="text-xs text-muted-foreground">{member.email}</div>
                      <div className="text-xs">
                        {getMemberStatusText(member).text}
                        {presence?.custom_message && (
                          <div className="text-xs italic mt-1">"{presence.custom_message}"</div>
                        )}
                      </div>
                    </div>
                  </TooltipContent>
                </Tooltip>
              );
            })}
            {members.length > 3 && (
              <div className="w-8 h-8 rounded-full bg-gray-100 border-2 border-white shadow-sm flex items-center justify-center text-xs font-medium text-gray-600">
                +{members.length - 3}
              </div>
            )}
          </div>
        </div>

        {/* Right section - Actions */}
        <div className="flex items-center gap-1">
          <Tooltip>
            <TooltipTrigger asChild>
              <Button variant="ghost" size="icon" className="h-9 w-9" onClick={handleSearch}>
                <Search className="h-4 w-4" />
              </Button>
            </TooltipTrigger>
            <TooltipContent>Search in conversation</TooltipContent>
          </Tooltip>

          <Tooltip>
            <TooltipTrigger asChild>
              <Button variant="ghost" size="icon" className="h-9 w-9" onClick={handleCall}>
                <Phone className="h-4 w-4" />
              </Button>
            </TooltipTrigger>
            <TooltipContent>Voice call</TooltipContent>
          </Tooltip>

          <Tooltip>
            <TooltipTrigger asChild>
              <Button variant="ghost" size="icon" className="h-9 w-9" onClick={handleVideoCall}>
                <Video className="h-4 w-4" />
              </Button>
            </TooltipTrigger>
            <TooltipContent>Video call</TooltipContent>
          </Tooltip>

          <Tooltip>
            <TooltipTrigger asChild>
              <Button variant="ghost" size="icon" className="h-9 w-9" onClick={handleShowMembers}>
                <Users className="h-4 w-4" />
              </Button>
            </TooltipTrigger>
            <TooltipContent>Show members ({members.length})</TooltipContent>
          </Tooltip>

          <Tooltip>
            <TooltipTrigger asChild>
              <Button variant="ghost" size="icon" className="h-9 w-9" onClick={handleMoreOptions}>
                <MoreHorizontal className="h-4 w-4" />
              </Button>
            </TooltipTrigger>
            <TooltipContent>More options</TooltipContent>
          </Tooltip>
        </div>
      </div>

      {/* Members Modal */}
      <Dialog open={showMembersModal} onOpenChange={setShowMembersModal}>
        <DialogContent className="max-w-2xl max-h-[85vh] overflow-hidden flex flex-col">
          <DialogHeader className="pb-4">
            <DialogTitle className="flex items-center gap-2 text-xl">
              <Users className="w-5 h-5" />
              Room Members ({members.length})
              {isAdmin && (
                <Badge variant="secondary" className="bg-green-100 text-green-800 text-xs">
                  <Crown className="w-3 h-3 mr-1" />
                  Admin
                </Badge>
              )}
            </DialogTitle>
          </DialogHeader>

          {/* Tabs */}
          <div className="flex gap-1 p-1 bg-gray-100 rounded-lg mb-4">
            <button
              onClick={() => setActiveTab('members')}
              className={`flex-1 py-2.5 px-4 text-sm font-medium rounded-md transition-all duration-200 ${activeTab === 'members'
                ? 'bg-white text-gray-900 shadow-sm'
                : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50'
                }`}
            >
              <div className="flex items-center justify-center gap-2">
                <Users className="w-4 h-4" />
                Members ({members.length})
              </div>
            </button>
            {isAdmin && (
              <button
                onClick={() => setActiveTab('add')}
                className={`flex-1 py-2.5 px-4 text-sm font-medium rounded-md transition-all duration-200 ${activeTab === 'add'
                  ? 'bg-white text-gray-900 shadow-sm'
                  : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50'
                  }`}
              >
                <div className="flex items-center justify-center gap-2">
                  <Plus className="w-4 h-4" />
                  Add Members
                </div>
              </button>
            )}
          </div>

          {/* Search */}
          <div className="relative mb-4">
            <Search className="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4" />
            <Input
              placeholder={
                activeTab === 'members'
                  ? "Search members..."
                  : "Search users by email (minimum 2 characters)..."
              }
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
              className="pl-10 pr-10"
            />
            {searchLoading && (
              <Loader2 className="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 animate-spin text-gray-400" />
            )}
            {searchQuery && (
              <Button
                variant="ghost"
                size="icon"
                className="absolute right-1 top-1/2 transform -translate-y-1/2 h-6 w-6"
                onClick={() => setSearchQuery("")}
              >
                <X className="h-3 w-3" />
              </Button>
            )}
          </div>

          {/* Content */}
          <div className="flex-1 overflow-y-auto min-h-0">
            {activeTab === 'members' ? (
              <div className="space-y-2">
                {filteredMembers.map((member) => {
                  const isOnlineInRoom = isMemberOnlineInRoom(member.id);
                  const presence = getMemberPresence(member.id);
                  const statusInfo = getMemberStatusText(member);
                  const isOnlineGlobally = presence?.status === 'online' || presence?.status === 'away' || presence?.status === 'busy';

                  return (
                    <div
                      key={member.id}
                      className="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 transition-colors duration-200 border border-transparent hover:border-gray-200"
                    >
                      <div className="flex items-center gap-3 flex-1 min-w-0">
                        <div className="relative flex-shrink-0">
                          <img
                            className="w-12 h-12 rounded-full object-cover border-2 border-gray-100"
                            src={
                              member.avatar
                                ? `http://localhost:8000/storage/avatar/${member.avatar}`
                                : "/default-avatar.png"
                            }
                            alt={member.username}
                          />
                          {/* Show different indicators for room vs global online status */}
                          {isOnlineInRoom ? (
                            <div className={`absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full border-2 border-white ${presence?.status === 'away' ? 'bg-yellow-500' :
                              presence?.status === 'busy' ? 'bg-red-500' : 'bg-green-500'
                              }`}></div>
                          ) : isOnlineGlobally ? (
                            <div className="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 bg-blue-500 rounded-full border-2 border-white"></div>
                          ) : null}
                        </div>

                        <div className="flex-1 min-w-0">
                          <div className="flex items-center gap-2 mb-1">
                            <h3 className="font-medium text-gray-900 truncate">{member.username}</h3>
                            {getRoleIcon(member.role)}
                            {member.id === currentUserId && (
                              <Badge variant="outline" className="text-xs">You</Badge>
                            )}
                          </div>

                          <div className="flex items-center gap-2 mb-1">
                            <p className="text-sm text-gray-500 truncate">{member.email}</p>
                            {getRoleBadge(member.role)}
                          </div>

                          <div className="flex items-center gap-2">
                            <span className={`text-xs font-medium ${statusInfo.color}`}>
                              {statusInfo.text}
                            </span>
                            {presence?.custom_message && (
                              <span className="text-xs text-gray-400 italic truncate">
                                "{presence.custom_message}"
                              </span>
                            )}
                          </div>
                        </div>
                      </div>

                      {/* Admin actions - disabled for now */}
                      {isAdmin && member.id !== currentUserId && (
                        <AlertDialog>
                          <AlertDialogTrigger asChild>
                            <Button
                              variant="ghost"
                              size="sm"
                              className="text-red-600"
                            >
                              Remove
                            </Button>
                          </AlertDialogTrigger>

                          <AlertDialogContent>
                            <AlertDialogHeader>
                              <AlertDialogTitle>Remove member?</AlertDialogTitle>
                              <AlertDialogDescription>
                                Are you sure you want to remove <strong>{member.username}</strong> from the group?
                                This action cannot be undone.
                              </AlertDialogDescription>
                            </AlertDialogHeader>
                            <AlertDialogFooter>
                              <AlertDialogCancel>Huỷ</AlertDialogCancel>
                              <AlertDialogAction onClick={() => handleRemoveMember(member.id)}>
                                Xoá
                              </AlertDialogAction>
                            </AlertDialogFooter>
                          </AlertDialogContent>
                        </AlertDialog>
                      )}
                    </div>
                  );
                })}

                {filteredMembers.length === 0 && (
                  <div className="text-center py-12 text-gray-500">
                    <Users className="w-12 h-12 mx-auto mb-3 text-gray-300" />
                    <p>No members found</p>
                    {searchQuery && (
                      <p className="text-sm mt-1">Try a different search term</p>
                    )}
                  </div>
                )}
              </div>
            ) : (
              <div className="space-y-2">
                {searchQuery.trim().length < 2 ? (
                  <div className="text-center py-12 text-gray-500">
                    <Search className="w-12 h-12 mx-auto mb-3 text-gray-300" />
                    <p>Enter at least 2 characters to search for users</p>
                  </div>
                ) : searchLoading ? (
                  <div className="text-center py-12 text-gray-500">
                    <Loader2 className="w-8 h-8 mx-auto mb-3 animate-spin text-gray-400" />
                    <p>Searching for users...</p>
                  </div>
                ) : (
                  <>
                    {filteredAvailableUsers.map((user) => (
                      <div
                        key={user.id}
                        className="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 transition-colors duration-200 group border border-transparent hover:border-gray-200"
                      >
                        <div className="flex items-center gap-3 flex-1 min-w-0">
                          <img
                            className="w-12 h-12 rounded-full object-cover border-2 border-gray-100 flex-shrink-0"
                            src={
                              user.avatar
                                ? `http://localhost:8000/storage/avatar/${user.avatar}`
                                : "/default-avatar.png"
                            }
                            alt={user.username}
                          />
                          <div className="flex-1 min-w-0">
                            <h3 className="font-medium text-gray-900 truncate">{user.username}</h3>
                            <p className="text-sm text-gray-500 truncate">{user.email}</p>
                            {user.name && (
                              <p className="text-xs text-gray-400 truncate">{user.name}</p>
                            )}
                          </div>
                        </div>

                        <Button
                          variant="outline"
                          size="sm"
                          onClick={() => handleAddMember(user.id)}
                          disabled={loading}
                          className="opacity-0 group-hover:opacity-100 transition-opacity duration-200 shrink-0"
                        >
                          {loading ? (
                            <Loader2 className="w-4 h-4 mr-1 animate-spin" />
                          ) : (
                            <Plus className="w-4 h-4 mr-1" />
                          )}
                          Add
                        </Button>
                      </div>
                    ))}

                    {filteredAvailableUsers.length === 0 && (
                      <div className="text-center py-12 text-gray-500">
                        <UserCheck className="w-12 h-12 mx-auto mb-3 text-gray-300" />
                        <p>No users found</p>
                        <p className="text-sm mt-1">Try a different search term</p>
                      </div>
                    )}
                  </>
                )}
              </div>
            )}
          </div>

          {/* Footer */}
          <div className="pt-4 border-t flex justify-between items-center">
            <div className="text-sm text-gray-500 flex items-center gap-4">
              {activeTab === 'members' ? (
                <>
                  <span>{filteredMembers.length} member(s)</span>
                  <span>{getOnlineMembersCount()} in room</span>
                </>
              ) : (
                <span>
                  {searchQuery.trim().length >= 2
                    ? `${filteredAvailableUsers.length} user(s) found`
                    : 'Ready to search'
                  }
                </span>
              )}
            </div>
            <Button
              variant="outline"
              onClick={() => setShowMembersModal(false)}
            >
              Close
            </Button>
          </div>
        </DialogContent>
      </Dialog>
    </>
  );
};