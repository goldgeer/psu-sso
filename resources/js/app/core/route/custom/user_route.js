
import UserPanel from "@/app/v5/screen/domain/user/Panel.vue";
export default [
    {
        name:'Panel',
        path: '/user/panel',
        component: UserPanel,
        meta:{
            allow: ['user'],
            title: 'แผงควบคุม'
        }
    }
]