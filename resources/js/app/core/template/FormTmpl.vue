<template>
  <v-form ref="formRef" v-model="formState" class="d-inline">
    <v-card>
      <v-card-title> Dialog </v-card-title>
      <v-card-text>
        <v-row>
          <v-col cols="6">
            <v-text-field
              label="name"
              v-model="form.data.name"
              :rules="[(v) => !!v || 'This fiels is required']"
              :error-messages="form.errors.name"
            ></v-text-field>
          </v-col>
          <v-col cols="6">
            <v-text-field
              label="email"
              v-model="form.data.email"
              :rules="[(v) => !!v || 'This fiels is required']"
              :error-messages="form.errors.email"
            ></v-text-field>
          </v-col>
          <v-col cols="12">
            <v-text-field
              label="password"
              v-model="form.data.password"
              :rules="[(v) => !!v || 'This fiels is required']"
              :error-messages="form.errors.password"
            ></v-text-field>
          </v-col>
        </v-row>
      </v-card-text>
      <v-card-actions>
        <v-spacer></v-spacer>
        {{ formState }}
        <v-btn @click="closeDialog">Close</v-btn>
        <ApiPostBtn
          url="api/v1/public/user/create"
          :disabled="formState == false"
          :item="form.data"
          @success="onSuccess"
          @errors="onErrors"
        >
          <template #btn> create </template>
        </ApiPostBtn>
      </v-card-actions>
    </v-card>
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
});
const emit = defineEmits(["success", "errors", "loading", "done"]);
const formState = ref(false);
const form = reactive({
  data: {},
  errors: {},
});

["name", "email", "password"].forEach((e) => {
  watch(
    () => eval("form.data." + e),
    (val) => {
      form.errors[e] = "";
    }
  );
});

const onSuccess = (data = {}) => {
  console.log(data);
  emit("success", data);
};
const onErrors = ({ errors = {}, code } = {}) => {
  if (code == 400) {
    form.errors = errors;
  }
};
</script>

<style>
</style>