<template>
    <api-wraper :datasource="datasource" :lazy="lazy" :params="{ search: search, page: page, ...params }"
        :subscription="[page, subscriptionProxy]" v-slot="{ item: item, reload: boot, loading, meta }">
        <v-sheet v-if="loading" height="400" class="d-flex justify-center align-center">
            <v-progress-circular indeterminate color="primary" size="70"></v-progress-circular>
        </v-sheet>
        <v-card v-else>
            <v-toolbar>
                <v-toolbar-title>
                    <slot name="title"  :item="item" :reload="boot" :loading="loading">
                        {{ title }}
                    </slot>
                </v-toolbar-title>
                <v-spacer></v-spacer>
                <slot name="title-actions" :item="item" :reload="boot" :loading="loading"></slot>
            </v-toolbar>
            <v-card-text>

                <slot :item="item" :meta="meta" :reload="boot" :loading="loading"> </slot>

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
    subscriptionProxy.value = JSON.stringify(v);
})
</script>

<style></style>
