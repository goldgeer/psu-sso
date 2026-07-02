<template>
  <div>
    <slot
      name="show"
      :loading="loading"
      :data="data"
      :errors="errors"
      :status="status"
    ></slot>
  </div>
</template>

<script setup>
import { get } from "../api/api";
import { defineProps, onMounted, ref, defineExpose } from "vue";

const loading = ref(false);
const data = ref([]);
const errors = ref([]);
const status = ref(null);

const props = defineProps({
  url: {},
  params: {},
});

const emit = defineEmits(["loading", "success", "errors"]);

const loadData = async () => {
  emit("loading");
  data.value = [];
  loading.value = true;
  ({
    data: data.value,
    status: status.value,
    errors: errors.value,
  } = await get(props.url, props.params));
  if (status) {
    emit("success", data.value);
  } else {
    emit("errors", errors.value);
  }
  loading.value = false;
};

onMounted(() => {
  loadData();
});

defineExpose({
  loadData,
});
</script>

<style>
</style>