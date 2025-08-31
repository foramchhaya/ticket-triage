import axios from "axios";

const api = axios.create({
    baseURL: "http://127.0.0.1:8000/api", // ⚠️ full URL to Laravel API
    headers: {
        "X-Requested-With": "XMLHttpRequest",
        "Content-Type": "application/json",
    },
    withCredentials: true,
});

export default api;
