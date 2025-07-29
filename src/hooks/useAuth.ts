import { useState } from "react";

export function useAuth() {
    const [token, setToken] = useState<string | null>(localStorage.getItem("access_token"));

    const login = (token: string) => {
        setToken(token);
        localStorage.setItem("access_token", token);
    };

    const logout = () => {
        setToken(null);
        localStorage.removeItem("access_token");
    };

    return { token, login, logout };
}
