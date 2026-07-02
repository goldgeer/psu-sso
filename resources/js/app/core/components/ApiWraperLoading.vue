<template>
    <div>
        <v-sheet v-if="loading" height="400" class="d-flex justify-center align-center">
            <v-progress-circular indeterminate color="primary" size="70"></v-progress-circular>
        </v-sheet>
        <div v-else>
            <slot :item="item" :loading="loading" :meta="meta" :reload="boot"></slot>
        </div>
    </div>

</template>

<script setup>
import { onMounted, ref, watch } from "vue";
import { get } from "../api/api";

const props = defineProps({
    datasource: {
        default: "/",
    },
    params: {
        default: () => ({}),
    },
    subscription: {
        default: () => ({}),
    },
    lazy: {
        default: false,
    },
});

const item = ref();
const meta = ref();
const subscriptionBridge = ref();

const loading = ref(false);

const boot = async (override = {}) => {
    const params = { ...props.params, ...override };
    loading.value = true;
    ({ data: item.value, meta: meta.value } = {} = await get(
        props.datasource,
        params
    ));
    loading.value = false;
};

watch(
    () => props.subscription,
    () => {
        subscriptionBridge.value = JSON.stringify(props.subscription);
    }
);

watch(
    () => subscriptionBridge.value,
    () => {
        boot();
    }
);

onMounted(() => {
    console.log("Mounted.....");
    if (props.lazy == false) {
        boot();
    }
});
</script>

<style></style>
