import { createApp } from "vue";
import { createRouter, createWebHistory } from "vue-router";
import App from "./App.vue";
import routes from "./routes";
import api from "./axios";

// Import CSS
import "./style.css";

// Create Router
const router = createRouter({
    history: createWebHistory(),
    routes,
});

const app = createApp(App);
app.config.globalProperties.$api = api;
app.use(router);
app.mount("#app");
