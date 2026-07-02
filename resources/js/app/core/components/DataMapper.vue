<template>
  <slot :item="item.map(mapable)"></slot>
</template>

<script setup>
const props = defineProps({
  item: {
    default: [],
  },
  mapable: {
    type: Function,
    default: (item) => item,
  },
});


</script>
