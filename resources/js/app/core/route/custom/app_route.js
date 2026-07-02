import Index from "@/app/v5/screen/shared/Index.vue";
import Login from "@/app/v5/screen/shared/Login.vue";
import WebSocketTest from "@/app/v5/screen/shared/WebSocketTest.vue";

export default  [
    {
        path: "/",
        name: "Index",
        component: Index,
        meta:{
            title :'หน้าหลัก'
        }
    },
    {
        path: "/shared/login",
        name: "Login",
        component: Login,
        meta:{
            title :'เข้าสู่ระบบ'
        }
    },
    {
        path: "/shared/tesst",
        name: "WebSocketTest",
        component: WebSocketTest,
        meta:{
            title :'หน้าหลัก'
        }
    },
];
