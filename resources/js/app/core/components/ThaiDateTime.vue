<template>
    <slot :item="thaiDateTime">
      {{ thaiDateTime }}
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
    hour: {
      type: String,
      default: '2-digit',
    },
    minute: {
      type: String,
      default: '2-digit',
    },
    showTime: {
      type: Boolean,
      default: true,
    }
  })
  
  const thaiDateTime = computed(() => {
    if(props.data == null) return "-";
    const date = new Date(props.data)
    if (isNaN(date)) return '–'
  
    const options = {
      year: props.year,
      month: props.month,
      day: props.day,
      ...(props.showTime && {
        hour: props.hour,
        minute: props.minute,
        hour12: false,
      })
    }
  
    return date.toLocaleString('th-TH', options)
  })
  </script>
  