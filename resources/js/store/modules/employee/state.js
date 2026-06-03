export default {
    employees: [],
    pagination: {
        current_page: 1,
        last_page: 1,
        total: 0,
        per_page: 10,
    },
    filters: {
        search: "",
        department_id: "",
        manager_id: "",
        joining_from: "",
        joining_to: "",
        page: 1,
        per_page: 10,
    },
    loading: false,
    formLoading: false,
    errors: {},
};
