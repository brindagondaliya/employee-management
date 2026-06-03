<template>
    <div class="min-h-screen bg-gray-50 p-6">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Employees List</h1>
            <button
                class="flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors"
                @click="openAddForm"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-4 w-4"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 4v16m8-8H4"
                    />
                </svg>
                Add Employee
            </button>
        </div>

        <!-- Filter Bar -->
        <FilterBar />

        <!-- Employee Table -->
        <EmployeeTable @edit="openEditForm" @deleted="onDeleted" />

        <!-- Pagination -->
        <Pagination />

        <!-- Add / Edit Form -->
        <EmployeeForm
            :show="formPanel.show"
            :employee="formPanel.employee"
            @close="closeForm"
            @saved="onSaved"
        />

        <!-- Toast -->
        <ToastNotification ref="toastRef" />
    </div>
</template>

<script setup>
import { reactive, ref, onMounted } from "vue";
import { useStore } from "vuex";

import FilterBar from "@/components/FilterBar.vue";
import EmployeeTable from "@/components/EmployeeTable.vue";
import Pagination from "@/components/Pagination.vue";
import EmployeeForm from "@/components/EmployeeForm.vue";
import ToastNotification from "@/components/ToastNotification.vue";

const store = useStore();
const toastRef = ref(null);

const formPanel = reactive({
    show: false,
    employee: null,
});

onMounted(() => {
    store.dispatch("employee/fetchEmployees");
    store.dispatch("department/fetchDepartments");
});

const openAddForm = () => {
    formPanel.employee = null;
    formPanel.show = true;
};

const openEditForm = (employee) => {
    formPanel.employee = employee;
    formPanel.show = true;
};

const closeForm = () => {
    formPanel.show = false;
    formPanel.employee = null;
};

const onSaved = (message) => {
    toastRef.value?.showToast(message, "success");
};

const onDeleted = (message, type = "success") => {
    toastRef.value?.showToast(message, type);
};
</script>
