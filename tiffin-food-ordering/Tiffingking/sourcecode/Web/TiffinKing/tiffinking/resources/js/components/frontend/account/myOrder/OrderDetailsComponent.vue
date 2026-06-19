<template>
    <LoadingComponent :props="loading" />
    <section class="container pt-24 max-w-[744px] w-full">
        <router-link :to="{ name: 'frontend.myOrder' }" class="mb-3 inline-flex items-center gap-2 text-primary">
            <i class="lab lab-undo lab-font-size-16 text-base"></i>
            <span class="text-sm font-medium leading-6">{{ $t('label.back_to_orders') }}</span>
        </router-link>
        <div class="row">
            <div class="col-12 sm:col-6">
                <div class="row">
                    <div class="col-12">
                        <div class="rounded-2xl shadow-card bg-white">
                            <div class="p-4 border-b border-black/3">
                                <div class="mb-3">
                                    <div class="flex items-center gap-2 text-sm font-medium">
                                        <p>{{ $t("label.order_id") }}:</p>
                                        <span class="text-[#008BBA]">#{{ order.order_serial_no }}</span>
                                        <p :class="orderStatusClass(order.status)">
                                            {{ enums.orderStatusEnumArray[order.status] }}
                                        </p>
                                    </div>
                                    <span class="text-sm font-light text-black/60">{{ order.order_datetime }}</span>
                                </div>
                                <p class="text-sm font-medium leading-6 mb-3">{{ $t("label.meal_type") }}: </p>
                                <div class="flex flex-wrap gap-2 mb-3">
                                    <span v-for="meal_type in order.meal_types" class="py-0.5 px-2 rounded-full text-[10px] font-medium leading-5
                                    first-letter:capitalize whitespace-nowrap text-[#008BBA] bg-[#E0F8FF]">{{ meal_type.category_name }}</span>
                                </div>
                                <h4 class="text-sm font-medium leading-6 mb-1">{{ $t("label.selected_dates") }}:</h4>
                                <div v-if="order.delivery_dates" class="mb-2"
                                    v-for="(dates, monthYear) in groupedDates(order.delivery_dates)" :key="monthYear">
                                    <p class="text-black/60 mb-1 leading-6">{{ monthYear }}</p>
                                    <div class="flex flex-wrap items-center justify-start gap-2">
                                        <span v-for="date in dates" :key="date" class="date">{{ new Date(date).getDate()
                                        }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center justify-between p-4 gap-3">
                                <div>
                                    <h3 class="text-sm font-medium mb-1">{{ setting.company_name }}</h3>
                                    <div class="flex items-baseline gap-2">
                                        <i class="lab lab-location text-xs text-black/60"></i>
                                        <h5 class="capitalize text-sm font-normal leading-6">{{ setting.company_address
                                        }}</h5>
                                    </div>
                                </div>
                                <div class="flex gap-4">
                                    <router-link :to="{ name: 'frontend.chat' }"
                                        class="w-8 h-8 rounded-full flex items-center justify-center bg-[#FFEDF4]">
                                        <i class="lab lab-messages-2 font-fill-primary lab-font-size-16"></i>
                                    </router-link>
                                    <a :href="'tel:' + setting.company_phone"
                                        class="w-8 h-8 rounded-full flex items-center justify-center bg-[#FFEDF4]">
                                        <i class="lab lab-call-calling font-fill-primary lab-font-size-16"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="rounded-2xl shadow-card bg-white p-4">
                            <h4 class="text-sm font-medium mb-2">{{ $t("label.delivery_info") }}</h4>
                            <div class="flex items-baseline gap-2 mb-2" v-if="orderAddress?.phone">
                                <i class="lab lab-call-calling text-xs text-black/60"></i>
                                <h5 class="capitalize text-sm font-normal leading-6">{{ orderAddress?.country_code
                                    + orderAddress?.phone }}</h5>
                            </div>
                            <div class="flex items-baseline gap-2" v-if="orderAddress?.address">
                                <i class="lab lab-location text-xs text-black/60"></i>
                                <h5 class="capitalize text-sm font-normal leading-6">{{ orderAddress?.name }}, {{
                                    orderAddress?.address }}</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="rounded-2xl shadow-card bg-white p-4 mb-6">
                            <h4 class="text-sm font-medium mb-2">{{ $t("label.payment_info") }}</h4>
                            <ul class="flex flex-col gap-2 mb-6">
                                <li class="flex items-center gap-2"
                                    v-if="parseInt(order.source) === enums.sourceEnum.POS">
                                    <span class="capitalize text-sm leading-6">{{ $t('label.method') }}:</span>
                                    <span class="capitalize text-sm leading-6 text-heading">
                                        {{ enums.posPaymentMethodEnumArray[order.pos_payment_method] }}

                                        <span
                                            v-if="order.pos_payment_method !== enums.posPaymentMethodEnum.CASH && order.pos_payment_note">
                                            ({{ order.pos_payment_note }})</span>
                                    </span>
                                </li>
                                <li class="flex items-center gap-2" v-else>
                                    <span class="capitalize text-sm leading-6">{{ $t('label.method') }}:</span>
                                    <span v-if="order.transaction" class="capitalize text-sm leading-6 text-heading">
                                        {{ order.transaction.payment_method }} ({{ order.transaction.transaction_no }})
                                    </span>
                                    <span v-else class="capitalize text-sm leading-6 text-heading">
                                        {{ enums.paymentTypeEnumArray[order.payment_method] }}
                                    </span>
                                </li>

                                <li class="flex items-center gap-2">
                                    <span class="capitalize text-sm leading-6">{{ $t("label.status") }}:</span>
                                    <span class="capitalize text-sm leading-6"
                                        :class="enums.paymentStatusEnum.PAID === order.payment_status ? 'text-green-600' : 'text-[#FB4E4E]'">
                                        {{ enums.paymentStatusEnumArray[order.payment_status] }}
                                    </span>
                                </li>
                            </ul>
                            <a :href="'/payment/' + order.id + '/pay'"
                                v-if="setting.site_online_payment_gateway === enums.activityEnum.ENABLE && order.transaction === null && order.payment_status === enums.paymentStatusEnum.UNPAID && order.status !== enums.orderStatusEnum.CANCELED"
                                class="block w-full text-center rounded-3xl capitalize font-medium leading-6 py-3 text-white bg-primary">
                                {{ $t('button.pay_now') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 sm:col-6 mb-20">
                <div class="rounded-2xl shadow-card bg-white">
                    <div class="p-4 border-b">
                        <h3 class="capitalize font-medium mb-3">{{ $t('label.order_details') }}</h3>
                        <div class="pl-3">
                            <div class="mb-3 pb-3 border-b last:mb-0 last:pb-0 last:border-b-0 border-gray-2"
                                v-if="orderItems.length > 0" v-for="item in orderItems" :key="item">
                                <div class="flex items-start gap-3 relative">
                                    <h3
                                        class="absolute top-7 ltr:-left-3 rtl:-right-3 text-sm w-[26px] h-[26px] leading-[26px] text-center rounded-full text-white bg-black">
                                        {{ item.quantity }}
                                    </h3>
                                    <img class="w-20 h-20 rounded-lg flex-shrink-0" :src="item.item_image"
                                        alt="thumbnail">
                                    <div class="w-full">
                                        <p
                                            class="w-fit text-[10px] font-medium leading-5 px-2 rounded-full text-[#008BBA] bg-[#E0F8FF]">
                                            {{ item.category_name }}</p>
                                        <p class="text-sm font-medium capitalize transition text-heading">
                                            {{ item.item_name }}
                                        </p>

                                        <p v-if="item.item_variations && item.item_variations.length > 0"
                                            class="capitalize text-xs mb-1.5 text-black/60">
                                            <span v-for="(variation, index) in item.item_variations" :key="variation">
                                                <span class="capitalize text-xs w-fit">
                                                    {{ variation.variation_name }}:&nbsp;
                                                </span>
                                                <span class="text-xs">
                                                    {{ variation.name }}
                                                </span>
                                                <span v-if="index + 1 < Object.keys(item.item_variations).length">,
                                                    &nbsp;</span>
                                            </span>
                                        </p>

                                        <h4 class="text-xs font-semibold">{{ item.total_currency_price }}</h4>
                                    </div>
                                </div>
                                <ul class="flex flex-col gap-1.5 mt-2">
                                    <li class="flex gap-1" v-if="item.instruction">
                                        <h3 class="capitalize text-xs w-fit whitespace-nowrap">
                                            {{ $t('label.instruction') }}:</h3>
                                        <p class="text-xs">{{ item.instruction }}</p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="rounded-xl mb-6 border border-[#EFF0F6]">
                            <ul class="flex flex-col gap-2 p-3 border-b border-dashed border-[#EFF0F6]">
                                <li class="flex items-center justify-between text-heading">
                                    <span class="text-sm leading-6 capitalize">{{ $t("label.cart_total") }}</span>
                                    <span class="text-sm leading-6 capitalize">{{ order.cart_total_currency_price
                                    }}</span>
                                </li>
                                <li class="flex items-center justify-between text-heading">
                                    <span class="text-sm leading-6 capitalize">{{ $t("label.no_of_days") }}</span>
                                    <span class="text-sm leading-6 capitalize">{{ order.number_of_days }}</span>
                                </li>
                            </ul>
                            <ul class="flex flex-col gap-2 p-3 border-b border-dashed border-[#EFF0F6]">
                                <li class="flex items-center justify-between text-heading">
                                    <span class="text-sm leading-6 capitalize">{{ $t("label.subtotal") }}</span>
                                    <span class="text-sm leading-6 capitalize">{{ order.subtotal_currency_price
                                    }}</span>
                                </li>
                                <li class="flex items-center justify-between text-heading">
                                    <span class="text-sm leading-6 capitalize">{{ $t("label.tax") }}</span>
                                    <span class="text-sm leading-6 capitalize">{{ order.total_tax_currency_price
                                        }}</span>
                                </li>
                                <li class="flex items-center justify-between text-heading">
                                    <span class="text-sm leading-6 capitalize">{{ $t("label.delivery_charge") }}</span>
                                    <span class="text-sm leading-6 capitalize font-medium text-[#1AB759]"> {{
                                        order.delivery_charge_currency_price }}</span>
                                </li>
                            </ul>
                            <div class="flex items-center justify-between p-3">
                                <h4 class="text-sm leading-6 font-semibold capitalize">{{ $t("label.total") }}
                                </h4>
                                <h5 class="text-sm leading-6 font-semibold capitalize"> {{ order.total_currency_price }}
                                </h5>
                            </div>
                        </div>
                        <button v-if="order.status === enums.orderStatusEnum.PENDING"
                            @click="changeStatus(enums.orderStatusEnum.CANCELED)"
                            class="w-full rounded-3xl capitalize font-medium leading-6 py-3 text-white bg-[#FF3E44]">
                            {{ $t('label.cancel_order') }}
                        </button>

                        <FrontendOrderReceiptComponent :order="order" :orderItems="orderItems" :orderUser="orderUser"
                            :orderAddress="orderAddress" v-else />
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script>

import LoadingComponent from "../../../admin/components/LoadingComponent.vue";
import alertService from "../../../../services/alertService";
import appService from "../../../../services/appService";
import orderStatusEnum from "../../../../enums/modules/orderStatusEnum";
import orderTypeEnum from "../../../../enums/modules/orderTypeEnum";
import paymentStatusEnum from "../../../../enums/modules/paymentStatusEnum";
import paymentTypeEnum from "../../../../enums/modules/paymentTypeEnum";
import FrontendOrderReceiptComponent from "./FrontendOrderReceiptComponent.vue";
import activityEnum from "../../../../enums/modules/activityEnum";
import sourceEnum from "../../../../enums/modules/sourceEnum";
import posPaymentMethodEnum from "../../../../enums/modules/posPaymentMethodEnum";
import { useFrontendSettingStore } from "../../../../stores/frontend/frontendSetting";
import { useFrontendOrderStore } from "../../../../stores/frontend/frontendOrder";
import { useFrontendEditProfileStore } from "../../../../stores/frontend/frontendEditProfile";
import { useAuthStore } from "../../../../stores/auth";

export default {
    name: "OrderDetailsComponent",
    components: { LoadingComponent, FrontendOrderReceiptComponent },
    data() {
        return {
            loading: {
                isActive: false,
            },
            enums: {
                activityEnum: activityEnum,
                orderStatusEnum: orderStatusEnum,
                orderTypeEnum: orderTypeEnum,
                paymentStatusEnum: paymentStatusEnum,
                paymentTypeEnum: paymentTypeEnum,
                sourceEnum: sourceEnum,
                posPaymentMethodEnum: posPaymentMethodEnum,
                orderStatusEnumArray: {
                    [orderStatusEnum.PENDING]: this.$t("label.pending"),
                    [orderStatusEnum.ACCEPT]: this.$t("label.accept"),
                    [orderStatusEnum.OUT_FOR_DELIVERY]: this.$t("label.out_for_delivery"),
                    [orderStatusEnum.DELIVERED]: this.$t("label.delivered"),
                    [orderStatusEnum.CANCELED]: this.$t("label.canceled"),
                    [orderStatusEnum.REJECTED]: this.$t("label.rejected"),
                },
                orderTypeEnumArray: {
                    [orderTypeEnum.DELIVERY]: this.$t("label.delivery"),
                    [orderTypeEnum.TAKEAWAY]: this.$t("label.takeaway")
                },
                paymentStatusEnumArray: {
                    [paymentStatusEnum.PAID]: this.$t("label.paid"),
                    [paymentStatusEnum.UNPAID]: this.$t("label.unpaid")
                },
                paymentTypeEnumArray: {
                    [paymentTypeEnum.CASH_ON_DELIVERY]: this.$t("label.cash_on_delivery")
                },
                posPaymentMethodEnumArray: {
                    [posPaymentMethodEnum.CASH]: this.$t("label.cash"),
                    [posPaymentMethodEnum.CARD]: this.$t("label.card"),
                    [posPaymentMethodEnum.MOBILE_BANKING]: this.$t("label.mobile_banking"),
                    [posPaymentMethodEnum.OTHER]: this.$t("label.other"),
                },
            },
            activeOrder: {},
            frontendSettingStore: useFrontendSettingStore(),
            frontendOrderStore: useFrontendOrderStore(),
            frontendEditProfileStore: useFrontendEditProfileStore(),
            authStore: useAuthStore(),
        };
    },
    computed: {
        setting: function () {
            return this.frontendSettingStore.lists;
        },
        order: function () {
            return this.frontendOrderStore.show;
        },
        orderItems: function () {
            return this.frontendOrderStore.orderItems;
        },
        orderUser: function () {
            return this.frontendOrderStore.orderUser;
        },
        orderAddress: function () {
            return this.frontendOrderStore.orderAddress;
        }
    },
    mounted() {
        this.loading.isActive = true;
        if (this.$route.params.id) {
            this.loading.isActive = true;
            this.frontendOrderStore.fetchShow(this.$route.params.id).then(res => {
                this.loading.isActive = false;
            }).catch((error) => {
                this.loading.isActive = false;
            });
        }
    },
    methods: {
        orderStatusClass: function (status) {
            return appService.orderStatusClass(status);
        },
        groupedDates: function (orderDates) {
            return appService.groupedDates(orderDates);
        },
        changeStatus: function (status) {
            appService.cancelOrder().then((res) => {
                try {
                    this.loading.isActive = true;
                    this.frontendOrderStore.changeStatus({
                        id: this.$route.params.id,
                        status: status,
                    }).then((res) => {
                        this.loading.isActive = false;
                        alertService.successFlip(
                            1,
                            this.$t("label.status")
                        );
                        this.frontendEditProfileStore.fetchProfile().then((res) => {
                            this.authStore.updateAuthInfo(res.data.data).then(res => {
                                this.loading.isActive = false;
                            }).catch((err) => {
                                this.loading.isActive = false;
                            });
                        });
                    }).catch((err) => {
                        this.loading.isActive = false;
                        alertService.error(err.response.data.message);
                    });
                } catch (err) {
                    this.loading.isActive = false;
                    alertService.error(err.response.data.message);
                }
            }).catch((err) => {
                this.loading.isActive = false;
            });
        },
    }
}
</script>
