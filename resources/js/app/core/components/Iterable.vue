<template>
  
  <template v-for="(data, index) in item" :key="data[identify] ?? index">
    <slot :item="data" :index="index"></slot>
  </template>
</template>

<script setup>
const props = defineProps({
  item: {
    default: () => [],
  },
  identify: {
    default: "id",
  },
});
</script>

<style>
</style>