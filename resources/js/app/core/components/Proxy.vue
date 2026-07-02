<template>
  <slot :item="proxy"></slot>
</template>

<script setup>
import { reactive } from "vue";

const props = defineProps({
  item: {
    default: {},
  },
});

const proxy = reactive(props.item);
</script>

<style>
</style>