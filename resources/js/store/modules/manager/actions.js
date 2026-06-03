import * as types from "./mutation-types";
import api from "../../api";

export const fetchManagers = ({ commit }, departmentId = null) => {
    return new Promise((resolve, reject) => {
        commit(types.SET_LOADING, false);
        const params = departmentId ? { department_id: departmentId } : {};
        api.get("/managers", { params })
            .then((response) => {
                commit(types.SET_MANAGERS, response.data.managers);
                commit(types.SET_LOADING, true);
                resolve(response);
            })
            .catch((err) => {
                commit(types.SET_LOADING, true);
                reject(err);
            });
    });
};
