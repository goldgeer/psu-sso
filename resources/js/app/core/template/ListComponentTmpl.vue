<template>
  <div>
    <v-card>
      <v-toolbar>
        <v-toolbar-title> Title </v-toolbar-title>
        <v-spacer></v-spacer>
        <v-btn size="small" icon="mdi-plus-circle"></v-btn>
      </v-toolbar>
      <v-card-text>
        <v-data-table
          :loading="loading"
          :items="items"
          :headers="headers"
          :hide-default-footer="true"
        >
          <template #top>
            <div class="d-flex justify-center">
              <v-sheet min-width="500">
                <v-text-field
                  label="ค้นหา"
                  v-model="searchText"
                  clearable
                  @click:clear="clearSearch()"
                ></v-text-field>
              </v-sheet>

              <v-btn
                :loading="loading"
                height="43"
                :disabled="searchText == null || searchText == ''"
                @click="loadData()"
                class="mx-1"
                >ค้นหา</v-btn
              >
            </div>
          </template>
          <template #item.select="{ item }">
            <v-checkbox
              v-model="selectedItem"
              :value="item.id"
            ></v-checkbox>
          </template>
          <template #bottom>
            <v-divider></v-divider>
            <div class="text-center">
              <v-pagination
                v-model="page"
                :length="meta.last_page"
                rounded="circle"
                :total-visible="7"
              ></v-pagination>
            </div>
          </template>
        </v-data-table>
      </v-card-text>
    </v-card>
  </div>
</template>

<script setup>
import { onMounted, ref } from "vue";

import { get } from "@/app/core/api/api.js";
import Overlay from "@/app/core/components/Overlay.vue";
import { useRoute } from "vue-router";

let users = ref([]);
let overlay = ref(false);
const route = useRoute();

const selectedItem = ref([]);
const loading = ref(false);

const meta = ref({});
const page = ref(1);
const searchText = ref();

const props = defineProps({
  modelValue: {
    default: [],
  },
  items: {
    default: [],
  },
  datasource: {
    default: "/", //:datasource="/xx/xx/xxx?=route.params.some_id"
  },
  endpoint: {
    default: "/",
  },
});

const headers = [
  { title: "เลื่อก", align: "", key: "select" },
  { title: "ดำเนินการ", align: "", key: "actions" },
];

const emit = defineEmits([
  "success",
  "errors",
  "loading",
  "loaded",
  "done",
  "update:modelValue",
]);

const onSuccess = (data = {}) => {
  emit("success", data);
};

const onErrors = ({ errors = {}, code } = {}) => {
  emit("errors", errors);
};

const clearSearch = () => {
  searchText.value = null;
  boot();
};

const boot = async () => {
  let params = {
    id: props.item.id,
    search: searchText.value,
  };
  const url = "api/v1/public/user/list";
  loading.value = true;
  emit('loading')
  ({ data: users.value } = await get(url, params));
  loading.value = false;
  emit('loaded')

};

onMounted(() => {
  boot();
});
</script>

<style>
</style>