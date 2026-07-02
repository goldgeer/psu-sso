import AdminZoneHome from "@/app/v5/screen/domain/managenent/zone/ZoneHome.vue";
import AdminZoneInfo from "@/app/v5/screen/domain/managenent/zone/ZoneInfo.vue";
import AdminLocationInfo from "@/app/v5/screen/domain/managenent/location/LocationInfo.vue";
import AdminMicroControllerHome from "@/app/v5/screen/domain/managenent/micro-controller/MicroControllerHome.vue";
import AdminTypeHome from "@/app/v5/screen/domain/managenent/type/TypeHome.vue";
import AdminSmartDeviceInfo from "@/app/v5/screen/domain/managenent/smart-device/SmartDeviceInfo.vue";

export default [
    {
        name: "AdminZoneHome",
        path: "/management/admin/zone",
        component: AdminZoneHome,
        meta: {
            allow: ["management-admin"],
            title: "จัดการพื้นที่",
        },
    },
    {
        name: "AdminTypeHome",
        path: "/management/admin/type",
        component: AdminTypeHome,
        meta: {
            allow: ["management-admin"],
            title: "จัดการพื้นที่",
        },
    },
    {
        name: "AdminZoneInfo",
        path: "/management/admin/zone/:zone_id",
        component: AdminZoneInfo,
        meta: {
            allow: ["management-admin"],
            title: "จัดการพื้นที่",
        },
    },

    {
        name: "AdminLocationInfo",
        path: "/management/admin/location/:location_id",
        component: AdminLocationInfo,
        meta: {
            allow: ["management-admin"],
            title: "จัดการสถานที่",
        },
    },
    {
        name: "AdminMicroControllerHome",
        path: "/management/admin/micro-controller",
        component: AdminMicroControllerHome,
        meta: {
            allow: ["management-admin"],
            title: "จัดการไมโครคอนโทรเลอร์",
        },
    },

    {
        name: "AdminSmartDeviceInfo",
        path: "/management/admin/smart-device/:smart_device_id",
        component: AdminSmartDeviceInfo,
        meta: {
            allow: ["management-admin"],
            title: "อุปกรณ์",
        },
    },
];
