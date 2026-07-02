<template>
    <slot :props="button"></slot>
  </template>
  
  <script setup>
  import { computed, defineProps, defineEmits, ref, watch } from "vue";
  import { post } from "@/app/core/api/api.js";
  
  const props = defineProps({
    endpoint: {
      type: String,
      required: true,
    },
  
    item: {
      type: Object,
      default: () => ({}),
    },
  
    disabled: {
      type: Boolean,
      default: false,
    },
  
    // ⬇️ NEW: middleware pipeline
    middlewares: {
      type: Array,
      default: () => [],
    },
  });
  
  const emit = defineEmits(["success", "errors", "loading", "loaded"]);
  const loading = ref(false);
  
  const button = computed(() => ({
    loading: loading.value,
    disabled: loading.value || props.disabled,
    onClick: dispatch,
  }));
  
  watch(loading, (val) => {
    const event = val ? "loading" : "loaded";
    emit(event);
  });
  
  // ------------------------------------------------------------
  // Middleware execution pipeline
  // ------------------------------------------------------------
  const applyMiddlewares = async (input, middlewares = []) => {
    let output = input;
  
    for (const fn of middlewares) {
      if (typeof fn === "function") {
        output = await fn(output); // supports async middleware
      }
    }
  
    return output;
  };
  
  // ------------------------------------------------------------
  // Emit helpers
  // ------------------------------------------------------------
  const onSuccess = (data) => {
    emit("success", data);
  };
  
  const onErrors = (errors, code) => {
    emit("errors", { errors, code });
  };
  
  // ------------------------------------------------------------
  // Dispatch action
  // ------------------------------------------------------------
  const dispatch = async () => {
    emit("loading");
    loading.value = true;
  
    // ⬇️ Transform props.item via pipeline before POST
    const payload = await applyMiddlewares(props.item, props.middlewares);
  
    const { data, status, code, errors } = await post(props.endpoint, payload);
  
    loading.value = false;
  
    if (code === 200) {
      onSuccess(data);
    } else {
      onErrors(errors, code);
    }
  };
  </script>
  
  <style></style>
  