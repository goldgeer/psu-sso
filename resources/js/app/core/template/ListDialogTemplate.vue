<template>
    <v-dialog persistent scrollable>
        <template #activator="{ props }">
            <slot name="activator" :props="props"></slot>
        </template>
        <template #default="{ isActive }">
            <api-card-paginate :datasource="datasource" :params="params">
                <template #default="{item}">
                </template>
                <template #card-actions>
                    <slot name="dialog-actions" v-bind="props" :close="() => isActive.value = false">

                    </slot>
                </template>
            </api-card-paginate>

        </template>
    </v-dialog>
</template>
<script setup>
const props = defineProps({
    title: {
        type: String,
        default: "ลงทะเบียน"
    },
    datasource: {
        type: String,
        default: "/"
    },
    params: {
        default: {}
    },

});
</script>