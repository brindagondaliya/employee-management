import { createRouter, createWebHistory } from "vue-router";
import EmployeesView from "@/views/EmployeesView.vue";

const routes = [
    {
        path: "/",
        name: "employees",
        component: EmployeesView,
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

export default router;
