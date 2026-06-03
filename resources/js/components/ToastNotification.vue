<template>
    <div class="fixed bottom-5 right-5 z-50">
        <div
            v-if="toast.show"
            class="flex items-center justify-between px-4 py-3 rounded-lg shadow-lg text-white min-w-64"
            :class="toast.type === 'success' ? 'bg-green-500' : 'bg-red-500'"
        >
            <span class="text-sm font-medium">{{ toast.message }}</span>
            <button
                class="ml-4 text-white hover:text-gray-200 font-bold text-lg leading-none"
                @click="hideToast"
            >
                ×
            </button>
        </div>
    </div>
</template>

<script setup>
import { reactive } from "vue";

const toast = reactive({
    show: false,
    message: "",
    type: "success",
});

const showToast = (message, type = "success") => {
    toast.message = message;
    toast.type = type;
    toast.show = true;

    setTimeout(() => {
        toast.show = false;
    }, 3000);
};

const hideToast = () => {
    toast.show = false;
};

defineExpose({ showToast });
</script>
