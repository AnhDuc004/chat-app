import { useState } from "react";
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from "@/components/ui/card";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Textarea } from "@/components/ui/textarea";
import { Avatar, AvatarFallback, AvatarImage } from "@/components/ui/avatar";
import { Badge } from "@/components/ui/badge";
import { Separator } from "@/components/ui/separator";
import { Switch } from "@/components/ui/switch";
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select";
import { Camera, Edit2, Save, X, Circle } from "lucide-react";
import { useNavigate } from "react-router-dom";
import { useEffect } from "react";
import { toast } from "sonner";
import api from "@/lib/axios";
import { usePresence, PresenceStatus } from "@/hooks/usePresence";
import { PresenceIndicator } from "@/components/PresenceIndicator";

export function ProfilePage() {
  const navigate = useNavigate();
  const [isEditing, setIsEditing] = useState(false);
  const [profile, setProfile] = useState({
    name: "",
    email: "",
    bio: "",
    status: "",
    phone: "",
    avatar: null,
  });

  const {
    currentUserPresence,
    updatePresence,
    loading: presenceLoading
  } = usePresence();

  const [customMessageInput, setCustomMessageInput] = useState("");
  const [customMessageTimeout, setCustomMessageTimeout] = useState<NodeJS.Timeout | null>(null);

  const [notifications, setNotifications] = useState({
    messages: true,
    mentions: true,
    videoCalls: true,
    sounds: false,
  });

  useEffect(() => {
    const fetchProfile = async () => {
      try {
        const res = await api.get("/user/profile");
        const data = res.data.data;
        setProfile({
          name: `${data.first_name} ${data.last_name}`,
          email: data.email,
          bio: data.bio || "",
          status: data.status || "",
          phone: data.phone || "",
          avatar: data.avatar || null,
        });
      } catch (err) {
        console.error("Error fetching profile:", err);
      }
    };

    fetchProfile();
  }, []);

  // Sync custom message input with current presence
  useEffect(() => {
    setCustomMessageInput(currentUserPresence?.custom_message || "");
  }, [currentUserPresence?.custom_message]);

  const handleLogout = () => {
    localStorage.removeItem("access_token");
    localStorage.removeItem("refresh_token");
    navigate("/login");
  };

  const handleSave = async () => {
    try {
      const [first_name, ...rest] = profile.name.split(" ");
      const last_name = rest.join(" ");

      const formData = new FormData();
      formData.append("first_name", first_name);
      formData.append("last_name", last_name);
      formData.append("email", profile.email || "");
      formData.append("bio", profile.bio || "");
      formData.append("status", profile.status || "");
      formData.append("phone", profile.phone || "");
      formData.append("avatar", profile.avatar || "");

      if (profile.avatar instanceof File) {
        formData.append("avatar", profile.avatar);
      }

      const res = await api.post("/user/profile?_method=PUT", formData, {
        headers: {
          "Content-Type": "multipart/form-data",
        },
      });

      if (res.data.success) {
        toast.success("Profile updated successfully");
        setIsEditing(false);
      }
    } catch (err) {
      console.error("Failed to update profile:", err);
      toast.error("Failed to update profile");
    }
  };

  const handlePresenceChange = async (status: PresenceStatus, customMessage?: string) => {
    try {
      await updatePresence(status, customMessage);
      toast.success("Status updated successfully");
    } catch (err) {
      toast.error("Failed to update status");
    }
  };

  const handleCustomMessageChange = (value: string) => {
    setCustomMessageInput(value);

    // Clear existing timeout
    if (customMessageTimeout) {
      clearTimeout(customMessageTimeout);
    }

    // Set new timeout to update after user stops typing (debounce)
    const timeout = setTimeout(() => {
      handlePresenceChange(
        currentUserPresence?.status || 'online',
        value || undefined
      );
    }, 1000); // Wait 1 second after user stops typing

    setCustomMessageTimeout(timeout);
  };

  // Cleanup timeout on unmount
  useEffect(() => {
    return () => {
      if (customMessageTimeout) {
        clearTimeout(customMessageTimeout);
      }
    };
  }, [customMessageTimeout]);

  const getPresenceStatusColor = (status: PresenceStatus) => {
    switch (status) {
      case 'online':
        return 'text-green-600 bg-green-50';
      case 'away':
        return 'text-yellow-600 bg-yellow-50';
      case 'busy':
        return 'text-red-600 bg-red-50';
      case 'offline':
      default:
        return 'text-gray-600 bg-gray-50';
    }
  };

  return (
    <div className="p-6 max-w-4xl mx-auto space-y-6">
      {/* Profile Header */}
      <Card>
        <CardHeader>
          <div className="flex items-center justify-between">
            <div>
              <CardTitle>Profile Information</CardTitle>
              <CardDescription>
                Manage your account settings and preferences
              </CardDescription>
            </div>
            <Button
              variant={isEditing ? "destructive" : "outline"}
              onClick={() => setIsEditing(!isEditing)}
            >
              {isEditing ? (
                <>
                  <X className="h-4 w-4 mr-2" />
                  Cancel
                </>
              ) : (
                <>
                  <Edit2 className="h-4 w-4 mr-2" />
                  Edit
                </>
              )}
            </Button>
          </div>
        </CardHeader>
        <CardContent className="space-y-6">
          {/* Avatar Section */}
          <div className="flex items-center space-x-4">
            <div className="relative">
              <Avatar className="h-20 w-20">
                <AvatarImage
                  src={profile.avatar ? `http://localhost:8000/storage/avatar/${profile.avatar}` : "/placeholder.svg"}
                />
                <AvatarFallback className="text-lg">
                  {profile.name.split(' ').map(n => n[0]).join('').toUpperCase() || 'U'}
                </AvatarFallback>
              </Avatar>

              {/* Presence indicator */}
              {currentUserPresence && (
                <div className="absolute -bottom-1 -right-1">
                  <PresenceIndicator presence={currentUserPresence} size="lg" />
                </div>
              )}

              {isEditing && (
                <Button
                  size="icon"
                  variant="secondary"
                  className="absolute -bottom-2 -right-2 h-8 w-8"
                >
                  <Camera className="h-4 w-4" />
                </Button>
              )}
            </div>
            <div className="space-y-2">
              <h3 className="text-lg font-semibold">{profile.name}</h3>
              <p className="text-sm text-muted-foreground">{profile.email}</p>

              {/* Current presence status */}
              {currentUserPresence && (
                <div className="flex items-center space-x-2">
                  <Badge
                    variant="secondary"
                    className={getPresenceStatusColor(currentUserPresence.status)}
                  >
                    <Circle className="w-2 h-2 mr-1 fill-current" />
                    {currentUserPresence.status.charAt(0).toUpperCase() + currentUserPresence.status.slice(1)}
                  </Badge>
                  {currentUserPresence.custom_message && (
                    <span className="text-sm text-muted-foreground">
                      {currentUserPresence.custom_message}
                    </span>
                  )}
                </div>
              )}
            </div>
          </div>

          <Separator />

          {/* Profile Form */}
          <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div className="space-y-2">
              <Label htmlFor="name">Display Name</Label>
              <Input
                id="name"
                value={profile.name}
                onChange={(e) => setProfile({ ...profile, name: e.target.value })}
                disabled={!isEditing}
              />
            </div>

            <div className="space-y-2">
              <Label htmlFor="email">Email</Label>
              <Input
                id="email"
                type="email"
                value={profile.email}
                onChange={(e) => setProfile({ ...profile, email: e.target.value })}
                disabled
              />
            </div>

            <div className="space-y-2">
              <Label htmlFor="status">Status</Label>
              <Input
                id="status"
                value={profile.status}
                onChange={(e) => setProfile({ ...profile, status: e.target.value })}
                disabled
              />
            </div>

            <div className="space-y-2">
              <Label htmlFor="phone">Phone</Label>
              <Input
                id="phone"
                value={profile.phone}
                onChange={(e) => setProfile({ ...profile, phone: e.target.value })}
                disabled={!isEditing}
              />
            </div>
          </div>

          <div className="space-y-2">
            <Label htmlFor="bio">Bio</Label>
            <Textarea
              id="bio"
              value={profile.bio}
              onChange={(e) => setProfile({ ...profile, bio: e.target.value })}
              disabled={!isEditing}
              rows={3}
            />
          </div>

          {isEditing && (
            <div className="flex justify-end">
              <Button onClick={handleSave}>
                <Save className="h-4 w-4 mr-2" />
                Save Changes
              </Button>
            </div>
          )}
        </CardContent>
      </Card>

      {/* Presence Settings */}
      <Card>
        <CardHeader>
          <CardTitle>Online Status</CardTitle>
          <CardDescription>
            Manage your online presence and availability
          </CardDescription>
        </CardHeader>
        <CardContent className="space-y-4">
          <div className="space-y-2">
            <Label htmlFor="presence-status">Status</Label>
            <Select
              value={currentUserPresence?.status || 'offline'}
              onValueChange={(value: PresenceStatus) => handlePresenceChange(value, currentUserPresence?.custom_message || undefined)}
              disabled={presenceLoading}
            >
              <SelectTrigger>
                <SelectValue placeholder="Select status" />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="online">
                  <div className="flex items-center space-x-2">
                    <Circle className="w-3 h-3 fill-green-500 text-green-500" />
                    <span>Online</span>
                  </div>
                </SelectItem>
                <SelectItem value="away">
                  <div className="flex items-center space-x-2">
                    <Circle className="w-3 h-3 fill-yellow-500 text-yellow-500" />
                    <span>Away</span>
                  </div>
                </SelectItem>
                <SelectItem value="busy">
                  <div className="flex items-center space-x-2">
                    <Circle className="w-3 h-3 fill-red-500 text-red-500" />
                    <span>Busy</span>
                  </div>
                </SelectItem>
                <SelectItem value="offline">
                  <div className="flex items-center space-x-2">
                    <Circle className="w-3 h-3 fill-gray-400 text-gray-400" />
                    <span>Offline</span>
                  </div>
                </SelectItem>
              </SelectContent>
            </Select>
          </div>

          <div className="space-y-2">
            <Label htmlFor="custom-message">Custom Message</Label>
            <Input
              id="custom-message"
              placeholder="What's your status?"
              value={customMessageInput}
              onChange={(e) => handleCustomMessageChange(e.target.value)}
              disabled={presenceLoading}
            />
            <p className="text-xs text-muted-foreground">
              Let others know what you're up to (updates after you stop typing)
            </p>
          </div>

          {currentUserPresence && (
            <div className="p-3 bg-muted rounded-lg">
              <p className="text-sm font-medium mb-1">Current Status:</p>
              <PresenceIndicator
                presence={currentUserPresence}
                showText
                showCustomMessage
              />
            </div>
          )}
        </CardContent>
      </Card>

      {/* Notification Settings */}
      <Card>
        <CardHeader>
          <CardTitle>Notifications</CardTitle>
          <CardDescription>
            Configure your notification preferences
          </CardDescription>
        </CardHeader>
        <CardContent className="space-y-4">
          <div className="flex items-center justify-between">
            <div>
              <p className="font-medium">Direct Messages</p>
              <p className="text-sm text-muted-foreground">
                Get notified when someone sends you a direct message
              </p>
            </div>
            <Switch
              checked={notifications.messages}
              onCheckedChange={(checked) =>
                setNotifications({ ...notifications, messages: checked })
              }
            />
          </div>

          <div className="flex items-center justify-between">
            <div>
              <p className="font-medium">Mentions</p>
              <p className="text-sm text-muted-foreground">
                Get notified when someone mentions you
              </p>
            </div>
            <Switch
              checked={notifications.mentions}
              onCheckedChange={(checked) =>
                setNotifications({ ...notifications, mentions: checked })
              }
            />
          </div>

          <div className="flex items-center justify-between">
            <div>
              <p className="font-medium">Video Calls</p>
              <p className="text-sm text-muted-foreground">
                Get notified when someone starts a video call
              </p>
            </div>
            <Switch
              checked={notifications.videoCalls}
              onCheckedChange={(checked) =>
                setNotifications({ ...notifications, videoCalls: checked })
              }
            />
          </div>

          <div className="flex items-center justify-between">
            <div>
              <p className="font-medium">Sound Notifications</p>
              <p className="text-sm text-muted-foreground">
                Play sound when receiving notifications
              </p>
            </div>
            <Switch
              checked={notifications.sounds}
              onCheckedChange={(checked) =>
                setNotifications({ ...notifications, sounds: checked })
              }
            />
          </div>
        </CardContent>
      </Card>

      {/* Account Actions */}
      <Card>
        <CardHeader>
          <CardTitle>Account Actions</CardTitle>
          <CardDescription>
            Manage your account settings
          </CardDescription>
        </CardHeader>
        <CardContent className="space-y-4">
          <div className="flex items-center justify-between">
            <div>
              <p className="font-medium">Change Password</p>
              <p className="text-sm text-muted-foreground">
                Update your account password
              </p>
            </div>
            <Button variant="outline">Change Password</Button>
          </div>

          <div className="flex items-center justify-between">
            <div>
              <p className="font-medium text-destructive">Delete Account</p>
              <p className="text-sm text-muted-foreground">
                Permanently delete your account and all data
              </p>
            </div>
            <Button variant="destructive">Delete Account</Button>
          </div>

          <Separator />

          <div className="flex justify-center">
            <Button variant="outline" className="w-full max-w-xs" onClick={handleLogout}>
              Log Out
            </Button>
          </div>
        </CardContent>
      </Card>
    </div>
  );
}