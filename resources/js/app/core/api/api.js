import axios from "axios";
import router from "@/app/core/route/route.js";

import { tokenStorage } from "@/config.js";

axios.interceptors.response.use(
    (response) => {
        return response;
    },
    (errors) => {
        if (errors.response.status == 401) {
            clearToken();
            router.push({
                name: "Login",
            });
        }
        return Promise.reject(errors);
    }
);
axios.interceptors.request.use(
    (request) => {
        request.headers["Authorization"] = "Bearer " + getToken();
        return request;
    },
    (errors) => {
        return Promise.reject(errors);
    }
);

// const serializer = (formObj = {}) => {
//     let frmdata = new FormData();
//     Object.keys(formObj).forEach((key) => {
//         if (Array.isArray(formObj[key])) {
//             formObj[key].forEach((v) => {
//                 frmdata.append(key + "[]", v);
//             });
//         } else {
//             if (formObj[key]) {
//                 frmdata.append(key, formObj[key]);
//             }
//         }
//     });

//     return frmdata;
// };

const serializer = (obj = {}, form = new FormData(), namespace = "") => {
    for (let key in obj) {
        if (!obj.hasOwnProperty(key)) continue;

        let value = obj[key];
        let formKey = namespace ? `${namespace}[${key}]` : key;

        if (value instanceof Date) {
            form.append(formKey, value.toISOString());
        } else if (value instanceof File || value instanceof Blob) {
            // Single file
            form.append(formKey, value);
        } else if (Array.isArray(value)) {
            value.forEach((v) => {
                let arrayKey = formKey + "[]"; // keep [] style
                if (v instanceof File || v instanceof Blob) {
                    // Multiple files
                    form.append(arrayKey, v);
                } else if (typeof v === "object" && v !== null) {
                    serializer(v, form, arrayKey.replace(/\[\]$/, ""));
                    // remove [] for nested object keys
                } else {
                    form.append(arrayKey, v);
                }
            });
        } else if (typeof value === "object" && value !== null) {
            serializer(value, form, formKey);
        } else if (value !== undefined && value !== null) {
            form.append(formKey, value);
        }
    }
    return form;
};

export const get = async (url, params = {}) => {
    let res = await engine(url, { params: cleanParam(params) });
    return res;
};

export const post = async (url, data = {}, params = {}) => {
    let res = await engine(url, {
        params: cleanParam(params),
        method: "post",
        data: data,
    });
    return res;
};

export const form = async (url, data = {}, params = {}) => {
    let res = await engine(url, {
        params: cleanParam(params),
        method: "post",
        data: serializer(data),
    });
    return res;
};

export const cleanParam = (params = {}) => {
    let cleaned = {};
    Object.keys(params)
        .filter((key) => params[key] != null)
        .forEach((key) => {
            cleaned[key] = params[key];
        });
    return cleaned;
};

const getToken = () => {
    return localStorage.getItem(tokenStorage) ?? "";
};

const clearToken = () => {
    return localStorage.removeItem(tokenStorage);
};

const engine = async (url, { data = {}, params = {}, method = "get" } = {}) => {
    try {
        let res = await axios({
            url: url,
            method: method,
            data: data,
            params: params,
        });
        let dialog = res.data.code == 400 ? false : true;
        let errorMessage = [400, 405, 500].includes(parseInt(res.data.code))
            ? res.data.errors
            : {};

        return {
            data: res.data.data,
            code: res.data.code,
            meta: {
                count: res.data.meta?.count,
                current_page: res.data.meta?.current_page,
                last_page: res.data.meta?.last_page,
                next_page_url: res.data.meta?.next_page_url,
                item_per_page: res.data.meta?.item_per_page,
                from: res.data.meta?.from ?? 1,
                to: res.data.meta?.to,
                previous_page_url: res.data.meta?.previous_page_url,
                total: res.data.meta?.total,
            },
            status: res.data.status,
            errors: errorMessage,
            dialog: dialog,
        };
    } catch (e) {
        return {
            data: {},
            code: 500,
            status: false,
            errors: e,
            dialog: true,
        };
    }
};
