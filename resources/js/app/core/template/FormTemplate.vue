<template>
  <v-form v-model="formState">
    <v-card>
      <v-toolbar>
        <v-toolbar-title>
          <slot name="title">
            {{ title }}
          </slot>
        </v-toolbar-title>
      </v-toolbar>

      <v-card-text>
        <v-row no-gutters>
          <v-col cols="12" v-if="errorMessage">
            <v-alert type="warning" variant="outlined">
              {{ errorMessage }}
            </v-alert>
          </v-col>
          <v-col cols="12">
            <v-text-field
              label="email"
              v-model="formData.email"
              :rules="[(v) => !!v || 'This field is required']"
              :error-messages="errors.email"
            ></v-text-field>
          </v-col>
          <v-col cols="12">
            <v-text-field
              label="password"
              v-model="formData.password"
              :error-messages="errors.password"
            ></v-text-field>
          </v-col>
          <v-col cols="12" v-if="show.includes('password_confirm')">
            <v-text-field
              label="password confirm"
              v-model="formData.password_confirm"
              :error-messages="errors.password_confirm"
            ></v-text-field>
          </v-col>
        </v-row>
      </v-card-text>
      <v-card-actions>
        <slot
          name="card-actions"
          :item="formData"
          :setError="setError"
          :reset="resetError"
          :formState="formState == true"
        ></slot>
      </v-card-actions>
    </v-card>
  </v-form>
</template>

<script setup>
import { onMounted, reactive, ref, watch } from "vue";

const props = defineProps({
  title: {
    default: "Form title",
  },
  item: {
    default: {},
  },
  show: {
    default: [],
  },
  exclude: {
    default: [],
  },
});


const  excludeInput = (obj) => {
  if (!obj || typeof obj !== "object") return {};
  return Object.entries(obj).reduce((acc, [key, value]) => {
    if (!props.exclude.includes(key)) {
      acc[key] = value;
    }
    return acc;
  }, {});
}

const formData = reactive({ ...(excludeInput(props.item) ?? {}) });
const errors = ref({});
const formState = ref(false);
const errorMessage = ref(null);

const setError = (data) => {
  if (data.code == 400) {
    errors.value = data.errors;
  } else {
    errorMessage.value = "Some think Wrong";
  }
};

const resetError = () => {
  errors.value = {};
};

const fields = ["email", "password"];
fields.forEach((e) => {
  watch(
    () => formData[e],
    (val) => {
      errors.value[e] = "";
    }
  );
});

onMounted(() => {
  errorMessage.value = null;
});
</script>

<style scoped></style>