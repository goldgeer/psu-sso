<template>
  <slot :item="selectItem"></slot>
</template>

<script setup>
import { computed } from "vue";

const props = defineProps({
  item: {
    default: {},
  },
  exclude: {
    default: [],
  },
});

const selectItem = computed(() => {
  // Guard against non‑object or undefined items
  if (!props.item || typeof props.item !== "object") return {};

  const excludeSet = new Set(props.exclude); // for fast look‑ups

  // Build a new object without the excluded keys
  return Object.entries(props.item).reduce((acc, [key, value]) => {
    if (!excludeSet.has(key)) acc[key] = value;
    return acc;
  }, {});
});
</script>

<style>
</style>