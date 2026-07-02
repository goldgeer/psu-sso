<template>
  <slot :item="selectItem"></slot>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  item: {
    default: {},
  },
  select: {
    default: [],
  },
});

const selectItem = computed(() => {
  if (!props.item) return {};

  const result = {};
  if (Array.isArray(props.select)) {
    props.select.forEach(key => {
      if (Object.prototype.hasOwnProperty.call(props.item, key)) {
        result[key] = props.item[key];
      }
    });
  }
  return result;
});
</script>

<style>
</style>