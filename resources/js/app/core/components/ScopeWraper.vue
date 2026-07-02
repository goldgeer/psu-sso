<template>
    <slot :item="tokenData"></slot>
</template>

<script setup>
import { token } from "@/app/core/libs/token.js";
import { onMounted ,ref } from "vue";

const tokenData = ref([]);

onMounted(()=>{
    tokenData.value = token.getScopes();
})

</script>

<style></style>