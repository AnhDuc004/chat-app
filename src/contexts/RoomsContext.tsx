// contexts/RoomsContext.tsx
import { createContext, useContext, useEffect, useState, ReactNode, useCallback } from "react";
import api from "@/lib/axios";

export interface Room {
    id: string;
    name: string;
    type: "group" | "direct";
}

interface RoomsContextProps {
    rooms: Room[];
    fetchRooms: () => Promise<void>;
}

const RoomsContext = createContext<RoomsContextProps | undefined>(undefined);

export const RoomsProvider = ({ children }: { children: ReactNode }) => {
    const [rooms, setRooms] = useState<Room[]>([]);

    const fetchRooms = useCallback(async () => {
        try {
            const res = await api.get("/user/rooms");
            setRooms(res.data.data);
        } catch (err: any) {
            if (err.response?.status === 401) {
                console.warn("Token expired, skip fetching rooms.");
                return;
            }
            console.error("Error fetching rooms:", err);
        }
    }, []);


    useEffect(() => {
        fetchRooms();
    }, [fetchRooms]);

    return (
        <RoomsContext.Provider value={{ rooms, fetchRooms }}>
            {children}
        </RoomsContext.Provider>
    );
};

export const useRooms = () => {
    const context = useContext(RoomsContext);
    if (!context) {
        throw new Error("useRooms must be used within a RoomsProvider");
    }
    return context;
};
