<template>
    <slot :item="item" :loading="loading" :meta="meta" :reload="boot"></slot>
</template>

<script setup>
import { onMounted, ref, watch } from "vue";
import { get } from "../api/api";

const props = defineProps({
    datasource: {
        default: "/",
    },
    params: {
        default:  () => ({}),
    },
    subscription: {
        default:  () => ({}),
    },
    lazy: {
        default: false,
    },
});

const item = ref();
const meta = ref();
const page = ref()
const subscriptionBridge = ref();

const loading = ref(false);

const boot = async (override = {}) => {
    loading.value = true;
    ({ data: item.value, meta: meta.value } = {} = await get(
        props.datasource,
        props.params,
        ...override
    ));
    loading.value = false;
};

watch(
    () => props.subscription,
    () => {
        subscriptionBridge.value = JSON.stringify(props.subscription)
    },
);

watch(()=> subscriptionBridge.value ,()=>{
    boot();
});

watch(page,()=>{
    boot()
});


onMounted(() => {
    if (props.lazy == false) {
        boot();
    }
});
</script>

<style></style>
