<script setup>
import { provide, ref, computed } from 'vue'

const props = defineProps({
  item: {
    type: Object,
    required: true
  }
})

/**
 * Holds registered rules
 * Each rule = { rules: Function[], slot: Component }
 */
const rules = ref([])

/**
 * Allow child rules to register themselves
 */
provide('registerRule', rule => {
  rules.value.push(rule)
})

/**
 * Find the first rule that matches
 */
const matchedRule = computed(() => {
  return rules.value.find(rule =>
    rule.rules.every(fn => fn(props.item))
  )
})
</script>

<template>
  <!-- Render children first so rules can register -->
  <slot />

  <!-- Render matched rule -->
  <component
    v-if="matchedRule"
    :is="matchedRule.slot"
  />

  <!-- Else fallback -->
  <slot v-else name="else" />
</template>
