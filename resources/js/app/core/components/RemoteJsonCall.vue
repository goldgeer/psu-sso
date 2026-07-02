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
} from "vue";
import { form, post } from "@/app/core/api/api.js";

const props = defineProps({
  endpoint: {
    type: String,
  },
  item: {
    type: Object,
    default: {},
  },
  disabled: {
    type: Boolean,
    default: false,
  },
  captureEvent: {
    type: String,
    default: "onClick",
  },
  builder: {
    type: Function,
    default: null,
  },
});

const emit = defineEmits(["success", "errors", "loading", "loaded"]);

const loading = ref(false);

const button = computed(() => ({
  loading: loading.value,
  disabled: loading.value == true || props.disabled == true,
  //onClick: dispatch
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

const dispatch = async (event) => {
  let merge = props.item;
  if (props.builder != null) {
    merge = { ...merge, ...props.builder(event) };
  }

  emit("loading");
  loading.value = true;
  let { data, status, code, errors } = await post(props.endpoint, merge);
  loading.value = false;
  if (code == 200) {
    onSuccess(data);
  } else {
    onErrors(errors, code);
  }
};
</script>

<style></style>