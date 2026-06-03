export const allEmployees = (state) => state.employees ?? [];
export const pagination = (state) =>
    state.pagination ?? {
        current_page: 1,
        last_page: 1,
        total: 0,
        per_page: 8,
    };
export const filters = (state) => state.filters;
export const isLoading = (state) => state.loading;
export const isFormLoading = (state) => state.formLoading;
export const errors = (state) => state.errors;
export const hasEmployees = (state) => (state.employees ?? []).length > 0;
