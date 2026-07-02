<template>
    <slot :user="state.user" :setUser="setUser" :logout="logout" :setToken="setToken"></slot>
</template>

<script setup>
import {state , setUser , logout,setToken} from "@/app/state/user.js";
</script>

<style></style>