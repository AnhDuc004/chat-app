// components/CreateRoomModal.tsx
import { useEffect, useState, useCallback } from "react";
import api from "@/lib/axios";
import { Dialog, DialogContent, DialogHeader, DialogTitle } from "@/components/ui/dialog";
import { Input } from "@/components/ui/input";
import { Button } from "@/components/ui/button";
import { Textarea } from "@/components/ui/textarea";
import { Badge } from "@/components/ui/badge";
import { useToast } from "@/components/ui/use-toast";
import { Loader2, X, UserPlus } from "lucide-react";
import { useRooms } from "@/contexts/RoomsContext";

interface User {
    id: number;
    email: string;
    name?: string;
    avatar?: string;
}

interface CreateRoomModalProps {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    onRoomCreated?: (room: any) => void;
}

export function CreateRoomModal({ open, onOpenChange, onRoomCreated }: CreateRoomModalProps) {
    const { toast } = useToast();
    const [name, setName] = useState("");
    const [description, setDescription] = useState("");
    const [type, setType] = useState<"group" | "direct">("group");
    const [emailQuery, setEmailQuery] = useState("");
    const [searchResults, setSearchResults] = useState<User[]>([]);
    const [selectedUsers, setSelectedUsers] = useState<User[]>([]);
    const [isSearching, setIsSearching] = useState(false);
    const [isCreating, setIsCreating] = useState(false);
    const { fetchRooms } = useRooms();


    // Improved search with better error handling
    const searchUsers = useCallback(async (query: string) => {
        if (query.trim().length < 2) {
            setSearchResults([]);
            return;
        }

        setIsSearching(true);
        try {
            const res = await api.get(`/user/search`, {
                params: { query: query.trim() }
            });

            // Filter out already selected users
            const filteredResults = res.data.data.filter(
                (user: User) => !selectedUsers.some(selected => selected.id === user.id)
            );

            setSearchResults(filteredResults);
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
    }, [selectedUsers, toast]);

    // Debounced search effect
    useEffect(() => {
        const timeout = setTimeout(() => {
            searchUsers(emailQuery);
        }, 300); // Reduced debounce time

        return () => clearTimeout(timeout);
    }, [emailQuery, searchUsers]);

    // Create room with better validation
    const handleSubmit = async () => {
        // Validation
        if (!name.trim()) {
            toast({
                title: "Validation Error",
                description: "Room name is required",
                variant: "destructive"
            });
            return;
        }

        if (type === "direct" && selectedUsers.length !== 1) {
            toast({
                title: "Validation Error",
                description: "Direct conversation must have exactly one participant",
                variant: "destructive"
            });
            return;
        }

        if (type === "group" && selectedUsers.length === 0) {
            toast({
                title: "Validation Error",
                description: "Group conversation must have at least one participant",
                variant: "destructive"
            });
            return;
        }

        setIsCreating(true);
        try {
            const user_ids = selectedUsers.map(u => u.id);
            const res = await api.post("/user/rooms", {
                name: name.trim(),
                description: description.trim(),
                type,
                user_ids
            });
            await fetchRooms();
            toast({
                title: "Success!",
                description: `${res.data.data.name} has been created successfully.`,
            });

            // Call callback if provided
            onRoomCreated?.(res.data.data);

            // Reset form
            resetForm();
            onOpenChange(false);
        } catch (err: any) {
            console.error("Create room error:", err);
            toast({
                title: "Error",
                description: err.response?.data?.message || "Could not create room",
                variant: "destructive"
            });
        } finally {
            setIsCreating(false);
        }
    };

    const resetForm = () => {
        setName("");
        setDescription("");
        setSelectedUsers([]);
        setEmailQuery("");
        setSearchResults([]);
        setType("group");
    };

    const addUser = (user: User) => {
        if (!selectedUsers.find(u => u.id === user.id)) {
            setSelectedUsers(prev => [...prev, user]);
        }
        setEmailQuery("");
        setSearchResults([]);
    };

    const removeUser = (id: number) => {
        setSelectedUsers(prev => prev.filter(u => u.id !== id));
    };

    // Reset form when modal closes
    useEffect(() => {
        if (!open) {
            resetForm();
        }
    }, [open]);

    const isFormValid = name.trim() && (
        (type === "group" && selectedUsers.length > 0) ||
        (type === "direct" && selectedUsers.length === 1)
    );

    return (
        <Dialog open={open} onOpenChange={onOpenChange}>
            <DialogContent className="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle>Create New Conversation</DialogTitle>
                </DialogHeader>

                <div className="space-y-4">
                    {/* Room Name */}
                    <div className="space-y-2">
                        <label className="text-sm font-medium">Room Name *</label>
                        <Input
                            placeholder="Enter room name"
                            value={name}
                            onChange={(e) => setName(e.target.value)}
                            maxLength={100}
                        />
                    </div>

                    {/* Description */}
                    <div className="space-y-2">
                        <label className="text-sm font-medium">Description</label>
                        <Textarea
                            placeholder="Optional description"
                            value={description}
                            onChange={(e) => setDescription(e.target.value)}
                            maxLength={500}
                            rows={3}
                        />
                    </div>

                    {/* Room Type */}
                    <div className="space-y-2">
                        <label className="text-sm font-medium">Type</label>
                        <div className="flex gap-2">
                            <Button
                                type="button"
                                variant={type === "group" ? "default" : "outline"}
                                onClick={() => setType("group")}
                                className="flex-1"
                            >
                                <UserPlus className="w-4 h-4 mr-2" />
                                Group
                            </Button>
                            <Button
                                type="button"
                                variant={type === "direct" ? "default" : "outline"}
                                onClick={() => setType("direct")}
                                className="flex-1"
                            >
                                Direct
                            </Button>
                        </div>
                    </div>

                    {/* User Search */}
                    <div className="space-y-2">
                        <label className="text-sm font-medium">
                            Add Participants {type === "direct" ? "(1 required)" : "*"}
                        </label>
                        <div className="relative">
                            <Input
                                placeholder="Search by email address"
                                value={emailQuery}
                                onChange={(e) => setEmailQuery(e.target.value)}
                            />
                            {isSearching && (
                                <Loader2 className="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 animate-spin" />
                            )}
                        </div>

                        {/* Search Results */}
                        {searchResults.length > 0 && (
                            <div className="border rounded-md p-2 max-h-40 overflow-auto space-y-1">
                                {searchResults.map((user) => (
                                    <div
                                        key={user.id}
                                        className="flex items-center justify-between p-2 hover:bg-muted rounded-sm cursor-pointer"
                                        onClick={() => addUser(user)}
                                    >
                                        <div className="flex flex-col">
                                            <span className="text-sm font-medium">{user.email}</span>
                                            {user.name && (
                                                <span className="text-xs text-muted-foreground">{user.name}</span>
                                            )}
                                        </div>
                                        <UserPlus className="w-4 h-4 text-muted-foreground" />
                                    </div>
                                ))}
                            </div>
                        )}

                        {/* No results */}
                        {emailQuery.trim().length >= 2 && !isSearching && searchResults.length === 0 && (
                            <p className="text-sm text-muted-foreground text-center py-2">
                                No users found for "{emailQuery}"
                            </p>
                        )}
                    </div>

                    {/* Selected Users */}
                    {selectedUsers.length > 0 && (
                        <div className="space-y-2">
                            <label className="text-sm font-medium">
                                Selected Participants ({selectedUsers.length})
                            </label>
                            <div className="flex flex-wrap gap-2">
                                {selectedUsers.map((user) => (
                                    <Badge
                                        key={user.id}
                                        variant="secondary"
                                        className="flex items-center gap-1 cursor-pointer hover:bg-destructive hover:text-destructive-foreground"
                                        onClick={() => removeUser(user.id)}
                                    >
                                        {user.email}
                                        <X className="w-3 h-3" />
                                    </Badge>
                                ))}
                            </div>
                        </div>
                    )}

                    {/* Actions */}
                    <div className="flex gap-2 pt-4">
                        <Button
                            type="button"
                            variant="outline"
                            onClick={() => onOpenChange(false)}
                            className="flex-1"
                            disabled={isCreating}
                        >
                            Cancel
                        </Button>
                        <Button
                            onClick={handleSubmit}
                            className="flex-1"
                            disabled={!isFormValid || isCreating}
                        >
                            {isCreating && <Loader2 className="w-4 h-4 mr-2 animate-spin" />}
                            Create Room
                        </Button>
                    </div>
                </div>
            </DialogContent>
        </Dialog>
    );
}