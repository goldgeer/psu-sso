// stores/user.js
import { reactive, watch } from "vue";

const savedUser = JSON.parse(localStorage.getItem("slipx_user")) || null;

export const state = reactive({
    profile: savedUser, // structure: { id, email, title, first_name, ... }

    login(userData) {
        this.profile = userData;
        localStorage.setItem("slipx_user", JSON.stringify(userData));
    },

    logout() {
        this.profile = null;
        localStorage.removeItem("slipx_user");
    },
});

// Optional: keep `localStorage` in sync with updates to profile
watch(
    () => state.profile,
    (newProfile) => {
        localStorage.setItem("slipx_user", JSON.stringify(newProfile));
    }
);
