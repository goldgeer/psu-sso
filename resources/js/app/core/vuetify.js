// Vuetify
import "vuetify/styles";
import { createVuetify } from "vuetify";
import * as components from "vuetify/components";
import * as directives from "vuetify/directives";
import { VDateInput } from "vuetify/labs/VDateInput";
import { VFileUpload } from "vuetify/labs/VFileUpload";
import { VStepperVertical } from "vuetify/labs/VStepperVertical";
import { VMaskInput } from "vuetify/labs/VMaskInput";
import { VPullToRefresh } from "vuetify/labs/VPullToRefresh";
import { VBtn, VSheet } from "vuetify/components";

const defaults = {
    VTextField: {
        color: "primary",
        variant: "outlined",
        density: "compact",
    },
    VDateInput: {
        color: "primary",
        variant: "outlined",
        density: "compact",
    },
    VRadioGroup: {
        color: "primary",
    },
    VTextarea: {
        color: "primary",
        variant: "outlined",
        density: "compact",
    },
    VCombobox: {
        color: "primary",
        variant: "outlined",
        density: "compact",
    },
    VBtn: {
        variant: "elevated",
        color: "primary",
    },
    VChip: {
        variant: "elevated"
    },
    VSelect: {
        variant: "outlined",
        density: "compact",
    },
    VAlert: {
        variant: "outlined",
    },
    VAvatar: {
        variant: "elevated",
        color: "tertiary",
    },
    VCardActions: {
        VBtn: { variant: "elevated" },
    },
    VToolbar: {
        density: "compact",
        VBtn: {
            variant: "elevated",
            color: "primary",
        },
    },
    VCheckbox: {
        color: "primary",
    },
    VDataTable: {
        color: "primary",
        VBtn: { variant: "elevated", color: "primary" },
    },
    VPagination: {
        color: "primary",
    },
    VFileInput: {
        variant: "outlined",
        color: "primary",
        density: "compact",
    },
    VSlider: {
        color: "primary",
    },
    SaveBtn: {
        variant: "elevated",
        prependIcon: "mdi-content-save-check", // Save with confirmation ✔️
        color: "primary", // #6659f7
    },
    ConfirmBtn: {
        variant: "elevated",
        prependIcon: "mdi-check-decagram", // Save with confirmation ✔️
        color: "green", // #6659f7
    },
    RejectBtn: {
        variant: "elevated",
        prependIcon: "mdi-reload-alert", // Save with confirmation ✔️
        color: "red", // #6659f7
    },
    RejectIconBtn: {
        variant: "elevated",
        icon: "mdi-reload-alert", // Save with confirmation ✔️
        color: "red", // #6659f7
    },
    UpdateBtn: {
        variant: "elevated",
        prependIcon: "mdi-pencil-outline", // Edit icon (more common than file-edit)
        color: "secondary",
    },
    NewBtn: {
        variant: "elevated",
        prependIcon: "mdi-file-plus", // New file/document icon
        color: "primary",
    },
    InfoBtn: {
        variant: "elevated",
        prependIcon: "mdi-information-outline", // Clear info icon
        color: "blue-darken-2",
    },
    InfoIconBtn: {
        variant: "elevated",
        icon: "mdi-information-outline", // Clear info icon
        color: "blue-darken-2",
    },
    CloseBtn: {
        variant: "elevated",
        prependIcon: "mdi-close-circle-outline", // Clear close with circle outline
        color: "red-darken-2",
    },
    OpenBtn: {
        variant: "elevated",
        prependIcon: "mdi-open-in-new", // Open externally / new tab icon
        color: "teal-darken-2",
    },
    DeleteBtn: {
        variant: "elevated",
        prependIcon: "mdi-delete-circle-outline", // Delete with circle outline
        color: "red-darken-1",
    },

    DeleteIconBtn: {
        variant: "elevated",
        icon: "mdi-delete-circle-outline",
        color: "red-darken-3",
    },
    UpdateIconBtn: {
        variant: "elevated",
        icon: "mdi-pencil-outline",
        color: "green-darken-2",
    },
    SelectBtn: {
        variant: "elevated",
        prependIcon: "mdi-check-decagram-outline", // Outline version looks cleaner
        color: "purple-darken-2",
    },
    BackBtn: {
        variant: "elevated",
        prependIcon: "mdi-arrow-left-circle", // Outline version looks cleaner
        color: "purple-darken-2",
    },
    FwdBtn: {
        variant: "elevated",
        prependIcon: "mdi-arrow-right-circle", // Outline version looks cleaner
        color: "orange-darken-2",
    },
    ImportBtn: {
        variant: "elevated",
        prependIcon: "mdi-database-import", // More explicit import icon
        color: "tertiary",
    },
    ChangePasswordBtn: {
        variant: "elevated",
        prependIcon: "mdi-key-variant", // More explicit import icon
        color: "quaternary",
    },
    ChangePasswordIconBtn: {
        variant: "elevated",
        icon: "mdi-key-variant", // More explicit import icon
        color: "quaternary",
    },
    SheetSpace: {
        minHeight: 10,
    },
};

const theme = {
    themes: {
        light: {
            dark: false,
            colors: {
                primary: "#033449", // #E53935
                secondary: "#EE7236", // #FFCDD2
                tertiary: "#8B5CF6",
                quaternary: "#4CAF50",
                btnClose: "#E53935",
                btnNext: "#79DAE8",
                btnBack: "#79DAE8",
                btnDelete: "#E53935",
                btnReject: "#E53935",
                btnCheckout: "#E53935",
                success: "#43A047",
            },
        },
    },
};
const vuetify = createVuetify({
    aliases: {
        SaveBtn: VBtn,
        NewBtn: VBtn,
        DeleteBtn: VBtn,
        UpdateBtn: VBtn,
        SelectBtn: VBtn,
        BackBtn: VBtn,
        FwdBtn: VBtn,
        InfoBtn: VBtn,
        InfoIconBtn: VBtn,
        ImportBtn: VBtn,
        CloseBtn: VBtn,
        OpenBtn: VBtn,
        ConfirmBtn: VBtn,
        RejectBtn: VBtn,
        ChangePasswordBtn: VBtn,
        ChangePasswordIconBtn: VBtn,
        RejectIconBtn: VBtn,
        DeleteIconBtn: VBtn,
        UpdateIconBtn: VBtn,
        SheetSpace: VSheet,
    },
    date: {},
    components: {
        ...components,
        VDateInput,
        VFileUpload,
        VStepperVertical,
        VMaskInput,
        VPullToRefresh,
    },
    directives,
    theme,
    defaults,
});

export default vuetify;

// 1st = primary
// 2nd = secondary
// 3rd = tertiary
// 4th = quaternary
// 5th = quinary
// 6th = senary
// 7th = septenary
// 8th = octonary
// 9th = nonary
// 10th = denary
