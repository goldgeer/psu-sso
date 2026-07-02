<template>
  <slot :item="filterItems" :count="filterItems.length"></slot>
</template>

<script setup>
import { filter } from "lodash";
import { computed } from "vue";

const props = defineProps({
  item: {
    default: [],
  },
  filterable: {
    type: Function,
    default: (item) => true,
  },
});

const filterItems = computed(() => {
  return props.item.filter(props.filterable);
});
</script>
