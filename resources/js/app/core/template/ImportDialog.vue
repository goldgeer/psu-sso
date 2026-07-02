<template>
  <v-form ref="formRef" v-model="formState" class="d-inline">
    <v-btn
      v-if="icon"
      :color="color"
      :icon="icon"
      @click="openDialog"
      :size="size"
    >
    </v-btn>
    <v-btn
      v-else
      :color="color"
      :prepend-icon="prependIcon"
      @click="openDialog"
      :size="size"
      :stacked="stacked"
      :variant="variant"
    >
      <slot></slot>
    </v-btn>
    <v-dialog v-model="dialog" persistent :max-width="width" scrollable>
      <v-card>
        <v-toolbar>
          <v-toolbar-title>Import </v-toolbar-title>
        </v-toolbar>
        <v-card-text>
          <v-data-table
            :loading="loading"
            :items="activities"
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
        <v-card-actions>
          <v-spacer></v-spacer>

          <v-btn @click="closeDialog" color="btnClose">ปิด</v-btn>
          <ApiPostBtn
            :url="endpoint"
            :disabled="formState == false || !formState"
            :item="{ ids: selectedItem }"
            @success="onSuccess"
            @errors="onErrors"
          >
            <template #btn> นำเข้า </template>
          </ApiPostBtn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </v-form>
</template>

<script setup>
import { reactive, ref } from "@vue/reactivity";
import { watch, watchEffect } from "@vue/runtime-core";
import { get } from "@/app/core/api/api.js";
import ApiPostBtn from "@/app/core/components/ApiPostBtn.vue";

const props = defineProps({
  item: {
    default: {},
  },
  endpoint: {
    default: "api/v1/academic/public/sci-activity/list",
  },
  datasource: {
    default: "api/v1/academic/public/sci-activity/list",
  },
  width: {
    default: 1100,
  },
  icon: {
    default: false,
  },
  size: {},
  title: {},
  prependIcon: {},
  color: {
    default: "primary",
  },
  stacked: {},
});
const emit = defineEmits(["success", "errors", "loading", "done"]);

const dialog = ref(false);
const selectedItem = ref([]);
const loading = ref(false);

const activities = ref([]);
const meta = ref({});
const page = ref(1);
const searchText = ref();

const formState = ref(false);
const form = reactive({
  data: {},
  errors: {},
});

const fields = [];

const headers = [
  { title: "เลื่อก", align: "", key: "select" },
  { title: "ดำเนินการ", align: "", key: "actions" },
];

const openDialog = async () => {
  page.value = 1;
  searchText.value = null;
  selectedItem.value = [];
  loadData();
  dialog.value = true;
};

const closeDialog = () => {
  dialog.value = false;
};

const onSuccess = (data = {}) => {
  closeDialog();
  emit("success", data);
};
const onErrors = ({ errors = {}, code } = {}) => {
  if (code == 400) {
    item.errors = errors;
  }
};

const clearSearch = () => {
  page.value = 1;
  searchText.value = null;
};

const loadData = async (loadPage = 1) => {
  loading.value = true;
  let params = {
    page: loadPage,
    search: searchText.value,
  };
  let url = props.datasource;

  ({ data: activities.value, meta: meta.value } = {} = await get(url, params));
  loading.value = false;
};

fields.forEach((e) => {
  watch(
    () => eval("item.formData." + e),
    (val) => {
      item.errors[e] = "";
    }
  );
});

watch(
  () => page.value,
  () => {
    loadData(page.value);
  }
);
</script>

<style>
</style>