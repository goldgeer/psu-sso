<template>
  <v-form ref="formRef" v-model="formState" class="d-inline">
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
    <v-dialog v-model="dialog" persistent :max-width="width">
      <v-card :loading="loading">
        <v-toolbar>
          <v-toolbar-title> Dialog </v-toolbar-title>
        </v-toolbar>
        <v-card-text> </v-card-text>
        <v-card-actions>
          <v-spacer></v-spacer>

          <v-btn @click="closeDialog" color="btnClose">Close</v-btn>
          <ApiPostBtn
            :url="endpoint"
            :disabled="formState == false || !formState"
            :item="form.data"
            @success="onSuccess"
            @errors="onErrors"
          >
            <template #btn> create </template>
          </ApiPostBtn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </v-form>
</template>
  
  <script setup>
import { reactive, ref } from "@vue/reactivity";
import { watch, watchEffect } from "@vue/runtime-core";
import ApiPostBtn from "@/app/core/components/ApiPostBtn.vue";
import { get } from "@/app/core/api/api.js";

const props = defineProps({
  item: {
    default: {},
  },
  endpoint: {
    default: "/",
  },
  datasource: {
    default: "/",
  },
  width: {
    default: 800,
  },
  icon: {
    default: false,
  },
  size: {},
  title: {},
  prependIcon: {},
  color:{
    default:'primary'
  },
  stacked:{},
  variant:{}
});
const emit = defineEmits(["success", "errors", "loading", "done"]);

const dialog = ref(false);
const loading = ref(false);

const openDialog = () => {
  dialog.value = true;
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
    form.errors = errors;
  }
};

const boot = async () => {
  let params = {};
  loading.value = true;
  ({ data: users.value } = await get(props.datasource, params));
  loading.value = false;
};
</script>
  
  <style>
</style>