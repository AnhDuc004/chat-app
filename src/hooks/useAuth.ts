import { useEffect, useState } from "react";

export function useAuth() {
    const [token, setToken] = useState<string | null>(
        localStorage.getItem("access_token")
    );

    useEffect(() => {
        const storedToken = localStorage.getItem("access_token");
        setToken(storedToken);
    }, []);

    const login = (token: string, refresh_token: string) => {
        setToken(token);
        localStorage.setItem("access_token", token);
        localStorage.setItem("refresh_token", refresh_token);
    };

    const logout = () => {
        setToken(null);
        localStorage.removeItem("access_token");
        localStorage.removeItem("refresh_token");
    };

    return { token, login, logout };
}
