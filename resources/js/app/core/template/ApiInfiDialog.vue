<template>
  <span>
    <v-btn
      v-if="icon"
      :color="color"
      :icon="icon"
      @click="openDialog"
      :size="size"
    >
    </v-btn>
    <v-btn
      v-else
      :color="color"
      :prepend-icon="prependIcon"
      @click="openDialog"
      :size="size"
      :stacked="stacked"
      :variant="variant"
    >
      <slot></slot>
    </v-btn>
    <v-dialog v-model="dialog" persistent :max-width="width" scrollable>
      <v-card>
        <v-toolbar>
          <v-toolbar-title>Info </v-toolbar-title>
        </v-toolbar>
        <v-card-text> </v-card-text>
        <v-card-actions>
          <v-spacer></v-spacer>

          <v-btn @click="closeDialog" color="btnClose">ปิด</v-btn>
          <ApiPostBtn
            :url="endpoint"
            :item="{ ids: 1 }"
            @success="onSuccess"
            @errors="onErrors"
          >
            <template #btn> นำเข้า </template>
          </ApiPostBtn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </span>
</template>
  
  <script setup>
import { reactive, ref } from "@vue/reactivity";
import { watch, watchEffect } from "@vue/runtime-core";
import { get } from "@/app/core/api/api.js";
import ApiPostBtn from "@/app/core/components/ApiPostBtn.vue";

const props = defineProps({
  item: {
    default: {},
  },
  endpoint: {
    default: "api/v1/academic/public/sci-activity/list",
  },
  datasource: {
    default: "api/v1/academic/public/sci-activity/list",
  },
  width: {
    default: 1100,
  },
  icon: {
    default: false,
  },
  size: {},
  title: {},
  prependIcon: {},
  color: {
    default: "primary",
  },
  stacked: {},
  variant: {},
});
const emit = defineEmits(["success", "errors", "loading", "done"]);

const dialog = ref(false);
const loading = ref(false);

const activities = ref([]);

const openDialog = async () => {
  dialog.value = true;
  loadData();
};

const closeDialog = () => {
  dialog.value = false;
};

const onSuccess = (data = {}) => {
  closeDialog();
  emit("success", data);
};
const onErrors = ({ errors = {}, code } = {}) => {
  if (code == 400) {
    item.errors = errors;
  }
};

const loadData = async () => {
  loading.value = true;
  let params = {};
  let url = props.datasource;

  ({ data: activities.value } = {} = await get(url, params));
  loading.value = false;
};
</script>
  
  <style>
</style>