<template>
    <api-wraper
        :datasource="datasource"
        :lazy="lazy"
        :params="{ search: search, page: page, ...params }"
        :subscription="[page, subscriptionProxy]"
        v-slot="{ item: item, reload: boot, loading, meta ,request }"
    >
        <v-card>
            <v-toolbar>
                <v-toolbar-title>
                    <slot name="title">
                        {{ title }}
                    </slot>
                </v-toolbar-title>
                <v-spacer></v-spacer>
                <slot
                    name="title-actions"
                    :item="item"
                    :params="{ search: search, page: page, ...params }"
                    :reload="boot"
                    :loading="loading"
                    :request="request"
                ></slot>
            </v-toolbar>
            <v-card-text>
                <v-row justify="center" v-if="showSearch">
                    <v-col cols="12" md="6">
                        <v-text-field
                            v-model="search"
                            label="ค้นหา"
                            clearable
                            @click:clear="boot({ search: '', page: 1 })"
                        >
                            <template #append>
                                <v-btn
                                    prepend-icon="mdi-magnify"
                                    color="primary"
                                    @click="boot({ page: 1 })"
                                    >ค้นหา</v-btn
                                >
                            </template>
                        </v-text-field>
                    </v-col>
                </v-row>
                <slot :item="item" :reload="boot" :request="request" :meta="meta" :loading="loading"> </slot>
                
            </v-card-text>
            <v-row justify="center" v-if="showPaginate">
                    <v-col cols="12" md="6">
                        <v-pagination
                            v-model="page"
                            :length="meta?.last_page"
                            rounded="circle"
                        ></v-pagination>
                    </v-col>
                </v-row>
            <v-card-actions v-if="$slots['card-actions'] != null">
                <slot
                    name="card-actions"
                    :item="item"
                    :reload="boot"
                    :loading="loading"
                ></slot>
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
    lazy:{
        default: false
    }
});

const emit = defineEmits(["success", "errors"]);

const subscriptionProxy = ref();

const page = ref(1);
const search = ref();

watch(()=> props.subscription,(v)=>{
    console.log("Card Bridge working .......");
    subscriptionProxy.value = JSON.stringify(v);
})
</script>

<style></style>
