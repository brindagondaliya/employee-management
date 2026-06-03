import { createStore } from "vuex";
import employee from "./modules/employee/index.js";
import department from "./modules/department/index.js";
import manager from "./modules/manager/index.js";

export default createStore({
    strict: true,
    modules: {
        employee,
        department,
        manager,
    },
});
