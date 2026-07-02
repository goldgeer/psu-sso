<script setup>
import { inject, onMounted, useSlots } from 'vue'

const props = defineProps({
  rules: {
    type: Array,
    required: true
  }
})

const registerRule = inject('registerRule')
const slots = useSlots()

onMounted(() => {
  registerRule({
    rules: props.rules,
    slot: {
      render: () => slots.default?.()
    }
  })
})
</script>

<template>
  <!-- nothing rendered directly -->
</template>
