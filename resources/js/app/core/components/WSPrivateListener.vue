<template>
  <slot :item="item"></slot>
</template>
  
  <script setup>
import { ref, onMounted, onUnmounted } from "vue";

const props = defineProps({
  server: {},
  channel: { default: "chat" },
  event: { default: ".message.sent" },
  item: {
    default: {},
  },
});

const item = ref(props.item);

onMounted(() => {
  props.server?.private(props.channel)?.listen(props.event, (e) => {
    item.value = e;
    console.log("RECEIVED:", e);
  });
});

onUnmounted(() => {
  props.server?.leave(props.channel);
});
</script>