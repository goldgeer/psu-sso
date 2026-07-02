<template>
    <slot :item="message"></slot>
</template>

<script setup>
import Echo from "laravel-echo";
import Pusher from "pusher-js";
import { ref } from "vue";
const props = defineProps({
    wskey:{
        default: 'laravel'
    },
    channel:{
        default: 'chat'
    },
    event:{
        default: ''
    },
    port:{
        default: 6001
    }
});
const message = ref({});
window.Pusher = Pusher;

window.Echo = new Echo({
  broadcaster: "pusher",
  key: props.wskey,
  wsHost: window.location.hostname,
  wsPort: props.port,
  forceTLS: false,
  disableStats: true,
});

window.Echo.channel(props.channel).listen(props.event, (e) => {
  message.value = e;
});
</script>

<style>
</style>