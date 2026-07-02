<template>
  <v-dialog persistent v-model="dialog" width="500">
    <template #activator>
      <slot name="activator" :props="button"></slot>
      <slot :props="button"></slot>
    </template>
    <v-card>
      <v-toolbar>
        <v-toolbar-title>
          <slot name="title">
            {{ title }}
          </slot>
        </v-toolbar-title>
      </v-toolbar>
      <v-card-text>
        <slot name="text"> ยืนยัน </slot>
      </v-card-text>
      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn
          :loading="binding.loading"
          prepend-icon="mdi-check-decagram"
          color="primary"
          @click="confirm"
          >{{ confirmText }}</v-btn
        >
        <v-btn prepend-icon="mdi-close-circle" color="red" @click="closeDialog">
          {{ closeText }}
        </v-btn>
        <v-spacer></v-spacer>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script setup>
import { computed, ref } from "vue";

const props = defineProps({
  binding: {
    default: {},
  },
  title: {
    default: "ยืนยัน",
  },
  description: {
    default: {},
  },
  confirmText: {
    default: "ยืนยัน",
  },
  closeText: {
    default: "ปิด",
  },
  captureEvent:{
    type: String,
    default :'onClick'
  }
});

const dialog = ref(false);

const button = computed(() => ({
  loading: props.binding.loading,
  disabled: props.binding.disabled,
  //onClick: openDialog,
  [props.captureEvent]: openDialog,
}));

const openDialog = () => {
  dialog.value = true;
};

const confirm = async () => {
  await props.binding.onClick();
  closeDialog();
};

const closeDialog = () => {
  dialog.value = false;
};
</script>

<style></style>