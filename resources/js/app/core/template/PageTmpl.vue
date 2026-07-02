<template>
  <div class="px-2 py-2">
    <Overlay :overlay="loading" />
    <v-card>
      <v-toolbar>
        <v-toolbar-title> Title </v-toolbar-title>
        <v-spacer></v-spacer>
        <v-btn size="small" icon="mdi-plus-circle"></v-btn>
      </v-toolbar>
      <v-card-text>
        <v-row>
          <v-col v-for="user in users" :key="user.id">
            <v-card>
              <v-card-text>
                {{ user }}
              </v-card-text>
            </v-card>
          </v-col>
        </v-row>
      </v-card-text>
    </v-card>
  </div>
</template>

<script setup>
import { onMounted, ref } from "vue";

import { get } from "@/app/core/api/api.js";
import Overlay from "@/app/core/components/Overlay.vue";
import { useRoute } from "vue-router";


const route = useRoute();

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



const users = ref([]);
const loading = ref(false);

const boot = async () => {
  let params = {};
  const url = "api/v1/public/user/list";
  loading.value = true;
  ({ data: users.value } = await get(url, params));
  loading.value = false;
};

onMounted(() => {
  boot();
});
</script>

<style>
</style>