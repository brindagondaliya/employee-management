<template>
    <div class="flex items-center justify-center gap-3 mt-4">
        <button
            class="px-4 py-2 text-sm border border-gray-300 rounded-lg hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed"
            :disabled="pagination.current_page === 1"
            @click="changePage(pagination.current_page - 1)"
        >
            Previous
        </button>

        <span class="text-sm text-gray-600">
            <strong class="text-blue-600">{{ pagination.current_page }}</strong>
            of
            {{ pagination.last_page }}
        </span>

        <button
            class="px-4 py-2 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed"
            :disabled="pagination.current_page === pagination.last_page"
            @click="changePage(pagination.current_page + 1)"
        >
            Next
        </button>
    </div>
</template>

<script setup>
import { computed } from 'vue'
import { useStore } from 'vuex'

const store      = useStore()
const pagination = computed(() => store.getters['employee/pagination'])

const changePage = (page) => {
    store.dispatch('employee/setPage', page)
}
</script>