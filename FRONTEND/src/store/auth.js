import { ref, computed } from "vue";
import api from "../services/api";
import router from "../router";

const savedUser = localStorage.getItem("user");
const user = ref(
  savedUser && savedUser !== "undefined" ? JSON.parse(savedUser) : null,
);
const token = ref(localStorage.getItem("token") || null);
const isLoggedIn = computed(() => !!token.value);

async function register(name, email, password) {
  try {
    const response = await api.post("/auth/register", {
      name,
      email,
      password,
    });
    const data = response.data.data;
    user.value = data.user;
    token.value = data.token;
    localStorage.setItem("user", JSON.stringify(user.value));
    localStorage.setItem("token", data.token);
    router.push("/dashboard");
  } catch (error) {
    console.error("Register failed", error);
    throw error;
  }
}

async function login(email, password) {
  try {
    const response = await api.post("/auth/login", {
      email,
      password,
    });
    const data = response.data.data;
    user.value = data.user;
    token.value = data.token;
    localStorage.setItem("user", JSON.stringify(user.value));
    localStorage.setItem("token", data.token);
    router.push("/dashboard");
  } catch (error) {
    console.error("Login failed", error);
    throw error;
  }
}

async function logout() {
  try {
    await api.post("/auth/logout");
  } finally {
    ((token.value = null),
      (user.value = null),
      localStorage.removeItem("token"));
    localStorage.removeItem("user");
    router.push("/login");
  }
}

export function useAuthStore() {
  return { user, token, isLoggedIn, login, logout };
}
