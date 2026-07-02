<template>
    <api-wraper :datasource="datasource" :lazy="lazy" :params="{ search: search, page: page, ...params }"
        :subscription="[page, subscriptionProxy]" v-slot="{ item: item, reload: boot, loading, meta ,request}">
        <v-card :loading="loading">
            <v-toolbar>
                <v-toolbar-title>
                    <slot :item="item" name="title" :reload="boot" :request="request" :loading="loading">
                        {{ title }}
                    </slot>
                </v-toolbar-title>
                <v-spacer></v-spacer>
                <slot name="title-actions" :item="item" :reload="boot" :loading="loading"></slot>
            </v-toolbar>
            <v-card-text>
                <template v-if="guard(item)">
                    <slot :item="item" :meta="meta" :reload="boot" :request="request" :loading="loading"> </slot>
                </template>

            </v-card-text>
            <v-card-actions v-if="showCardActions">
                <slot name="card-actions" :item="item" :reload="boot" :loading="loading"></slot>
            </v-card-actions>
        </v-card>
    </api-wraper>
</template>

<script setup>
import { onMounted, ref, watch } from "vue";

const props = defineProps({
    datasource: {
        default: "/",
    },
    params: {
        default: {},
    },
    endpoint: {
        default: "/",
    },
    subscription: {},
    guard: {
        type: Function,
        default: (item) => item
    },
    showSearch: {
        default: true,
    },
    showPaginate: {
        default: true,
    },
    title: {
        default: "title",
    },
    showCardActions: {
        default: false,
    },
    lazy: {
        default: false
    }
});

const emit = defineEmits(["success", "errors"]);

const subscriptionProxy = ref();

const page = ref(1);
const search = ref();

watch(() => props.subscription, (v) => {
    console.log("Api Card Bridge Working ....");
    subscriptionProxy.value = JSON.stringify(v);
})
onMounted(() => {
    console.log("Api Card Mounted ....");
})
</script>

<style></style>
