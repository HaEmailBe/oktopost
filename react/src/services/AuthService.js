import { connectEcho } from "../components/echo";

const CREDENTIALS = {
    test: "test",
    test1: "test1",
    test2: "test2",
};

const STORAGE_KEY = "parking_auth_token";
const TOKEN_KEY = "auth_token";

export default {
    login(username, password) {
        return new Promise((resolve, reject) => {
            const BASE_URL =
                import.meta.env.VITE_API_BASE_URL || "http://localhost:80";

            setTimeout(() => {
                if (
                    CREDENTIALS[username] &&
                    CREDENTIALS[username] === password
                ) {
                    sessionStorage.setItem(STORAGE_KEY, username);
                    connectEcho();
                    resolve({ success: true, username });
                } else {
                    fetch(`${BASE_URL}/api/login`, {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            Accept: "application/json",
                        },
                        body: JSON.stringify({ email: username, password }),
                    })
                        .then((response) => {
                            if (!response.ok) {
                                throw new Error("Invalid credentials");
                            }
                            return response.json();
                        })
                        .then((data) => {
                            sessionStorage.setItem(
                                STORAGE_KEY,
                                data?.user?.attributes?.name || username,
                            );

                            sessionStorage.setItem(
                                TOKEN_KEY,
                                data?.access_token,
                            );

                            connectEcho();
                            resolve({
                                success: true,
                                username:
                                    data?.user?.attributes?.name || username,
                            });
                        })
                        .catch((error) => {
                            console.error("Login error:", error);
                            reject({
                                success: false,
                                message: "Invalid credentials",
                            });
                        });
                }
            }, 300);
        });
    },

    logout() {
        sessionStorage.removeItem(STORAGE_KEY);
        sessionStorage.removeItem(TOKEN_KEY);
    },

    isLoggedIn() {
        return !!sessionStorage.getItem(STORAGE_KEY);
    },

    getCurrentUser() {
        return sessionStorage.getItem(STORAGE_KEY);
    },

    getAuthToken() {
        return sessionStorage.getItem(TOKEN_KEY);
    },
};
