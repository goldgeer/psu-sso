<template>
  <slot :server="server"></slot>
</template>

<script setup>
import Echo from "laravel-echo";
import Pusher from "pusher-js";
import { onMounted, ref } from "vue";

const props = defineProps({
  wskey: { default: "laravel" },
  port: { default: 6001 },
  name: {
    default: "default",
  },
  forceTLS: {
    default: false,
  },
  disableStats: {
    default: true,
  },
});

const config = window.APP_CONFIG || {
  WS_HOST: window.location.hostname,
  WS_PORT: 6001,
};

if (window.Pusher == null) {
  window.Pusher = Pusher;
}

if (window[props.name] == null) {
  window[props.name] = new Echo({
    broadcaster: "pusher",
    key: props.wskey,
    wsHost: config.WS_HOST,
    wsPort: config.WS_PORT,
    forceTLS: props.forceTLS,
    disableStats: props.disableStats,
  });
}

const server = ref(window[props.name]);

onMounted(() => { });
</script>