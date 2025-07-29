import { useState } from "react";
import { Outlet, NavLink, useLocation } from "react-router-dom";

import {
  Home,
  User,
  MessageCircle,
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
import { useEffect } from "react";
import axios from "axios";


const navigationItems = [
  { title: "Home", url: "/", icon: Home },
  { title: "Profile", url: "/profile", icon: User },
  { title: "Settings", url: "/settings", icon: Settings },
];

const conversations = [
  { id: "1", name: "general", type: "public", unread: 3 },
  { id: "2", name: "random", type: "public", unread: 0 },
  { id: "3", name: "tech-talk", type: "public", unread: 1 },
  { id: "4", name: "Direct Message", type: "private", unread: 2 },
  { id: "5", name: "Team Chat", type: "private", unread: 0 },
];

function AppSidebar() {
  const { state } = useSidebar();
  const isCollapsed = state === "collapsed";
  const location = useLocation();
  const currentPath = location.pathname;
  const [rooms, setRooms] = useState([]);


  const [user, setUser] = useState({
    first_name: "",
    last_name: "",
    avatar: "",
    status: "",
  });

  useEffect(() => {
    const fetchUser = async () => {
      try {
        const token = localStorage.getItem("access_token");
        const res = await axios.get("http://localhost:8000/api/user/profile", {
          headers: {
            Authorization: `Bearer ${token}`,
          },
        });
        const data = res.data.data;
        setUser({
          first_name: data.first_name,
          last_name: data.last_name,
          avatar: data.avatar,
          status: data.status,
        });
      } catch (err) {
        console.error("Error fetching user:", err);
      }
    };

    const fetchRooms = async () => {
      try {
        const token = localStorage.getItem("access_token");
        const res = await axios.get("http://localhost:8000/api/user/rooms", {
          headers: { Authorization: `Bearer ${token}` },
        });
        setRooms(res.data.data);
      } catch (err) {
        console.error("Error fetching rooms:", err);
      }
    };

    fetchRooms();
    fetchUser();
  }, []);

  const isActive = (path: string) => currentPath === path;
  const getNavCls = ({ isActive }: { isActive: boolean }) =>
    isActive ? "bg-primary text-primary-foreground" : "hover:bg-muted/50";

  return (
    <Sidebar className={isCollapsed ? "w-16" : "w-72"} collapsible="icon">
      <SidebarContent className="flex flex-col h-full">
        {/* User Profile Section */}
        {/* User Profile Section */}
        <div className="p-4 border-b border-border">
          <div className="flex items-center gap-3">
            <Avatar className="h-8 w-8">
              <AvatarImage src={user.avatar || "/placeholder.svg"} />
              <AvatarFallback>
                {user.first_name.charAt(0)}
                {user.last_name.charAt(0)}
              </AvatarFallback>
            </Avatar>
            {!isCollapsed && (
              <div className="flex-1 min-w-0">
                <p className="text-sm font-medium truncate">
                  {user.first_name} {user.last_name}
                </p>
                <p className="text-xs text-muted-foreground truncate">
                  {user.status || "Online"}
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
            <ScrollArea className="flex-1">
              <SidebarMenu>
                {rooms.map((room) => (
                  <SidebarMenuItem key={room.id}>
                    <SidebarMenuButton asChild>
                      <NavLink
                        to={`/chat/${room.id}`}
                        className={({ isActive }) =>
                          isActive ? "bg-primary text-primary-foreground" : "hover:bg-muted/50"
                        }
                      >
                        <div className="flex items-center gap-2 w-full">
                          {room.type === "group" ? (
                            <Hash className="h-4 w-4 text-muted-foreground" />
                          ) : (
                            <Lock className="h-4 w-4 text-muted-foreground" />
                          )}
                          {!isCollapsed && (
                            <span className="flex-1 truncate">{room.name}</span>
                          )}
                        </div>
                      </NavLink>
                    </SidebarMenuButton>
                  </SidebarMenuItem>
                ))}
              </SidebarMenu>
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
      {/* Sidebar là flex item đầu tiên */}
      <AppSidebar />

      {/* Main content */}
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
