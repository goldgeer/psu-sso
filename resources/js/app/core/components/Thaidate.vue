<template>
    <slot :item="thaiDate">
      {{ thaiDate }}
    </slot>
  </template>
  
  <script setup>
  import { computed } from 'vue'
  
  const props = defineProps({
    data: {
      type: [String, Date],
    },
    year: {
      type: String,
      default: 'numeric',
    },
    month: {
      type: String,
      default: 'short',
    },
    day: {
      type: String,
      default: 'numeric',
    },
  })
  
  const thaiDate = computed(() => {
    const date = new Date(props.data)
    if (isNaN(date)) return '–'
  
    return date.toLocaleDateString('th-TH', {
      year: props.year,
      month: props.month,
      day: props.day,
    })
  })
  </script>
  