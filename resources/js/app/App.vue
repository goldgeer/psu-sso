<template>
    <v-app id="inspire">
        <v-app-bar color="primary">
            <template #prepend>
                <v-avatar>
                    <v-img src="images/logo/camp_logo.png"> </v-img>
                </v-avatar>
            </template>
            <!-- <v-app-bar-nav-icon @click="drawer = !drawer"></v-app-bar-nav-icon> -->
            <!-- <template #prepend>44</template> -->
            <v-toolbar-title>
                <router-link to="/" style="text-decoration: none; color: white">
                    SCI ENERGY
                </router-link>
            </v-toolbar-title>
            <v-spacer></v-spacer>
            <user-wraper v-slot="{ user: item, logout }">
                <template v-if="item.id != null">
                    <div class="mx-1 d-flex align-center">
                        <v-menu location="bottom center" origin="auto">
                            <template #activator="{ props }">
                                <v-avatar v-bind="props">
                                    <v-img :src="item.profile"></v-img>
                                </v-avatar>
                            </template>
                            <v-list>
                                <v-list-item :to="{ name: 'Panel' }">
                                    <template v-slot:prepend>
                                        <v-icon color="primary"
                                            >mdi-view-dashboard</v-icon
                                        >
                                    </template>
                                    <v-list-item-title
                                        >แผงควบคุม</v-list-item-title
                                    >
                                </v-list-item>
                                <v-list-item
                                    @click="
                                        () => {
                                            logout();
                                            router.push({ name: 'Login' });
                                        }
                                    "
                                >
                                    <template v-slot:prepend>
                                        <v-icon color="red-darken-1"
                                            >mdi-logout</v-icon
                                        >
                                    </template>
                                    <v-list-item-title
                                        >ออกจากระบบ</v-list-item-title
                                    >
                                </v-list-item>
                            </v-list>
                        </v-menu>
                    </div>
                    <div>
                        <div>{{ item.first_name }} {{ item.last_name }}</div>
                        <div>
                            {{ item.email }}
                        </div>
                    </div>
                </template>

                <template v-else>
                    <v-btn
                        icon="mdi-account-key-outline"
                        :to="{ name: 'Login' }"
                    ></v-btn>
                </template>

                <v-sheet min-width="25"></v-sheet>
            </user-wraper>
        </v-app-bar>

        <v-main>
            <div class="px-2">
                <Breadcrumb :items="breadcrumbs" />
            </div>
            <!--  -->
            <router-view></router-view>
        </v-main>
    </v-app>
</template>

<script setup>
import { onMounted, ref, watch } from "vue";
import { get, post } from "@/app/core/api/api.js";
import { useRoute, useRouter } from "vue-router";
import { user } from "@/app/state/user3.js";
import { routeStorage } from "@/config.js";

const drawer = ref(false);

const router = useRouter();

const route = useRoute();

const breadcrumbs = ref([]);

const updateBreadcrumbs = (current) => {
    if (breadcrumbs.value.length < 1) {
        breadcrumbs.value = JSON.parse(localStorage.getItem(routeStorage)) ?? [
            {
                title: "หน้าหลัก",
                disabled: false,
                to: {
                    path: "/",
                    name: "Index",
                },
            },
        ];
        return;
    }
    //const trimmed = current.path.substring(0, current.path.lastIndexOf("/")) + '/';
    const position = breadcrumbs.value.findIndex((breadcrumb) => {
        return breadcrumb.to?.path?.startsWith(current.path);
    });

    if (position < 0) {
        breadcrumbs.value.push({
            title: current?.meta?.title ?? current.name,
            disabled: false,
            to: {
                name: current.name,
                path: current.path,
                params: current.params,
                query: current.query,
            },
        });
    } else {
        breadcrumbs.value = breadcrumbs.value.slice(0, position + 1);
    }
    localStorage.setItem(routeStorage, JSON.stringify(breadcrumbs.value));
};

// Watch for route changes to update breadcrumbs
watch(
    route,
    (newRoute) => {
        updateBreadcrumbs(newRoute);
        console.log(newRoute.name);
    },
    { immediate: true },
);

const takeLogout = async () => {
    const url = "api/v1/command/auth/user/logout";
    const response = await post(url, {});
    user.setState((v) => null);
    router.push({
        name: "Login",
    });
};

onMounted(() => {});
</script>

<style>
.v-application,
body,
.text-h4,
.text-h5,
.text-h6 {
    font-family: "PSU Stidti", sans-serif !important;
}

.v-card .v-card-text li {
    margin-left: 20px;
}

a {
    text-decoration: none;
}
</style>
