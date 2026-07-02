require("./bootstrap");

import { createApp } from "vue";
import App from "./app/App.vue";
import vuetify from "./app/core/vuetify";
import router from "./app/core/route/route";

import "aos/dist/aos.css";
import AOS from "aos";

import "floating-vue/dist/style.css";

import "v-calendar/style.css";

import Breadcrumb from "@/app/core/components/Breadcrumbs.vue";
import ApiWraper from "@/app/core/components/ApiWraper.vue";
import Vue3PersianDatetimePicker from "vue3-persian-datetime-picker";
import ApiCardPaginate from "@/app/core/components/ApiCardPaginate.vue";
import ApiCard from "@/app/core/components/ApiCard.vue";
import ApiLoadingCardPaginate from "@/app/core/components/ApiLoadingCardPaginate.vue";
import ApiWraperLoading from "@/app/core/components/ApiWraperLoading.vue";
import ApiCardNoLoading from "@/app/core/components/ApiCardNoLoading.vue";
import RemoteJsonCall from "@/app/core/components/RemoteJsonCall.vue";
import RemoteFormCall from "@/app/core/components/RemoteFormCall.vue";
import SmartRemoteJsonCall from "@/app/core/components/SmartRemoteJsonCall.vue";
import ConfirmDecorator from "@/app/core/components/ConfirmDecorator.vue";
import SuccessDecorator from "@/app/core/components/SuccessDecorator.vue";
import ScopeWraper from "@/app/core/components/ScopeWraper.vue";
import AppDialog from "@/app/core/components/AppDialog.vue";
import UserWraper from "@/app/core/components/UserInfoWraper.vue";
import DataSelect from "@/app/core/components/DataSelect.vue";
import DataExclude from "@/app/core/components/DataExclude.vue";
import Collection from "@/app/core/components/Collection.vue";
import XRPC from "@/app/core/components/ImmediateRemoteJsonCall.vue";
import ThaiDateTime from "@/app/core/components/ThaiDateTime.vue";
import Thaidate from "@/app/core/components/Thaidate.vue";
import Iterable from "@/app/core/components/Iterable.vue";
import Filterable from "@/app/core/components/Filterable.vue";

import DisplayRule from "@/app/core/components/DisplayRule.vue";
import ControlDisplay from "@/app/core/components/ControlDisplay.vue";
import ActionPolicy from "@/app/core/components/ActionPolicy.vue";
import DataMapper from "@/app/core/components/DataMapper.vue";
import XContainer from "@/app/core/components/Container.vue";
import XValidate from "@/app/core/components/Validate.vue";

import InfoCard from "@/app/v5/widget/Card/InfoCard.vue";
import WS from "@/app/core/components/WS.vue";

import WSPublicListener from "@/app/core/components/WSPublicListener.vue";
import WSPrivateListener from "@/app/core/components/WSPrivateListener.vue";
import WSPublicServer from "@/app/core/components/WSPublicServer.vue";
import WSPrivateServer from "@/app/core/components/WSPrivateServer.vue";
import Proxy from "@/app/core/components/Proxy.vue";

const app = createApp({});

app.component("App", App);

app.component("ws-public-listener", WSPublicListener);
app.component("ws-public-server", WSPublicServer);
app.component("ws-private-server", WSPrivateServer);
app.component("ws-private-listener", WSPrivateListener);
app.component("InfoCard", InfoCard);
app.component("proxy", Proxy);

app.component("DataMapper", DataMapper);
app.component("ActionPolicy", ActionPolicy);
app.component("ControlDisplay", ControlDisplay);
app.component("DisplayRule", DisplayRule);
app.component("Filterable", Filterable);
app.component("Iterable", Iterable);
app.component("ThaiDateTime", ThaiDateTime);
app.component("Thaidate", Thaidate);
app.component("x-rpc", XRPC);
app.component("xrpc", XRPC);
app.component("XValidate", XValidate);
app.component("XContainer", XContainer);
app.component("Collection", Collection);
app.component("DataExclude", DataExclude);
app.component("DataSelect", DataSelect);
app.component("AppDialog", AppDialog);
app.component("ScopeWraper", ScopeWraper);
app.component("SuccessDecorator", SuccessDecorator);
app.component("ConfirmDecorator", ConfirmDecorator);
app.component("rpfc", RemoteFormCall);
app.component("rpc", RemoteJsonCall);
// app.component("xrpc", SmartRemoteJsonCall);
app.component("ApiCardPaginate", ApiCardPaginate);
app.component("ApiCardNoLoading", ApiCardNoLoading);
app.component("ApiWraperLoading", ApiWraperLoading);
app.component("ApiLoadingCardPaginate", ApiLoadingCardPaginate);
app.component("ApiCard", ApiCard);
app.component("Breadcrumb", Breadcrumb);
app.component("ApiWraper", ApiWraper);
app.component("DatePicker", Vue3PersianDatetimePicker);
app.component("UserWraper", UserWraper);
app.use(vuetify);

app.use(router);

app.use(AOS.init());

//app.use(VCalendar, {})

app.mount("#app");
