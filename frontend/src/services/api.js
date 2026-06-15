import axios from "axios";

const api = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || "http://127.0.0.1:8000/api",
  headers: {
    Accept: "application/json",
  },
});

// Normalize error responses so components can show a friendly message.
api.interceptors.response.use(
  (response) => response,
  (error) => {
    const status = error.response?.status;
    const data = error.response?.data;

    let message = "Something went wrong. Please try again.";

    if (data?.errors) {
      message = Object.values(data.errors).flat().join(" ");
    } else if (data?.message) {
      message = data.message;
    } else if (error.code === "ERR_NETWORK") {
      message = "Unable to reach the server. Please check your connection.";
    }

    return Promise.reject({
      status,
      message,
      errors: data?.errors || null,
      original: error,
    });
  }
);

export default api;
