// HomePage.tsx
import { useEffect, useState, useCallback } from "react";
import api from "@/lib/axios";
import {
  Card, CardContent, CardDescription, CardHeader, CardTitle
} from "@/components/ui/card";
import { Input } from "@/components/ui/input";
import { Button } from "@/components/ui/button";
import { Avatar, AvatarFallback } from "@/components/ui/avatar";
import { MessageCircle, Users, Hash, Plus, Bell, UserPlus, Loader2 } from "lucide-react";
import { useToast } from "@/components/ui/use-toast";
import { CreateRoomModal } from "@/components/CreateRoomModal";
import { useRooms } from "@/contexts/RoomsContext";


interface User {
  id: number;
  email: string;
  name?: string;
  avatar?: string;
}

export function HomePage() {
  const [isModalOpen, setIsModalOpen] = useState(false);
  const { toast } = useToast();
  const [emailQuery, setEmailQuery] = useState("");
  const [searchResults, setSearchResults] = useState<User[]>([]);
  const [isSearching, setIsSearching] = useState(false);
  const [isCreating, setIsCreating] = useState(false);
  const { fetchRooms } = useRooms();


  const searchUsers = useCallback(async (query: string) => {
    if (query.trim().length < 2) {
      setSearchResults([]);
      return;
    }

    setIsSearching(true);
    try {
      const res = await api.get("/user/search", {
        params: { query: query.trim() },
      });

      setSearchResults(res.data.data);
    } catch (err: any) {
      console.error("Search error:", err);
      toast({
        title: "Search Error",
        description: err.response?.data?.message || "Failed to search users",
        variant: "destructive"
      });
      setSearchResults([]);
    } finally {
      setIsSearching(false);
    }
  }, [toast]);

  useEffect(() => {
    const timeout = setTimeout(() => {
      searchUsers(emailQuery);
    }, 300);

    return () => clearTimeout(timeout);
  }, [emailQuery, searchUsers]);

  const createDirectRoom = async (user: User) => {
    setIsCreating(true);
    try {
      const res = await api.post("/user/rooms", {
        name: user.name || user.email,
        type: "direct",
        user_ids: [user.id],
      });

      toast({
        title: "Room created",
        description: `New conversation with ${user.email}`,
      });

      setEmailQuery("");
      setSearchResults([]);
      await fetchRooms();
    } catch (err: any) {
      console.error("Create room error:", err);
      toast({
        title: "Error",
        description: err.response?.data?.message || "Could not create room",
        variant: "destructive",
      });
    } finally {
      setIsCreating(false);
    }
  };

  return (
    <div className="p-6 max-w-4xl mx-auto space-y-6">
      <div className="space-y-2">
        <h1 className="text-3xl font-bold">Welcome back!</h1>
        <p className="text-muted-foreground">Start a conversation by searching an email</p>
      </div>

      {/* Search Input */}
      <div className="space-y-2">
        <Input
          placeholder="Search by email"
          value={emailQuery}
          onChange={(e) => setEmailQuery(e.target.value)}
        />
        {isSearching && (
          <Loader2 className="w-4 h-4 animate-spin text-muted-foreground" />
        )}
        {searchResults.length > 0 && (
          <div className="border rounded-md p-2 space-y-1 bg-background max-h-60 overflow-y-auto">
            {searchResults.map((user) => (
              <div
                key={user.id}
                className="flex items-center justify-between p-2 rounded hover:bg-muted cursor-pointer"
                onClick={() => createDirectRoom(user)}
              >
                <div className="flex items-center gap-2">
                  <Avatar className="h-8 w-8">
                    <AvatarFallback>{user.email[0]}</AvatarFallback>
                  </Avatar>
                  <div>
                    <p className="text-sm font-medium">{user.email}</p>
                    {user.name && (
                      <p className="text-xs text-muted-foreground">{user.name}</p>
                    )}
                  </div>
                </div>
                <UserPlus className="h-4 w-4 text-muted-foreground" />
              </div>
            ))}
          </div>
        )}
        {emailQuery.trim().length >= 2 && !isSearching && searchResults.length === 0 && (
          <p className="text-sm text-muted-foreground text-center py-2">
            No users found for "{emailQuery}"
          </p>
        )}
      </div>

      {/* (Bạn có thể giữ lại phần thống kê & recent activity ở đây nếu muốn) */}
      <Card>
        <CardHeader>
          <CardTitle>Quick Actions</CardTitle>
          <CardDescription>
            Get started with common tasks
          </CardDescription>
        </CardHeader>
        <CardContent>
          <div className="flex flex-wrap gap-3">
            <Button onClick={() => setIsModalOpen(true)}>
              <Plus className="h-4 w-4 mr-2" />
              Create Conversation
            </Button>
            <Button variant="outline">
              <Users className="h-4 w-4 mr-2" />
              Invite Friends
            </Button>
            <Button variant="outline">
              <MessageCircle className="h-4 w-4 mr-2" />
              Start Video Call
            </Button>
          </div>
        </CardContent>
      </Card>
      <CreateRoomModal open={isModalOpen} onOpenChange={setIsModalOpen} />
    </div>
  );
}
