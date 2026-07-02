<template>
    <v-dialog persistent v-model="dialog" scrollable width="500">
        <template #activator>
            <slot :success="success" :errors="errors"></slot>
        </template>
        <v-card>
            <v-toolbar>
                <v-toolbar-title>
                    <slot name="title">
                        {{ type == 'success' ? title : 'ผิดพลาด' }}
                    </slot>
                </v-toolbar-title>

            </v-toolbar>
            <v-card-text v-if="type == 'success'">
                <slot name="success" :item="buffer">
                    เรียบร้อย
                </slot>
            </v-card-text>
            <v-card-text v-if="type == 'errors'">
                <slot name="errors" :item="buffer">
                    ผิดพลาด {{ buffer?.errors }}
                </slot>
            </v-card-text>
            <v-card-actions v-if="type == 'success' && showCardActions == true">
                <slot name="success-actions">
                    <v-spacer></v-spacer>
                    <close-btn @click="closeDialog">{{ confirmText }}</close-btn>
                    <v-spacer></v-spacer>
                </slot>
            </v-card-actions>
            <v-card-actions v-if="type == 'errors' && showCardActions == true">
                <slot name="error-actions">
                    <v-spacer></v-spacer>
                    <close-btn @click="closeDialog">{{ confirmText }}</close-btn>
                    <v-spacer></v-spacer>
                </slot>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script setup>
import { computed, ref } from "vue"

const props = defineProps({
    binding: {
        default: {}
    },
    title: {
        default: 'เรียบร้อย'
    },
    description: {
        default: {}
    },
    confirmText: {
        default: 'ปิด'
    },
    success: {
        default: true
    },
    errors: {
        default: true,
    },
    showCardActions: {
        default: true,
    }
})

const emit = defineEmits(['success', 'errors'])

const dialog = ref(false);
const buffer = ref();
const type = ref()


const success = (data) => {
    if (!props.success) {
        emit("success", data);
        return;
    }
    type.value = "success"
    buffer.value = data;
    dialog.value = true;
}

const errors = (data) => {
    if (!props.errors) {
        emit("errors", data);
        return;
    }
    type.value = "errors"
    buffer.value = data;
    dialog.value = true;
}


const closeDialog = () => {
    dialog.value = false;
    emit(type.value, buffer.value);
}
</script>

<style></style>