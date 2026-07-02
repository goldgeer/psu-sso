<template>
  <v-card class="my-2">
    <v-breadcrumbs density="compact" :items="items" divider="mdi-chevron-right">
      <template v-slot:prepend>
        <v-icon size="small" icon="mdi-home" color="primary"></v-icon>
      </template>
      <template v-slot:divider>
        <v-icon icon="mdi-chevron-right"></v-icon>
      </template>
    </v-breadcrumbs>
  </v-card>
</template>

<script setup>
const props = defineProps({
    items:{
        default:[]
    }
});
</script>

<style>
</style>