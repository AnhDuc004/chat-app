// components/CreateRoomModal.tsx
import { useEffect, useState } from "react";
import axios from "axios";
import { Dialog, DialogContent, DialogHeader, DialogTitle } from "@/components/ui/dialog";
import { Input } from "@/components/ui/input";
import { Button } from "@/components/ui/button";
import { Textarea } from "@/components/ui/textarea";
import { Badge } from "@/components/ui/badge";
import { useToast } from "@/components/ui/use-toast";

export function CreateRoomModal({ open, onOpenChange }: { open: boolean; onOpenChange: (open: boolean) => void }) {
    const { toast } = useToast();
    const [name, setName] = useState("");
    const [description, setDescription] = useState("");
    const [type, setType] = useState<"group" | "direct">("group");
    const [emailQuery, setEmailQuery] = useState("");
    const [searchResults, setSearchResults] = useState<any[]>([]);
    const [selectedUsers, setSelectedUsers] = useState<any[]>([]);

    // Tìm user theo email
    useEffect(() => {
        if (emailQuery.trim() === "") return;

        const fetchUsers = async () => {
            try {
                const token = localStorage.getItem("access_token");
                const res = await axios.get(`http://localhost:8000/api/user/search?query=${emailQuery}`, {
                    headers: {
                        Authorization: `Bearer ${token}`,
                    },
                });
                setSearchResults(res.data.data);
            } catch (err) {
                console.error("Search error:", err);
            }
        };

        const timeout = setTimeout(fetchUsers, 500); // debounce
        return () => clearTimeout(timeout);
    }, [emailQuery]);

    // Tạo phòng
    const handleSubmit = async () => {
        try {
            const token = localStorage.getItem("access_token");
            const user_ids = selectedUsers.map((u) => u.id);
            const res = await axios.post(
                "http://localhost:8000/api/user/rooms",
                { name, description, type, user_ids },
                { headers: { Authorization: `Bearer ${token}` } }
            );

            toast({
                title: "Room created!",
                description: `${res.data.data.name} has been created.`,
            });

            // Reset
            setName("");
            setDescription("");
            setSelectedUsers([]);
            setEmailQuery("");
            onOpenChange(false);
        } catch (err) {
            toast({ title: "Error", description: "Could not create room", variant: "destructive" });
        }
    };

    const addUser = (user: any) => {
        if (!selectedUsers.find((u) => u.id === user.id)) {
            setSelectedUsers([...selectedUsers, user]);
        }
        setEmailQuery("");
        setSearchResults([]);
    };

    const removeUser = (id: number) => {
        setSelectedUsers(selectedUsers.filter((u) => u.id !== id));
    };

    return (
        <Dialog open={open} onOpenChange={onOpenChange}>
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Create New Conversation</DialogTitle>
                </DialogHeader>
                <div className="space-y-3">
                    <Input placeholder="Room Name" value={name} onChange={(e) => setName(e.target.value)} />
                    <Textarea placeholder="Description" value={description} onChange={(e) => setDescription(e.target.value)} />
                    <div className="flex gap-2">
                        <Button variant={type === "group" ? "default" : "outline"} onClick={() => setType("group")}>
                            Group
                        </Button>
                        <Button variant={type === "direct" ? "default" : "outline"} onClick={() => setType("direct")}>
                            Direct
                        </Button>
                    </div>

                    {/* Search user by email */}
                    <Input
                        placeholder="Search user by email"
                        value={emailQuery}
                        onChange={(e) => setEmailQuery(e.target.value)}
                    />
                    {searchResults.length > 0 && (
                        <div className="space-y-1 border rounded p-2 max-h-32 overflow-auto">
                            {searchResults.map((user) => (
                                <div
                                    key={user.id}
                                    className="text-sm cursor-pointer hover:bg-muted px-2 py-1 rounded"
                                    onClick={() => addUser(user)}
                                >
                                    {user.email}
                                </div>
                            ))}
                        </div>
                    )}

                    {/* Selected users */}
                    {selectedUsers.length > 0 && (
                        <div className="flex flex-wrap gap-2">
                            {selectedUsers.map((u) => (
                                <Badge key={u.id} className="cursor-pointer" onClick={() => removeUser(u.id)}>
                                    {u.email} ✕
                                </Badge>
                            ))}
                        </div>
                    )}

                    <Button onClick={handleSubmit} className="w-full">
                        Create Room
                    </Button>
                </div>
            </DialogContent>
        </Dialog>
    );
}
