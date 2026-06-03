<template>
    <!-- Overlay -->
    <div
        v-if="show"
        class="fixed inset-0 bg-black bg-opacity-30 z-40"
        @click="$emit('close')"
    />

    <!-- Sidebar Panel -->
    <div
        class="fixed top-0 right-0 h-full w-full max-w-md bg-white shadow-2xl z-50 transform transition-transform duration-300"
        :class="show ? 'translate-x-0' : 'translate-x-full'"
    >
        <!-- Header -->
        <div
            class="flex items-center justify-between px-6 py-4 border-b border-gray-200"
        >
            <h2 class="text-lg font-semibold text-gray-800">
                {{ isEditing ? "Edit Employee" : "Add Employee" }}
            </h2>
            <button
                class="text-gray-400 hover:text-gray-600 text-2xl leading-none"
                @click="$emit('close')"
            >
                ×
            </button>
        </div>

        <!-- Form -->
        <div class="overflow-y-auto h-full pb-24 px-6 py-4">
            <!-- Full Name -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Full Name <span class="text-red-500">*</span>
                </label>
                <input
                    v-model="form.full_name"
                    type="text"
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    :class="
                        errors.full_name ? 'border-red-500' : 'border-gray-300'
                    "
                    placeholder="Enter full name"
                />
                <p v-if="errors.full_name" class="text-red-500 text-xs mt-1">
                    {{ errors.full_name[0] }}
                </p>
            </div>

            <!-- Employee Code -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Employee Code <span class="text-red-500">*</span>
                </label>
                <input
                    v-model="form.employee_code"
                    type="text"
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    :class="
                        errors.employee_code
                            ? 'border-red-500'
                            : 'border-gray-300'
                    "
                    placeholder="e.g. E013"
                />
                <p
                    v-if="errors.employee_code"
                    class="text-red-500 text-xs mt-1"
                >
                    {{ errors.employee_code[0] }}
                </p>
            </div>

            <!-- Department -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Department <span class="text-red-500">*</span>
                </label>
                <select
                    v-model="form.department_id"
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    :class="
                        errors.department_id
                            ? 'border-red-500'
                            : 'border-gray-300'
                    "
                    @change="onDepartmentChange"
                >
                    <option value="">Select Department</option>
                    <option
                        v-for="dept in departments"
                        :key="dept.id"
                        :value="dept.id"
                    >
                        {{ dept.name }}
                    </option>
                </select>
                <p
                    v-if="errors.department_id"
                    class="text-red-500 text-xs mt-1"
                >
                    {{ errors.department_id[0] }}
                </p>
            </div>

            <!-- Manager -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Manager
                </label>
                <select
                    v-model="form.manager_id"
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    :class="
                        errors.manager_id ? 'border-red-500' : 'border-gray-300'
                    "
                >
                    <option value="">Select Manager</option>
                    <option
                        v-for="manager in managers"
                        :key="manager.id"
                        :value="manager.id"
                    >
                        {{ manager.full_name }}
                    </option>
                </select>
                <p v-if="errors.manager_id" class="text-red-500 text-xs mt-1">
                    {{ errors.manager_id[0] }}
                </p>
            </div>

            <!-- Joining Date -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Joining Date <span class="text-red-500">*</span>
                </label>
                <input
                    v-model="form.joining_date"
                    type="date"
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    :class="
                        errors.joining_date
                            ? 'border-red-500'
                            : 'border-gray-300'
                    "
                />
                <p v-if="errors.joining_date" class="text-red-500 text-xs mt-1">
                    {{ errors.joining_date[0] }}
                </p>
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Email Address
                </label>
                <input
                    v-model="form.email"
                    type="email"
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    :class="errors.email ? 'border-red-500' : 'border-gray-300'"
                    placeholder="Enter email address"
                />
                <p v-if="errors.email" class="text-red-500 text-xs mt-1">
                    {{ errors.email[0] }}
                </p>
            </div>

            <!-- Phone -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Phone Number
                </label>
                <input
                    v-model="form.phone"
                    type="text"
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    :class="errors.phone ? 'border-red-500' : 'border-gray-300'"
                    placeholder="Enter phone number"
                />
                <p v-if="errors.phone" class="text-red-500 text-xs mt-1">
                    {{ errors.phone[0] }}
                </p>
            </div>

            <!-- Address -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Address
                </label>
                <textarea
                    v-model="form.address"
                    rows="3"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Enter address"
                />
            </div>
        </div>

        <!-- Footer Buttons -->
        <div
            class="absolute bottom-0 left-0 right-0 px-6 py-4 bg-white border-t border-gray-200 flex justify-end gap-3"
        >
            <button
                class="px-4 py-2 text-sm border border-gray-300 rounded-lg hover:bg-gray-100"
                @click="$emit('close')"
            >
                Cancel
            </button>
            <button
                class="px-6 py-2 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50"
                :disabled="isFormLoading"
                @click="handleSubmit"
            >
                <span v-if="isFormLoading">Saving...</span>
                <span v-else>{{
                    isEditing ? "Update Employee" : "Save Employee"
                }}</span>
            </button>
        </div>
    </div>
</template>

<script setup>
import { computed, reactive, watch } from "vue";
import { useStore } from "vuex";

const props = defineProps({
    show: { type: Boolean, default: false },
    employee: { type: Object, default: null },
});

const emit = defineEmits(["close", "saved"]);
const store = useStore();

const isEditing = computed(() => !!props.employee);
const isFormLoading = computed(() => store.getters["employee/isFormLoading"]);
const errors = computed(() => store.getters["employee/errors"]);
const departments = computed(() => store.getters["department/allDepartments"]);
const managers = computed(() => store.getters["manager/allManagers"]);

const form = reactive({
    full_name: "",
    employee_code: "",
    department_id: "",
    manager_id: "",
    joining_date: "",
    email: "",
    phone: "",
    address: "",
});

// ✅ resetForm PEHLA define karo — watch ni upar
const resetForm = () => {
    form.full_name = "";
    form.employee_code = "";
    form.department_id = "";
    form.manager_id = "";
    form.joining_date = "";
    form.email = "";
    form.phone = "";
    form.address = "";
};

// Watch — Fill form in edit mode
watch(
    () => props.employee,
    (employee) => {
        if (employee) {
            form.full_name = employee.full_name ?? "";
            form.employee_code = employee.employee_code ?? "";
            form.department_id = employee.department?.id ?? "";
            form.manager_id = employee.manager?.id ?? "";
            form.joining_date = employee.joining_date ?? "";
            form.email = employee.email ?? "";
            form.phone = employee.phone ?? "";
            form.address = employee.address ?? "";

            if (employee.department?.id) {
                store.dispatch("manager/fetchManagers", employee.department.id);
            }
        } else {
            resetForm();
        }
    },
    { immediate: true },
);

// Watch — Clear error on open the form
watch(
    () => props.show,
    (val) => {
        if (val) store.dispatch("employee/clearErrors");
    },
);

const onDepartmentChange = () => {
    form.manager_id = "";
    store.dispatch("manager/fetchManagers", form.department_id || null);
};

const handleSubmit = async () => {
    try {
        let result;

        if (isEditing.value) {
            result = await store.dispatch("employee/updateEmployee", {
                id: props.employee.id,
                payload: { ...form },
            });
        } else {
            result = await store.dispatch("employee/createEmployee", {
                ...form,
            });
        }

        emit("saved", result.message);
        emit("close");
    } catch (err) {
        // Errors handled in Vuex store
    }
};
</script>
