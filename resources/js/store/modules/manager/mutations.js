import * as types from './mutation-types'

export default {
    [types.SET_MANAGERS](state, managers) {
        state.managers = managers
    },
    [types.SET_LOADING](state, value) {
        state.isLoaded = value
    },
}