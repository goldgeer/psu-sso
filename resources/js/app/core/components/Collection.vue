<template>
  <v-row :justify="justify">
    <v-col v-bind="arttrs" v-if="$slots.prepend">
      <slot :count="item.length" name="prepend">+</slot>
    </v-col>
    <v-col
      v-bind="arttrs"
      v-for="(data, index) in item"
      :key="data[identify] ?? index"
    >
    <slot :item="data" :index="index" :count="item.length"></slot>
    </v-col>
    <v-col v-bind="arttrs"  v-if="$slots.append">
      <slot :count="item.length" name="append">-</slot>
    </v-col>
  </v-row>
</template>

<script setup>
import { useAttrs } from "vue";

const props = defineProps({
  item: {
    default: [],
  },
  justify: {},
  identify:{
    default: 'id'
  }
});

const arttrs = useAttrs();
</script>

<style>
</style>