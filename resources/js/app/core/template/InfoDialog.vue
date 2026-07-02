<template>
    <v-form ref="formRef" v-model="formState" class="d-inline">
        <v-btn v-if="icon" :color="color" :icon="icon" @click="openDialog" :size="size">
        </v-btn>
        <v-btn v-else :color="color" :prepend-icon="prependIcon" @click="openDialog" :size="size" :stacked="stacked"
            :variant="variant">
            <slot></slot>
        </v-btn>
        <v-dialog v-model="dialog" persistent :max-width="width">
            <v-card>
                <v-toolbar>
                    <v-toolbar-title>
                        Dialog
                    </v-toolbar-title>
                </v-toolbar>
                <v-card-text>
                    
                </v-card-text>
                <v-card-actions>
                    <v-spacer></v-spacer>
                   
                    <v-btn @click="closeDialog" prepend-icon="mdi-close" color="btnClose">Close</v-btn>
                    
                </v-card-actions>
            </v-card>
        </v-dialog>
    </v-form>
</template>
  
<script setup>
import { reactive, ref } from "@vue/reactivity";

const props = defineProps({
    item: {
        default: {},
    },
    icon: {
        default: false,
    },
    size: {},
    title: {},
    prependIcon: {},
    color: {
        default: 'primary'
    },
    stacked: {},
    variant: {},
    width: {}
});
const emit = defineEmits(["success", "errors", "loading", "done"]);


const dialog = ref(false);

const openDialog = () => {
    dialog.value = true;
};

const closeDialog = () => {
    dialog.value = false;
};


</script>
  
<style></style>