<template>
  <div>
    <v-card>
      <v-toolbar>
        <v-toolbar-title> Title </v-toolbar-title>
        <v-spacer></v-spacer>
        <v-btn size="small" icon="mdi-plus-circle"></v-btn>
      </v-toolbar>
      <v-card-text>
        <v-data-table :loading="loading" :items="tableData"></v-data-table>
      </v-card-text>
    </v-card>
  </div>
</template>
  
<script setup>
import { onMounted, ref, watch } from "vue";

import { get } from "@/app/core/api/api.js";
import Overlay from "@/app/core/components/Overlay.vue";
import { useRoute } from "vue-router";
import { prototype } from "postcss/lib/previous-map";

const props = defineProps({
  items: {
    default: [],
  },
  params: {
    default: {},
  },
  datasource: {
    default: "/",
  },
  endpoint: {
    default: "/",
  },
  subscription: {},
  headers: {
    default: [
      { title: "no", key: "id" },
      { title: "actions", key: "actions" },
    ],
  },
});

const emit = defineEmits(["success", "errors"]);

const tableData = ref([]);
const loading = ref(false);

const onSuccess = () => {
  emit("success");
  boot();
};

const boot = async () => {
  const params = {};
  loading.value = true;
  ({ data: tableData.value } = await get(props.datasource, {
    ...props.params,
    ...params,
  }));
  loading.value = false;
};

watch(
  () => props.subscription,
  () => {
    boot();
  }
);

onMounted(() => {
  boot();
});
</script>
  
<style></style>