<template>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-4">
        <!-- Search -->
        <input
            type="text"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Search by Name"
            :value="filters.search"
            @input="onFilter('search', $event.target.value)"
        />

        <!-- Department Filter -->
        <select
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
            :value="filters.department_id"
            @change="onDepartmentChange($event.target.value)"
        >
            <option value="">All Departments</option>
            <option v-for="dept in departments" :key="dept.id" :value="dept.id">
                {{ dept.name }}
            </option>
        </select>

        <!-- Manager Filter -->
        <select
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
            :value="filters.manager_id"
            @change="onFilter('manager_id', $event.target.value)"
        >
            <option value="">All Managers</option>
            <option
                v-for="manager in managers"
                :key="manager.id"
                :value="manager.id"
            >
                {{ manager.full_name }}
            </option>
        </select>

        <!-- Date Range -->
        <div class="flex items-center gap-2">
            <input
                type="date"
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-full focus:outline-none focus:ring-2 focus:ring-blue-500"
                :value="filters.joining_from"
                @change="onFilter('joining_from', $event.target.value)"
            />
            <span class="text-gray-400">—</span>
            <input
                type="date"
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-full focus:outline-none focus:ring-2 focus:ring-blue-500"
                :value="filters.joining_to"
                @change="onFilter('joining_to', $event.target.value)"
            />
        </div>
    </div>
</template>

<script setup>
import { computed, onMounted } from "vue";
import { useStore } from "vuex";

const store = useStore();

const filters = computed(() => store.getters["employee/filters"]);
const departments = computed(() => store.getters["department/allDepartments"]);
const managers = computed(() => store.getters["manager/allManagers"]);

onMounted(() => {
    store.dispatch("department/fetchDepartments");
    store.dispatch("manager/fetchManagers");
});

const onFilter = (key, value) => {
    store.dispatch("employee/setFilter", { key, value });
};

const onDepartmentChange = (value) => {
    store.dispatch("employee/setFilter", { key: "department_id", value });
    store.dispatch("employee/setFilter", { key: "manager_id", value: "" });
    store.dispatch("manager/fetchManagers", value || null);
};
</script>
