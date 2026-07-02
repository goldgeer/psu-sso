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
  debug: {
    default: false,
  },
});

const item = ref(props.item);

onMounted(() => {
  console.log("Listen on " + props.channel);
  props.server?.channel(props.channel)?.listen(props.event, (e) => {
    item.value = e;
    if (props.debug) {
      console.log("RECEIVED:", e);
    }
  });
});

onUnmounted(() => {
  props.server?.leave(props.channel);
});
</script>