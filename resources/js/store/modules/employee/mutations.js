import * as types from './mutation-types'

export default {
    [types.SET_EMPLOYEES](state, employees) {
        state.employees = employees ?? []
    },

    [types.SET_PAGINATION](state, meta) {
        state.pagination = meta ?? {
            current_page: 1,
            last_page:    1,
            total:        0,
            per_page:     8,
        }
    },

    [types.SET_LOADING](state, value) {
        state.loading = value
    },

    [types.SET_FORM_LOADING](state, value) {
        state.formLoading = value
    },

    [types.SET_ERRORS](state, errors) {
        state.errors = errors
    },

    [types.CLEAR_ERRORS](state) {
        state.errors = {}
    },

    [types.SET_FILTER](state, { key, value }) {
        state.filters[key] = value
        state.filters.page = 1
    },

    [types.SET_PAGE](state, page) {
        state.filters.page = page
    },
}