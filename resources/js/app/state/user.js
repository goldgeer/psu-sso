import { computed, reactive } from "vue";
import { tokenStorage } from "@/config.js";

export const state = reactive({
    user: {},
});

export const setUser = (user) => {
    const newUser = {
        id: user.id,
        email: user.email,
        title: user.title,
        first_name: user.first_name,
        last_name: user.last_name,
        profile: user.profile,
        phone: user.phone,
    };
    localStorage.setItem("profile", JSON.stringify(newUser));

    state.user = newUser;
};

export const setToken = (token) => {
    localStorage.setItem(tokenStorage, token);
};

export const getUser = () => {
    return state.user;
};

export const logout = () => {
    console.log("Logout");
    localStorage.removeItem(tokenStorage);
    localStorage.removeItem("profile");
    state.user = {};
};

export const getScopes = () => {
    try {
        let scopes = ["user", ...decodeToken()["scopes"]];
        return Array.isArray(scopes) ? scopes : [];
    } catch (e) {
        return [];
    }
};

const JWTDecode = (token) => {
    let base64Url = token.split(".")[1];
    let base64 = base64Url.replace(/-/g, "+").replace(/_/g, "/");
    let jsonPayload = decodeURIComponent(
        window
            .atob(base64)
            .split("")
            .map(function (c) {
                return "%" + ("00" + c.charCodeAt(0).toString(16)).slice(-2);
            })
            .join("")
    );
    return JSON.parse(jsonPayload);
};

const decodeToken = () => {
    let token = localStorage.getItem(tokenStorage);
    return JWTDecode(token);
};

export const verifyScope = (routeScopes) => {
    let userScope = getScopes();
    return userScope.filter((item) => routeScopes.includes(item));
};

if(localStorage.getItem('profile')!= null){
    state.user = JSON.parse(localStorage.getItem('profile'));
}


