import { useState, useRef } from "react";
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
// import { useNavigate } from "react-router-dom";
import { useEffect } from "react";
import { toast } from "sonner";
import api from "@/lib/axios";
import { usePresence, PresenceStatus } from "@/hooks/usePresence";
import { PresenceIndicator } from "@/components/PresenceIndicator";

export function ProfilePage() {
  // const navigate = useNavigate();
  const [isEditing, setIsEditing] = useState(false);
  const [profile, setProfile] = useState({
    username: "",
    email: "",
    bio: "",
    status: "",
    phone: "",
    avatar: null,
  });

  const fileInputRef = useRef<HTMLInputElement>(null);
  const [avatarPreview, setAvatarPreview] = useState<string | null>(null);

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
        console.log("Fetching profile..."); // Debug log
        const res = await api.get("/user/profile");
        console.log("Profile response:", res.data); // Debug log

        const data = res.data.data;
        const profileData = {
          username: data.username || "",
          email: data.email || "",
          bio: data.bio || "",
          status: data.status || "active",
          phone: data.phone || "",
          avatar: data.avatar || null,
        };

        console.log("Setting profile data:", profileData); // Debug log
        setProfile(profileData);

        // Set avatar preview nếu có avatar từ server
        if (data.avatar) {
          setAvatarPreview(data.avatar);
        }
      } catch (err) {
        console.error("Error fetching profile:", err);
        console.error("Error details:", err.response?.data);
        toast.error("Failed to load profile");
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
    // navigate("/login");
    window.location.href = "/login";
  };

  const handleAvatarClick = () => {
    if (isEditing) {
      fileInputRef.current?.click();
    }
  };

  const handleAvatarChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (!file) return;

    // Validate file type
    if (!file.type.startsWith('image/')) {
      toast.error("Please select an image file");
      return;
    }

    // Validate file size (max 5MB)
    if (file.size > 5 * 1024 * 1024) {
      toast.error("Image size must be less than 5MB");
      return;
    }

    // Set file to profile state
    setProfile(prev => ({ ...prev, avatar: file }));

    // Create preview URL
    const previewUrl = URL.createObjectURL(file);
    setAvatarPreview(previewUrl);
  };

  const handleSave = async () => {
    try {
      console.log("Saving profile data:", profile); // Debug log

      // Try different approaches based on what backend expects

      // Approach 1: FormData (current)
      const formData = new FormData();
      if (profile.username) formData.append("username", profile.username);
      if (profile.email) formData.append("email", profile.email);
      if (profile.bio) formData.append("bio", profile.bio);
      if (profile.phone) formData.append("phone", profile.phone);

      // Maybe backend expects first_name/last_name instead?
      // formData.append("first_name", profile.username);
      // formData.append("last_name", "");

      if (profile.avatar instanceof File) {
        formData.append("avatar", profile.avatar);
      }

      // Debug: Log FormData contents
      console.log("FormData contents:");
      for (let [key, value] of formData.entries()) {
        console.log(key, value);
      }

      const res = await api.post("/user/profile?_method=PUT", formData, {
        headers: {
          "Content-Type": "multipart/form-data",
        },
      });

      // Alternative approach if FormData doesn't work
      // const res = await api.put("/user/profile", {
      //   username: profile.username,
      //   email: profile.email,
      //   bio: profile.bio,
      //   phone: profile.phone,
      // });

      console.log("Update response:", res.data); // Debug log

      if (res.data.success) {
        toast.success("Profile updated successfully");
        setIsEditing(false);

        // Update all profile data from server response
        const updatedData = res.data.data;
        setProfile({
          username: updatedData.username || "",
          email: updatedData.email || "",
          bio: updatedData.bio || "",
          status: updatedData.status || "active",
          phone: updatedData.phone || "",
          avatar: updatedData.avatar || null,
        });

        // Update avatar preview
        if (updatedData.avatar) {
          setAvatarPreview(updatedData.avatar);
        }

        // Trigger refresh in AppLayout
        localStorage.setItem('profile_updated', Date.now().toString());
        window.dispatchEvent(new CustomEvent('profileUpdated'));
        if (window.refreshUserProfile) {
          window.refreshUserProfile();
        }
      } else {
        console.log("Server returned success=false:", res.data);
        toast.error(res.data.message || "Update failed");
      }
    } catch (err) {
      console.error("Failed to update profile:", err);
      console.error("Error details:", err.response?.data);

      // More specific error messages
      if (err.response?.status === 422) {
        const errors = err.response.data.errors;
        if (errors) {
          Object.keys(errors).forEach(key => {
            toast.error(`${key}: ${errors[key][0]}`);
          });
        } else {
          toast.error("Validation error occurred");
        }
      } else {
        toast.error(err.response?.data?.message || "Failed to update profile");
      }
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
      // Cleanup avatar preview URL
      if (avatarPreview && avatarPreview.startsWith('blob:')) {
        URL.revokeObjectURL(avatarPreview);
      }
    };
  }, [customMessageTimeout, avatarPreview]);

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
              <div
                className={`relative ${isEditing ? 'cursor-pointer' : ''}`}
                onClick={handleAvatarClick}
              >
                <Avatar className="h-20 w-20">
                  <AvatarImage
                    src={avatarPreview || undefined}
                    alt="Profile avatar"
                  />
                  <AvatarFallback className="text-lg">
                    {profile.username.charAt(0).toUpperCase() || 'U'}
                  </AvatarFallback>
                </Avatar>

                {/* Presence indicator */}
                {currentUserPresence && (
                  <div className="absolute -bottom-1 -right-1">
                    <PresenceIndicator presence={currentUserPresence} size="lg" />
                  </div>
                )}

                {isEditing && (
                  <div className="absolute inset-0 bg-black bg-opacity-50 rounded-full flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity">
                    <Camera className="h-6 w-6 text-white" />
                  </div>
                )}
              </div>

              {isEditing && (
                <Button
                  size="icon"
                  variant="secondary"
                  className="absolute -bottom-2 -right-2 h-8 w-8"
                  onClick={handleAvatarClick}
                >
                  <Camera className="h-4 w-4" />
                </Button>
              )}
            </div>
            <div className="space-y-2">
              <h3 className="text-lg font-semibold">@{profile.username}</h3>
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
              <Label htmlFor="username">Username</Label>
              <Input
                id="username"
                value={profile.username}
                onChange={(e) => setProfile({ ...profile, username: e.target.value })}
                disabled={!isEditing}
                placeholder="Enter your username"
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
                placeholder="Enter your email"
              />
            </div>

            <div className="space-y-2">
              <Label htmlFor="status">Account Status</Label>
              <Input
                id="status"
                value={profile.status}
                disabled
                className="bg-muted"
              />
            </div>

            <div className="space-y-2">
              <Label htmlFor="phone">Phone</Label>
              <Input
                id="phone"
                value={profile.phone}
                onChange={(e) => setProfile({ ...profile, phone: e.target.value })}
                disabled={!isEditing}
                placeholder="Enter your phone number"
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
              placeholder="Tell us about yourself..."
            />
          </div>

          {isEditing && (
            <div className="flex justify-end space-x-2">
              <Button variant="outline" onClick={() => setIsEditing(false)}>
                Cancel
              </Button>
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

      {/* Hidden File Input */}
      <input
        ref={fileInputRef}
        type="file"
        accept="image/*"
        onChange={handleAvatarChange}
        className="hidden"
      />
    </div>
  );
}