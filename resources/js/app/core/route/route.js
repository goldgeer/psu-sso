import { createRouter, createWebHashHistory } from "vue-router";
import { verifyScope } from "@/app/state/user.js";

const router = createRouter({
    history: createWebHashHistory(),
    routes: [
    ],
});

router.beforeEach(async (to, from) => {
    let hasGuard = to.meta?.allow;
    if (hasGuard) {
        let verify = verifyScope(hasGuard);
        if (verify.length < 1) {
            console.log("Access Deny");
            if (to.name != "Login") {
                return {
                    name: "Login",
                };
            }
            return false;
        }
    }
});

export default router;
