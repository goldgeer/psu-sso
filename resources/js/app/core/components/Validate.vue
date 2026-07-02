<template>
    <slot v-if="isValid" :item="item" />
  </template>
    
    <script setup>
  import { computed } from "vue";
  
  const props = defineProps({
    item: {
      type: Object,
      default: () => ({}),
    },
    validate: {
      // array of required keys
      type: Array,
      default: () => [],
    },
    rules: {
      // array of functions (v)=>boolean
      type: Array,
      default: () => [],
    },
  });
  
  const isValid = computed(() => {
    const value = props.item ?? {}; // null-safe
  
    // 1️⃣ Required key checks
    const keysOk = props.validate.every((key) => Object.hasOwn(value, key));
    if (!keysOk) return false;
  
    // 2️⃣ Functional rules checks
    const rulesOk = props.rules.every((rule) => {
      try {
        return rule(value);
      } catch {
        return false;
      }
    });
  
    return rulesOk;
  });
  </script>
    