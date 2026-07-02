<template>
  <v-form ref="formRef" v-model="formState" class="d-inline">
    <v-btn v-if="icon" :color="color" :disabled="disabled" :icon="icon" @click="openDialog" :size="size">
    </v-btn>
    <v-btn v-else :color="color" :disabled="disabled" :prepend-icon="prependIcon" @click="openDialog" :size="size"
      :stacked="stacked" :variant="variant">
      <slot></slot>
    </v-btn>
    <v-dialog v-model="dialog" persistent :max-width="width">
      <v-card>
        <v-toolbar>
          <v-toolbar-title>
            {{ title }}
          </v-toolbar-title>
        </v-toolbar>
        <v-card-text>
          <v-row>
            <v-col cols="6">
              <v-text-field label="name" v-model="form.data.name" :rules="[(v) => !!v || 'This fiels is required']"
                :error-messages="form.errors.name"></v-text-field>
            </v-col>
            <v-col cols="6">
              <v-text-field label="email" v-model="form.data.email" :rules="[(v) => !!v || 'This fiels is required']"
                :error-messages="form.errors.email"></v-text-field>
            </v-col>
            <v-col cols="12">
              <v-text-field label="password" v-model="form.data.password"
                :rules="[(v) => !!v || 'This fiels is required']" :error-messages="form.errors.password"></v-text-field>
            </v-col>
          </v-row>
        </v-card-text>
        <v-card-actions>
          <v-spacer></v-spacer>

          <v-btn @click="closeDialog" prepend-icon="mdi-close-circle" color="btnClose">Close</v-btn>
          <ApiPostBtn :url="endpoint" prepend-icon="mdi-content-save-edit" :disabled="formState == false || !formState"
            :item="form.data" @success="onSuccess" @errors="onErrors">
            create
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

const props = defineProps({
  item: {
    default: {},
  },
  endpoint: {
    default: "/",
  },
  icon: {
    default: false,
  },
  size: {},
  title: {},
  prependIcon: {},
  color: {
    default: 'primary'
  },
  stacked: {},
  variant: {},
  width: {},
  disabled: {},
  title: {
    default: 'title'
  }
});
const emit = defineEmits(["success", "errors", "loading", "done"]);

const fields = ["name", "email", "password"];

const dialog = ref(false);
const formState = ref(false);
const form = reactive({
  data: {},
  errors: {},
});

fields.forEach((e) => {
  watch(
    () => eval("form.data." + e),
    (val) => {
      form.errors[e] = "";
    }
  );
});

const openDialog = () => {
  form.data = {};
  form.errors = {};
  form.data = { ...props.item };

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
</script>

<style></style>