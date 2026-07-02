<template>
    <slot v-bind="attrs"></slot>
</template>

<script setup>
import { useAttrs } from "vue";

const attrs  = useAttrs();
</script>

<style></style>