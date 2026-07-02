<template>
    <v-dialog persistent scrollable>
        <template #activator="{ props }">
            <slot name="activator" :props="props"></slot>
        </template>
        <template #default="{ isActive }">
            <FormTemplate :item="item" :title="title">
                <template #card-actions="props">
                    <slot name="dialog-actions" v-bind="props" :close="()=> isActive.value = false">
                        
                    </slot>
                </template>
            </FormTemplate>
        </template>
    </v-dialog>
</template>
<script setup>
import FormTemplate from "@/app/core/template/FormTemplate.vue";
const props = defineProps({
    title: {
        type: String,
        default: "ลงทะเบียน"
    },
    endpoint: {
        type: String,
        default: "api/v1/command/public/user/create"
    },
    item: {
        default: {}
    },
    
});
</script>