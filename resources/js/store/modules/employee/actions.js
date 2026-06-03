import * as types from "./mutation-types";
import api from "../../api";

export const fetchEmployees = ({ commit, state }) => {
    return new Promise((resolve, reject) => {
        commit(types.SET_LOADING, true);

        // Remove empty params — empty string filter out karo
        const params = Object.fromEntries(
            Object.entries(state.filters).filter(
                ([_, v]) => v !== "" && v !== null,
            ),
        );

        api.get("/employees", { params })
            .then((response) => {
                console.log(response, "response");
                commit(types.SET_EMPLOYEES, response.data.data);
                commit(types.SET_PAGINATION, response.data.meta);
                resolve(response);
            })
            .catch((err) => {
                reject(err);
            })
            .finally(() => {
                commit(types.SET_LOADING, false);
            });
    });
};

export const createEmployee = ({ commit, dispatch }, payload) => {
    return new Promise((resolve, reject) => {
        commit(types.SET_FORM_LOADING, true);
        commit(types.CLEAR_ERRORS);
        api.post("/employees", payload)
            .then((response) => {
                dispatch("fetchEmployees");
                resolve({ success: true, message: response.data.message });
            })
            .catch((err) => {
                commit(types.SET_ERRORS, err.errors || {});
                reject({ success: false, message: err.message });
            })
            .finally(() => {
                commit(types.SET_FORM_LOADING, false);
            });
    });
};

export const updateEmployee = ({ commit, dispatch }, { id, payload }) => {
    return new Promise((resolve, reject) => {
        commit(types.SET_FORM_LOADING, true);
        commit(types.CLEAR_ERRORS);
        api.put(`/employees/${id}`, payload)
            .then((response) => {
                dispatch("fetchEmployees");
                resolve({ success: true, message: response.data.message });
            })
            .catch((err) => {
                commit(types.SET_ERRORS, err.errors || {});
                reject({ success: false, message: err.message });
            })
            .finally(() => {
                commit(types.SET_FORM_LOADING, false);
            });
    });
};

export const deleteEmployee = ({ commit, dispatch }, id) => {
    return new Promise((resolve, reject) => {
        api.delete(`/employees/${id}`)
            .then((response) => {
                dispatch("fetchEmployees");
                resolve({ success: true, message: response.data.message });
            })
            .catch((err) => {
                reject({ success: false, message: err.message });
            })
            .finally(() => {
                commit(types.SET_LOADING, false); // ← loading stop
            });
    });
};

export const fetchNextCode = () => {
    return new Promise((resolve, reject) => {
        api.get("/employees/next-code")
            .then((response) => resolve(response.data.code))
            .catch((err) => reject(err));
    });
};

export const setFilter = ({ commit, dispatch }, { key, value }) => {
    commit(types.SET_FILTER, { key, value });
    dispatch("fetchEmployees");
};

export const setPage = ({ commit, dispatch }, page) => {
    commit(types.SET_PAGE, page);
    dispatch("fetchEmployees");
};

export const clearErrors = ({ commit }) => {
    commit(types.CLEAR_ERRORS);
};
