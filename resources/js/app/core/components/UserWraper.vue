<template>
  <div v-if="user.id == userId">
    <slot></slot>
  </div>
</template>

<script setup>
import { getUser } from "@/app/state/user.js";
import { computed } from "vue";
 const props = defineProps({
    userId:{
        default:null
    }
 });

 const user = computed(()=>getUser())

  
</script>

<style>
</style>