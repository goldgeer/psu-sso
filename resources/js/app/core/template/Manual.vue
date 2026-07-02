<template>
  <div>
    <api-card-paginate datasource="XXXXXXXXXXX" title="XXXXXXXXXXXXXXXXXX">
      <template #title-actions="{ reload: boot }">
        XXXXXXXXXXXXXXXXXX
      </template>
      <template #default="{ item: items = [], reload: boot }">
        <v-data-table :items="items" :items-perpage="-1" :headers="headers">
          <template #bottom></template>
          <template #item.actions="{ item }"> </template>
        </v-data-table>
      </template>
    </api-card-paginate>

    // Dialog

    <app-dialog width="1100">
      <template #activator="{ props }">
        <open-btn v-bind="props">เพิ่ม</open-btn>
      </template>
      <template #default="{ close }">
        <Form title="XXXXXXXXXX">
          <template #card-actions="{ item: formData, setError, formState }">
            <v-spacer></v-spacer>
            XXXXXXXXXXXXXXXXXX
          </template>
        </Form>
      </template>
    </app-dialog>

    // success

    <success-decorator
      width="500"
      @success="
        () => {
          boot();
          close();
        }
      "
      v-slot="{ success }"
    >
      <rpfc
        :disabled="!formState"
        @success="success"
        @errors="setError"
        endpoint="XXXXXXXXXXXXX"
        :item="formData"
        v-slot="{ props }"
      >
        <save-btn v-bind="props">บันทึก</save-btn>
        <close-btn @click="close()">ปิด</close-btn>
      </rpfc>
    </success-decorator>

    //Confirm

    <success-decorator
      width="500"
      @success="boot()"
      v-slot="{ success, errors }"
    >
      <rpc
        @success="success"
        @errors="errors"
        endpoint="XXXXXXXXXXXXX"
        :item="{ id: item.id }"
        v-slot="{ props }"
      >
        <confirm-decorator
          width="500"
          :binding="props"
          title="XXXXXXXXXXXX"
          v-slot="{ props }"
        >
          <delete-btn class="mx-1" v-bind="props">ลบ</delete-btn>
        </confirm-decorator>
      </rpc>
    </success-decorator>

    <collection
      justify="center"
      cols="12"
      md="3"
      :item="items"
      v-slot="{ item }"
    >
      <v-card>
        <v-card-text>
          {{ item }}
        </v-card-text>
      </v-card>
    </collection>


    // api-wrapper 

    <api-wraper
      datasource="XXXXXX"
      :params="{
        id: route.params.id,
        load: [],
      }"
      v-slot="{ item : model = {} , reload: boot }"
    ></api-wraper>


    // Api-card no loading 
    <api-card-no-loading
      title="XXXXX"
      datasource="XXXXX"
      :params="{ id: route.params.id, load: ['center'] }"
    >
      <template #default="{item: XXX = [] , reload: boot}"></template>
  </api-card-no-loading>
  </div>
</template>

<script setup>
</script>

<style>
</style>



//  page
<template>
  <x-container v-slot="{route}"></x-container>
</template>

<script setup>

</script>

<style>

</style>