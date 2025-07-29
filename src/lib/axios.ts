import axios from "axios";

const instance = axios.create({
    baseURL: "http://localhost:8000/api",
    headers: {
        "Content-Type": "application/json",
    },
});

// Gắn access token vào mỗi request nếu có
instance.interceptors.request.use((config) => {
    const token = localStorage.getItem("access_token");
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
});

// Tránh lặp refresh nếu nhiều request cùng 401
let isRefreshing = false;
let refreshSubscribers: ((token: string) => void)[] = [];

function subscribeTokenRefresh(cb: (token: string) => void) {
    refreshSubscribers.push(cb);
}

function onRefreshed(newToken: string) {
    refreshSubscribers.forEach((cb) => cb(newToken));
    refreshSubscribers = [];
}

// Interceptor xử lý lỗi
instance.interceptors.response.use(
    (response) => response,
    async (error) => {
        const originalRequest = error.config;

        // Nếu lỗi 401 và chưa thử refresh token
        if (error.response?.status === 401 && !originalRequest._retry) {
            originalRequest._retry = true;

            if (!isRefreshing) {
                isRefreshing = true;
                const refreshToken = localStorage.getItem("refresh_token");

                if (!refreshToken) {
                    // Không có refresh_token -> logout
                    localStorage.removeItem("access_token");
                    localStorage.removeItem("refresh_token");
                    window.location.href = "/login";
                    return Promise.reject(error);
                }

                try {
                    const res = await axios.post("http://localhost:8000/api/auth/refresh", {
                        refresh_token: refreshToken,
                    });

                    const { access_token } = res.data.data;
                    localStorage.setItem("access_token", access_token);
                    isRefreshing = false;
                    onRefreshed(access_token);

                    // Retry lại các request đang chờ
                    return instance(originalRequest);
                } catch (refreshError) {
                    isRefreshing = false;
                    localStorage.removeItem("access_token");
                    localStorage.removeItem("refresh_token");
                    window.location.href = "/login";
                    return Promise.reject(refreshError);
                }
            }

            // Nếu đang trong quá trình refresh token -> chờ
            return new Promise((resolve) => {
                subscribeTokenRefresh((newToken: string) => {
                    originalRequest.headers.Authorization = `Bearer ${newToken}`;
                    resolve(instance(originalRequest));
                });
            });
        }

        return Promise.reject(error);
    }
);

export default instance;
