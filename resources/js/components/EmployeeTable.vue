<template>
    <div
        class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden"
    >
        <!-- Loading State -->
        <div v-if="isLoading" class="flex items-center justify-center py-20">
            <div
                class="animate-spin rounded-full h-10 w-10 border-b-2 border-blue-600"
            ></div>
        </div>

        <!-- Table -->
        <table v-else class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-6 py-3 text-gray-500 font-medium">
                        Employee Name
                    </th>
                    <th class="text-left px-6 py-3 text-gray-500 font-medium">
                        Employee Code
                    </th>
                    <th class="text-left px-6 py-3 text-gray-500 font-medium">
                        Department
                    </th>
                    <th class="text-left px-6 py-3 text-gray-500 font-medium">
                        Manager
                    </th>
                    <th class="text-left px-6 py-3 text-gray-500 font-medium">
                        Joined Date
                    </th>
                    <th class="text-left px-6 py-3 text-gray-500 font-medium">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <tr v-if="!hasEmployees">
                    <td colspan="6" class="text-center py-10 text-gray-400">
                        No employees found.
                    </td>
                </tr>
                <tr
                    v-for="employee in employees"
                    :key="employee.id"
                    class="hover:bg-gray-50 transition-colors"
                >
                    <td class="px-6 py-4">
                        <span
                            class="text-blue-600 font-medium cursor-pointer hover:underline"
                        >
                            {{ employee.full_name }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-600">
                        {{ employee.employee_code }}
                    </td>
                    <td class="px-6 py-4 text-gray-600">
                        {{ employee.department?.name ?? "—" }}
                    </td>
                    <td class="px-6 py-4 text-gray-600">
                        {{ employee.manager?.name ?? "—" }}
                    </td>
                    <td class="px-6 py-4 text-gray-600">
                        {{ employee.joining_date }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <!-- Edit -->
                            <button
                                class="flex items-center gap-1 text-blue-600 hover:text-blue-800 text-sm font-medium"
                                @click="$emit('edit', employee)"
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
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                                    />
                                </svg>
                                Edit
                            </button>

                            <!-- Delete -->
                            <button
                                class="flex items-center gap-1 text-red-500 hover:text-red-700 text-sm font-medium"
                                @click="confirmDelete(employee)"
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
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                                    />
                                </svg>
                                Delete
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Delete Confirm Modal -->
        <div
            v-if="deleteModal.show"
            class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50"
        >
            <div class="bg-white rounded-xl shadow-xl p-6 w-full max-w-sm">
                <h3 class="text-lg font-semibold text-gray-800 mb-2">
                    Delete Employee
                </h3>
                <p class="text-gray-600 text-sm mb-6">
                    Are you sure you want to delete
                    <strong>{{ deleteModal.employee?.full_name }}</strong
                    >? This action cannot be undone.
                </p>
                <div class="flex justify-end gap-3">
                    <button
                        class="px-4 py-2 text-sm border border-gray-300 rounded-lg hover:bg-gray-100"
                        @click="deleteModal.show = false"
                    >
                        Cancel
                    </button>
                    <button
                        class="px-4 py-2 text-sm bg-red-600 text-white rounded-lg hover:bg-red-700"
                        :disabled="deleting"
                        @click="handleDelete"
                    >
                        <span v-if="deleting">Deleting...</span>
                        <span v-else>Yes, Delete</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, reactive, ref } from "vue";
import { useStore } from "vuex";

const emit = defineEmits(["edit", "deleted"]);
const store = useStore();

const employees = computed(() => store.getters["employee/allEmployees"]);
const isLoading = computed(() => store.getters["employee/isLoading"]);
const hasEmployees = computed(() => store.getters["employee/hasEmployees"]);

const deleting = ref(false);

const deleteModal = reactive({
    show: false,
    employee: null,
});

const confirmDelete = (employee) => {
    deleteModal.employee = employee;
    deleteModal.show = true;
};

const handleDelete = async () => {
    deleting.value = true;
    try {
        const result = await store.dispatch(
            "employee/deleteEmployee",
            deleteModal.employee.id,
        );
        deleteModal.show = false;
        emit("deleted", result.message);
    } catch (err) {
        emit("deleted", err.message, "error");
    } finally {
        deleting.value = false;
    }
};
</script>
