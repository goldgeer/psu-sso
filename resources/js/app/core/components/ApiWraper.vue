<template>
    <template v-if="guard(item ?? {})">
      <slot :item="item" :loading="loading" :meta="meta" :request="request" :reload="boot"></slot>
    </template>
</template>

<script setup>
import { onMounted, onUpdated, ref, watch } from "vue";
import { get } from "../api/api";

const props = defineProps({
  datasource: {
    default: "/",
  },
  params: {
    default: () => ({}),
  },
  guard: {
    type: Function,
    default: (item) => item,
  },
  subscription: {
    default: () => ({}),
  },
  lazy: {
    default: false,
  },
  name: {
    default: "default",
  },
  debug: {
    default: false,
  },
});

const item = ref();
const meta = ref();
const request = ref();
const subscriptionBridge = ref();

const loading = ref(false);

const boot = async (override = {}) => {
  const params = { ...props.params, ...override };
  const paramsFilterd = {};
  Object.keys(params)
    .filter(
      (key) =>
        params[key] != null && params[key] != undefined && params[key] != ""
    )
    .forEach((key) => (paramsFilterd[key] = params[key]));
  loading.value = true;
  ({ data: item.value, meta: meta.value } = {} = await get(
    props.datasource,
    paramsFilterd
  ));
  loading.value = false;
  request.value = Math.random();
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
  if (props.debug) {
    console.log("[" + props.name + "] : Mounted");
  }

  if (props.lazy == false) {
    boot();
  }
});

onUpdated(() => {
  if (props.debug) {
    console.log(props.name + " : updated");
    console.log(props.params);
  }

 
});
</script>

<style></style>
