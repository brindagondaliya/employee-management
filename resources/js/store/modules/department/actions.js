import * as types from './mutation-types'
import api from '../../api'

export const fetchDepartments = ({ commit }) => {
    return new Promise((resolve, reject) => {
        commit(types.SET_LOADING, false)
        api.get('/departments')
            .then((response) => {
                commit(types.SET_DEPARTMENTS, response.data.departments)
                commit(types.SET_LOADING, true)
                resolve(response)
            })
            .catch((err) => {
                commit(types.SET_LOADING, true)
                reject(err)
            })
    })
}