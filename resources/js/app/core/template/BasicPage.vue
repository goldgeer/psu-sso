<template>
    <div class="px-2 py-2">
      <Overlay :overlay="loading" />
      
    </div>
  </template>
  
  <script setup>
  import { onMounted, ref } from "vue";
  
  import { get } from "@/app/core/api/api.js";
  import Overlay from "@/app/core/components/Overlay.vue";
  import { useRoute } from "vue-router";
  
  
  const route = useRoute();

  const eventHub =ref()
  
  const props = defineProps({
    items: {
      default: [],
    },
    datasource: {
      default: "/",
    },
    endpoint: {
      default: "/",
    },
  });
  
  const breadcrumbs = [
    {
      title: "หน้าหลัก",
      disabled: false,
      to: "/user/home",
    },
  
    {
      title: "สาขาวิชา",
      disabled: true,
      href: "#",
    },
  ];
  

  </script>
  
  <style>
  </style>