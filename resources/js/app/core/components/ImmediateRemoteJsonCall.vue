<template>
    <slot :props="button"></slot>
</template>

<script setup>
import {
  computed,
  defineProps,
  defineEmits,
  ref,
  withDefaults,
  watch,
  reactive,
  useAttrs,
} from "vue";
import { form, post } from "@/app/core/api/api.js";

const props = defineProps({
  endpoint: {
    type: String,
  },
  color:{
    default: 'primary'
  },
  item: {
    type: Function,
    default: (value) => value,
  },
  disabled: {
    type: Boolean,
    default: false,
  },
  captureEvent:{
    type: String,
    default :'onUpdate:modelValue'
  }
});

console.log(props.captureEvent)
const emit = defineEmits(["success", "errors", "loading", "loaded"]);

const loading = ref(false);

const button = computed(() => ({
  loading: loading.value,
  disabled: loading.value == true || props.disabled == true,
  [props.captureEvent]: dispatch,
}));

watch(loading, (val) => {
  let event = val == true ? "loading" : "loaded";
  emit(event);
});

const onSuccess = (data) => {
  emit("success", data);
};

const onErrors = (errors, code) => {
  emit("errors", { errors: errors, code: code });
};

const dispatch = async (value) => {
  emit("loading");
  loading.value = true;
  let { data, status, code, errors } = await post(
    props.endpoint,
    props.item(value)
  );
  loading.value = false;
  if (code == 200) {
    onSuccess(data);
  } else {
    onErrors(errors, code);
  }
};
</script>

<style></style>