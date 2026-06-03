import { createApp } from "vue";
import { createRouter, createWebHistory } from "vue-router";
import store from "./store/index";

import "bootstrap/dist/css/bootstrap.min.css";
import "bootstrap";

import App from "./App.vue";
import EmployeesView from "./views/EmployeesView.vue";

const router = createRouter({
    history: createWebHistory(),
    routes: [
        {
            path: "/",
            name: "employees",
            component: EmployeesView,
        },
    ],
});

const app = createApp(App);
app.use(store);
app.use(router);
app.mount("#app");
