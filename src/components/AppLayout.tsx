import { useState, useEffect } from "react";
import { Outlet, NavLink, useLocation } from "react-router-dom";

import {
  Home,
  User,
  Settings,
  Plus,
  Search,
  Hash,
  Lock
} from "lucide-react";

import {
  Sidebar,
  SidebarContent,
  SidebarGroup,
  SidebarGroupContent,
  SidebarGroupLabel,
  SidebarMenu,
  SidebarMenuButton,
  SidebarMenuItem,
  SidebarTrigger,
  useSidebar,
} from "@/components/ui/sidebar";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { ScrollArea } from "@/components/ui/scroll-area";
import { Avatar, AvatarFallback, AvatarImage } from "@/components/ui/avatar";
import api from "@/lib/axios";
import { useRooms } from "@/contexts/RoomsContext";
import { PresenceIndicator } from "./PresenceIndicator";

const navigationItems = [
  { title: "Home", url: "/", icon: Home },
  { title: "Profile", url: "/profile", icon: User },
  { title: "Settings", url: "/settings", icon: Settings },
];

function AppSidebar() {
  const { rooms, setRooms } = useRooms();
  const { state } = useSidebar();
  const isCollapsed = state === "collapsed";
  const location = useLocation();
  const currentPath = location.pathname;

  const [user, setUser] = useState({
    username: "",
    avatar: "",
    status: "",
  });

  useEffect(() => {
    const fetchUser = async () => {
      try {
        const res = await api.get("/user/profile");
        const data = res.data.data;
        setUser({
          username: data.username,
          avatar: data.avatar,
          status: data.status,
        });
      } catch (err) {
        console.error("Error fetching user:", err);
      }
    };

    const fetchRooms = async () => {
      try {
        const res = await api.get("/user/rooms");
        setRooms(res.data.data);
      } catch (err) {
        console.error("Error fetching rooms:", err);
      }
    };

    fetchUser();
    fetchRooms();
  }, []);

  const getNavCls = ({ isActive }: { isActive: boolean }) =>
    isActive ? "bg-primary text-primary-foreground" : "hover:bg-muted/50";

  const groupRooms = rooms.filter((room) => room.type === "group");
  const privateRooms = rooms.filter((room) => room.type === "direct");

  return (
    <Sidebar className={isCollapsed ? "w-16" : "w-72"} collapsible="icon">
      <SidebarContent className="flex flex-col h-full">
        {/* User Profile */}
        <div className="p-4 border-b border-border">
          <div className="flex items-center gap-3">
            <Avatar className="h-8 w-8">
              <AvatarImage src={user.avatar || "/placeholder.svg"} />
              <AvatarFallback>
                {user.username.charAt(0)}
              </AvatarFallback>
            </Avatar>
            {!isCollapsed && (
              <div className="flex-1 min-w-0">
                <p className="text-sm font-medium truncate">
                  {user.username}
                </p>
              </div>
            )}
          </div>
        </div>

        {/* Navigation */}
        <SidebarGroup>
          <SidebarGroupLabel>Navigation</SidebarGroupLabel>
          <SidebarGroupContent>
            <SidebarMenu>
              {navigationItems.map((item) => (
                <SidebarMenuItem key={item.title}>
                  <SidebarMenuButton asChild>
                    <NavLink to={item.url} end className={getNavCls}>
                      <item.icon className="h-4 w-4" />
                      {!isCollapsed && <span>{item.title}</span>}
                    </NavLink>
                  </SidebarMenuButton>
                </SidebarMenuItem>
              ))}
            </SidebarMenu>
          </SidebarGroupContent>
        </SidebarGroup>

        {/* Conversations */}
        <SidebarGroup className="flex-1">
          <div className="flex items-center justify-between px-2">
            <SidebarGroupLabel>Conversations</SidebarGroupLabel>
            {!isCollapsed && (
              <Button variant="ghost" size="icon" className="h-6 w-6">
                <Plus className="h-4 w-4" />
              </Button>
            )}
          </div>

          {!isCollapsed && (
            <div className="px-2 pb-2">
              <div className="relative">
                <Search className="absolute left-2 top-2.5 h-4 w-4 text-muted-foreground" />
                <Input
                  placeholder="Search conversations..."
                  className="pl-8 h-8"
                />
              </div>
            </div>
          )}

          <SidebarGroupContent>
            <ScrollArea className="flex-1 space-y-4 p-1">

              {/* Group Rooms */}
              {groupRooms.length > 0 && (
                <>
                  <SidebarGroupLabel>Group Rooms</SidebarGroupLabel>
                  <SidebarMenu>
                    {groupRooms.map((room) => (
                      <SidebarMenuItem key={room.id}>
                        <SidebarMenuButton asChild>
                          <NavLink
                            to={`/chat/${room.id}`}
                            className={({ isActive }) =>
                              isActive
                                ? "bg-primary text-primary-foreground"
                                : "hover:bg-muted/50"
                            }
                          >
                            <div className="flex items-center gap-2 w-full">
                              <Hash className="h-4 w-4 text-muted-foreground" />
                              {!isCollapsed && (
                                <span className="flex-1 truncate">{room.name}</span>
                              )}
                            </div>
                          </NavLink>
                        </SidebarMenuButton>
                      </SidebarMenuItem>
                    ))}
                  </SidebarMenu>
                </>
              )}

              {/* Private Chats */}
              {privateRooms.length > 0 && (
                <>
                  <SidebarGroupLabel>Private Chats</SidebarGroupLabel>
                  <SidebarMenu>
                    {privateRooms.map((room) => (
                      <SidebarMenuItem key={room.id}>
                        <SidebarMenuButton asChild>
                          <NavLink
                            to={`/chat/${room.id}`}
                            className={({ isActive }) =>
                              isActive
                                ? "bg-primary text-primary-foreground"
                                : "hover:bg-muted/50"
                            }
                          >
                            <div className="flex items-center gap-2 w-full">
                              <Lock className="h-4 w-4 text-muted-foreground" />
                              {!isCollapsed && (
                                <span className="flex-1 truncate">{room.name}</span>
                              )}
                            </div>
                          </NavLink>
                        </SidebarMenuButton>
                      </SidebarMenuItem>
                    ))}
                  </SidebarMenu>
                </>
              )}
            </ScrollArea>
          </SidebarGroupContent>
        </SidebarGroup>
      </SidebarContent>
    </Sidebar>
  );
}

export function AppLayout() {
  return (
    <div className="min-h-screen flex w-full bg-background">
      <AppSidebar />
      <div className="flex-1 flex flex-col min-w-0">
        <header className="h-12 flex items-center border-b border-border px-4 pl-10">
          <SidebarTrigger />
        </header>
        <main className="flex-1 p-4">
          <Outlet />
        </main>
      </div>
    </div>
  );
}
