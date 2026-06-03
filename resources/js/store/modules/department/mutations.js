import * as types from './mutation-types'

export default {
    [types.SET_DEPARTMENTS](state, departments) {
        state.departments = departments
    },
    [types.SET_LOADING](state, value) {
        state.isLoaded = value
    },
}