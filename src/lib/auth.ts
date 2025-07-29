import axios from "./axios";

export const login = (email: string, password: string) =>
    axios.post("/auth/login", { email, password });

export const register = (name: string, email: string, password: string, password_confirmation: string) =>
    axios.post("/auth/register", {
        name,
        email,
        password,
        password_confirmation,
    });

export const refreshToken = () =>
    axios.post("/auth/refresh");

export const logout = () =>
    axios.post("/auth/logout");
