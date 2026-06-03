<template>
    <div>
        <RouterView />
        <ToastNotification />
    </div>
</template>

<script setup>
import { RouterView } from "vue-router";
import ToastNotification from "@/components/ToastNotification.vue";
</script>
