<template>
  <v-dialog persistent>
    <template #activator="{ props }">
      <slot name="activator" :props="props"></slot>
    </template>
    <template #default="{ isActive }">
      <slot
        name="default"
        :is-active="isActive"
        :close="() => (isActive.value = false)"
        :model="model"
      ></slot>
    </template>
  </v-dialog>
</template>

<script setup>
import { reactive } from "vue";

const props = defineProps({
  item:{
    default: {}
  }
});
const model = reactive(props.item ?? {});
</script>

<style></style>