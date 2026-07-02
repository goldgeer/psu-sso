<script setup>
import { computed } from 'vue'

const props = defineProps({
  item: {
    type: Object,
    required: true
  },
  policy: {
    type: Object,
    required: true
  }
})


const policy = computed(() => {
  const result = {}
    console.log("Initial policy");
  for (const [action, rules] of Object.entries(props.policy)) {
    result[action] = rules.every(rule => rule(props.item))
  }

  return result
})
</script>

<template>
  <slot :policy="policy" />
</template>
