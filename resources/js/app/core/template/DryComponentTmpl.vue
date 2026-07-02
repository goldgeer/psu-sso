<template>
    <api-wraper :datasource="datasource" :params="params" :subscription="subscription">
        <v-card>
            <v-toolbar>
                <v-toolbar-title> Title </v-toolbar-title>
                <v-spacer></v-spacer>
                <v-btn size="small" icon="mdi-plus-circle"></v-btn>
            </v-toolbar>
            <v-card-text>
                <v-row>
                    <v-col v-for="user in users" :key="user.id">
                        <v-card>
                            <v-card-text>
                                {{ user }}
                            </v-card-text>
                        </v-card>
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
    </api-wraper>
</template>

<script setup>
import { onMounted, ref, watch } from "vue";

import { get } from "@/app/core/api/api.js";
import Overlay from "@/app/core/components/Overlay.vue";
import { useRoute } from "vue-router";
import { prototype } from "postcss/lib/previous-map";

const props = defineProps({
    datasource: {
        default: "/",
    },
    params: {
        default: {}
    },
    endpoint: {
        default: "/",
    },
    subscription: {

    }
});

const emit = defineEmits(['success', 'errors']);



</script>

<style></style>