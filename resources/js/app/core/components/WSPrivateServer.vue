<template>
  <slot :server="server"></slot>
</template>
  
<script setup>
import Echo from "laravel-echo";
import Pusher from "pusher-js";
import { onMounted, ref } from "vue";
import { tokenStorage } from "@/config.js";

const props = defineProps({
  wskey: { default: "laravel" },
  port: { default: 6001 },
  name: {
    default: "private",
  },
  forceTLS: {
    default: false,
  },
  disableStats: {
    default: true,
  },
  authEndpoint:{
    default :'broadcasting/auth'
  }
});

const token = localStorage.getItem(tokenStorage);


if (window.Pusher == null) {
  window.Pusher = Pusher;
}

if (window[props.name] == null) {
  window[props.name] = new Echo({
    broadcaster: "pusher",
    key: props.wskey,
    wsHost: window.location.hostname,
    wsPort: props.port,
    forceTLS: props.forceTLS,
    disableStats: props.disableStats,
    authEndpoint: props.authEndpoint,
    auth: {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    },
  });
}

const server = ref(window[props.name]);

onMounted(() => {});
</script>