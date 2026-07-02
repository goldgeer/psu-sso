<template>
    <div class="px-2">
      <slot :router="router" :route="route"></slot>
    </div>
  </template>
  
  <script setup>
  import { useRoute, useRouter } from "vue-router";
  
  const route = useRoute();
  const router = useRouter();
  </script>
  
  <style>
  </style>