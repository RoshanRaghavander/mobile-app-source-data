<template>
    <LoadingComponent :props="loading" />
    <div class="col-12">
        <div class="row">
            <div class="col-12">
                <div class="db-card p-4">
                    <div class="flex flex-wrap gap-y-5 items-end justify-between">
                        <div>
                            <div class="flex flex-wrap items-start gap-y-2 gap-x-6 mb-5">
                                <p class="text-2xl font-medium">{{ $t('label.order_id') }}:
                                    <span class="text-heading">
                                        #{{ order.order_serial_no }}
                                    </span>
                                </p>
                                <div class="flex items-center gap-2 mt-1.5">
                                    <span
                                        :class="'text-xs capitalize h-5 leading-5 px-2 rounded-3xl text-[#FB4E4E] bg-[#FFDADA]' + statusClass(order.payment_status)">
                                        {{ paymentStatusEnumArray[order.payment_status] }}
                                    </span>
                                    <span
                                        :class="'text-xs capitalize px-2 rounded-3xl ' + orderStatusClass(order.status)">
                                        {{ order.status_name }}
                                    </span>
                                </div>
                            </div>
                            <ul class="flex flex-col gap-2">
                                <li class="flex items-center gap-2">
                                    <i class="lab lab-calendar-line lab-font-size-16"></i>
                                    <span class="text-xs">{{ order.order_datetime }}</span>
                                </li>
                                <li class="text-xs" v-if="parseInt(order.source) === enums.sourceEnum.POS">
                                    {{ $t('label.payment_type') }}:

                                    <span class="text-heading">
                                        {{ posPaymentMethodEnumArray[order.pos_payment_method] }}

                                        <span
                                            v-if="order.pos_payment_method !== enums.posPaymentMethodEnum.CASH && order.pos_payment_note">
                                            ({{ order.pos_payment_note }})</span>
                                    </span>

                                </li>
                                <li class="text-xs" v-else>
                                    {{ $t('label.payment_type') }}:
                                    <span class="text-heading" v-if="order.transaction">
                                        {{ order.transaction.payment_method }}
                                    </span>
                                    <span v-else class="text-heading">
                                        {{ paymentTypeEnumArray[order.payment_method] }}
                                    </span>
                                </li>
                                <li class="text-xs">
                                    {{ $t('label.meal_type') }}:
                                    <span
                                        class="py-0.5 px-2 rounded-full text-[10px] font-medium leading-5 first-letter:capitalize whitespace-nowrap text-[#008BBA] bg-[#E0F8FF]">{{
                                            order.category_name }}</span>
                                </li>
                                <li class="text-xs">
                                    {{ $t('label.delivery_date') }}: {{ order.delivery_date }}
                                </li>
                                <li class="text-xs"
                                    v-if="order?.delivery_boy?.name || order?.order_history?.delivery_boy_name">
                                    {{ $t('label.delivery_boy') }}: {{ order?.order_history?.delivery_boy_name ?
                                        order?.order_history?.delivery_boy_name : order?.delivery_boy?.name }}
                                </li>
                            </ul>
                        </div>

                        <div class="flex flex-wrap gap-3"
                            v-if="order.status !== enums.orderStatusEnum.REJECTED && order.status !== enums.orderStatusEnum.CANCELED">
                            <div class="dropdown-group" v-if="order.delivery_boy_id">
                                <button
                                    class="min-w-[162px] flex items-center justify-start text-sm capitalize appearance-none pl-2 h-[38px] rounded border border-primary bg-white text-primary dropdown-btn">
                                    <span class="flex-1 text-start">{{ order?.delivery_boy?.id ||
                                        order?.order_history?.delivery_boy_id ? order?.order_history?.delivery_boy_id ?
                                        order?.order_history?.delivery_boy_name : order?.delivery_boy?.name :
                                        $t('label.select_delivery_boy') }}
                                    </span>
                                    <i class="lab lab-arrow-down-2 lab-font-size-17 mx-1"></i>
                                </button>
                                <ul
                                    class="p-2 rounded-lg shadow-xl absolute top-10 ltr:right-0 rtl:left-0 z-10 bg-white transition-all duration-300 origin-top scale-y-0 dropdown-list w-full">
                                    <li class="active flex items-center gap-2 py-1 px-2.5 rounded-md cursor-pointer hover:bg-gray-100"
                                        v-for="deliveryBoy in deliveryBoys" :key="deliveryBoy.id"
                                        @click="selectDeliveryBoy(deliveryBoy.id)">
                                        <span class="text-heading capitalize text-sm"
                                            :class="order?.order_history?.delivery_boy_id ? (order?.order_history?.delivery_boy_id === deliveryBoy.id ? 'text-primary' : '') : (order?.delivery_boy?.id ? (order?.delivery_boy?.id === deliveryBoy.id ? 'text-primary' : '') : '')">{{
                                                deliveryBoy.name
                                            }}</span>

                                    </li>
                                </ul>
                            </div>
                            <div class="dropdown-group" v-if="order.delivery_boy_id">
                                <button
                                    class="min-w-[150px] flex items-center justify-start text-sm capitalize appearance-none pl-2 h-[38px] rounded border border-primary bg-white text-primary dropdown-btn">
                                    <span class="flex-1 text-start">{{ order?.status ?
                                        order?.status_name :
                                        $t('label.select_status') }}</span>
                                    <i class="lab lab-arrow-down-2 lab-font-size-17 mx-1"></i>
                                </button>
                                <ul
                                    class="p-2 rounded-lg shadow-xl absolute top-10 ltr:right-0 rtl:left-0 z-10 bg-white transition-all duration-300 origin-top scale-y-0 dropdown-list w-full">
                                    <li class="active flex items-center gap-2 py-1 px-2.5 rounded-md cursor-pointer hover:bg-gray-100"
                                        v-for="status in orderStatusObject" :key="status.value"
                                        @click="changeStatus(status.value)">
                                        <span class="text-heading capitalize text-sm"
                                            :class="order?.status === status.value ? 'text-primary' : ''">{{
                                                status.name
                                            }}</span>

                                    </li>
                                </ul>
                            </div>
                            <TodayTomorrowOrderReceiptComponent :order="order" :orderItems="orderItems"
                                :orderUser="orderUser" :orderAddress="orderAddress" />
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 sm:col-6">
                <div class="row">
                    <div class="col-12">
                        <div class="db-card">
                            <div class="db-card-header">
                                <h3 class="db-card-title">{{ $t('label.order_details') }}</h3>
                            </div>
                            <div class="db-card-body">
                                <div class="pl-3">
                                    <div class="mb-3 pb-3 border-b last:mb-0 last:pb-0 last:border-b-0 border-gray-2"
                                        v-if="orderItems.length > 0" v-for="item in orderItems" :key="item">
                                        <div class="flex items-center gap-3 relative">
                                            <h3
                                                class="absolute top-5 -left-3 text-sm w-[26px] h-[26px] leading-[26px] text-center rounded-full text-white bg-heading">
                                                {{ item.quantity }}</h3>
                                            <img class="w-16 h-16 rounded-lg flex-shrink-0" :src="item.item_image"
                                                alt="thumbnail">

                                            <div class="w-full">
                                                <p
                                                    class="w-fit text-[10px] font-medium leading-5 px-2 rounded-full text-[#008BBA] bg-[#E0F8FF]">
                                                    {{ item.category_name }}</p>
                                                <p
                                                    class="text-sm font-medium capitalize transition text-heading hover:underline">
                                                    {{ item.item_name }}
                                                </p>
                                                <p v-if="item.item_variations.length !== 0"
                                                    class="capitalize text-xs mb-1.5">
                                                    <span v-for="(variation, index) in item.item_variations">
                                                        {{ variation.variation_name }}: {{ variation.name }}<span
                                                            v-if="index + 1 < item.item_variations.length">,&nbsp;</span>
                                                    </span>
                                                </p>
                                                <h3 class="text-xs font-semibold">{{ item.total_currency_price }}</h3>

                                            </div>
                                        </div>

                                        <ul v-if="item.instruction !== ''" class="flex flex-col gap-1.5 mt-2">
                                            <li class="flex gap-1" v-if="item.instruction !== ''">
                                                <h3 class="capitalize text-xs w-fit whitespace-nowrap">{{
                                                    $t('label.instruction')
                                                }}:</h3>
                                                <p class="text-xs">{{ item.instruction }}</p>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12" v-if="order.status === enums.orderStatusEnum.REJECTED">
                        <div class="db-card">
                            <div class="db-card-header">
                                <h3 class="db-card-title">{{ $t('label.reason') }}</h3>
                            </div>
                            <div class="db-card-body">
                                <p>{{ order.reason }}</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="col-12 sm:col-6">
                <div class="row">
                    <div class="col-12">
                        <div class="db-card p-1">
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
                    </div>
                    <div class="col-12">
                        <div class="db-card">
                            <div class="db-card-header">
                                <h3 class="db-card-title">{{ $t('label.delivery_information') }}</h3>
                            </div>
                            <div class="db-card-body">
                                <div class="flex items-center gap-3 mb-4">
                                    <img class="w-8 rounded-full" :src="orderUser.image" alt="avatar">
                                    <h4 class="font-semibold text-sm capitalize text-[#374151]">
                                        {{ textShortener(orderUser.name, 20) }}
                                    </h4>
                                </div>
                                <ul class="flex flex-col gap-3 py-4 border-[#EFF0F6]"
                                    :class="order.order_type === enums.orderTypeEnum.DELIVERY ? 'mb-4 border-y' : 'border-t'">
                                    <li class="flex items-center gap-2.5">
                                        <i class="lab lab-mail lab-font-size-14"></i>
                                        <span class="text-xs">{{ orderUser.email }}</span>
                                    </li>
                                    <li class="flex items-center gap-2.5" v-if="orderUser.phone">
                                        <i class="lab lab-call-calling-linear lab-font-size-14"></i>
                                        <span dir="ltr" class="text-xs">{{ orderAddress.country_code + '' +
                                            orderAddress.phone
                                        }}</span>
                                    </li>
                                </ul>
                                <div v-if="order.order_type === enums.orderTypeEnum.DELIVERY"
                                    class="flex items-start gap-3">
                                    <i class="lab lab-location lab-font-size-20 leading-6 font-fill-black"></i>
                                    <span class="text-sm w-full max-w-[200px] leading-6 text-[#374151]">
                                        {{ orderAddress.name
                                        }}, {{
                                            orderAddress.address }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


</template>

<script>
import LoadingComponent from "../../components/LoadingComponent.vue";
import appService from "../../../../services/appService";
import paymentStatusEnum from "../../../../enums/modules/paymentStatusEnum";
import orderStatusEnum from "../../../../enums/modules/orderStatusEnum";
import statusEnum from "../../../../enums/modules/statusEnum";
import paymentTypeEnum from "../../../../enums/modules/paymentTypeEnum";
import orderTypeEnum from "../../../../enums/modules/orderTypeEnum";
import sourceEnum from "../../../../enums/modules/sourceEnum";
import posPaymentMethodEnum from "../../../../enums/modules/posPaymentMethodEnum";
import alertService from "../../../../services/alertService";
import { useTodayOrderStore } from "../../../../stores/todayOrder";
import TodayTomorrowOrderReceiptComponent from "../TodayTomorrowOrderReceiptComponent.vue";
import { useDeliveryBoyStore } from "../../../../stores/deliveryBoy";

export default {
    name: "TodayOrderShowComponent",
    components: {
        TodayTomorrowOrderReceiptComponent,
        LoadingComponent
    },
    data() {
        return {
            loading: {
                isActive: false
            },
            payment_status: null,
            delivery_boy: null,
            order_status: null,
            enums: {
                paymentStatusEnum: paymentStatusEnum,
                orderStatusEnum: orderStatusEnum,
                paymentTypeEnum: paymentTypeEnum,
                orderTypeEnum: orderTypeEnum,
                sourceEnum: sourceEnum,
                posPaymentMethodEnum: posPaymentMethodEnum,

            },
            todayOrderStore: useTodayOrderStore(),
            deliveryBoyStore: useDeliveryBoyStore(),
        }
    },
    computed: {
        order: function () {
            return this.todayOrderStore.show;
        },
        orderItems: function () {
            return this.todayOrderStore.orderItems;
        },
        orderUser: function () {
            return this.todayOrderStore.orderUser;
        },
        deliveryBoys: function () {
            return this.deliveryBoyStore.lists;
        },
        orderAddress: function () {
            return this.todayOrderStore.orderAddress;
        },
        orderStatusObject: function () {
            return [
                { name: this.$t("label.accept"), value: orderStatusEnum.ACCEPT },
                { name: this.$t("label.out_for_delivery"), value: orderStatusEnum.OUT_FOR_DELIVERY },
                { name: this.$t("label.delivered"), value: orderStatusEnum.DELIVERED },
                { name: this.$t("label.returned"), value: orderStatusEnum.RETURNED },
            ];
        },
        orderStatusEnumArray: function () {
            return {
                [orderStatusEnum.PENDING]: this.$t("label.pending"),
                [orderStatusEnum.ACCEPT]: this.$t("label.accept"),
                [orderStatusEnum.DELIVERED]: this.$t("label.delivered"),
            }
        },
        paymentStatusEnumArray: function () {
            return {
                [paymentStatusEnum.PAID]: this.$t("label.paid"),
                [paymentStatusEnum.UNPAID]: this.$t("label.unpaid")
            }
        },
        orderTypeEnumArray: function () {
            return {
                [orderTypeEnum.DELIVERY]: this.$t("label.delivery")
            }
        },
        paymentTypeEnumArray: function () {
            return {
                [paymentTypeEnum.CASH_ON_DELIVERY]: this.$t("label.cash_on_delivery"),
            }
        },
        posPaymentMethodEnumArray: function () {
            return {
                [posPaymentMethodEnum.CASH]: this.$t("label.cash"),
                [posPaymentMethodEnum.CARD]: this.$t("label.card"),
                [posPaymentMethodEnum.MOBILE_BANKING]: this.$t("label.mobile_banking"),
                [posPaymentMethodEnum.OTHER]: this.$t("label.other"),
            }
        },
    },
    mounted() {
        this.loading.isActive = true;
        this.deliveryBoyStore.fetchLists({
            order_column: 'id',
            order_type: 'asc',
            status: statusEnum.ACTIVE
        });
        this.todayOrderStore.fetchShow({
            id: this.$route.params.id,
        }).then(res => {
            this.payment_status = res.data.data.payment_status;
            this.delivery_boy = res.data.data.delivery_boy ? res.data.data.delivery_boy.id : 0;
            this.order_status = res.data.data.status;
            this.loading.isActive = false;
        }).catch((error) => {
            this.loading.isActive = false;
        });
    },
    methods: {
        statusClass: function (status) {
            return appService.statusClass(status);
        },
        orderStatusClass: function (status) {
            return appService.orderStatusClass(status);
        },
        textShortener: function (text, number = 30) {
            return appService.textShortener(text, number);
        },
        changeStatus: function (status) {
            appService.acceptOrder().then((res) => {
                try {
                    this.loading.isActive = true;
                    this.todayOrderStore.changeStatus({
                        id: this.$route.params.id,
                        status: status,
                    }).then((res) => {
                        this.order_status = res.data.data.status;
                        this.loading.isActive = false;
                        alertService.successFlip(
                            1,
                            this.$t("label.status")
                        );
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
        selectDeliveryBoy: function (id) {
            try {
                this.loading.isActive = true;
                this.todayOrderStore.selectDeliveryBoy({
                    id: this.$route.params.id,
                    delivery_boy_id: id,
                }).then((res) => {
                    this.loading.isActive = false;
                    alertService.successInfo(
                        1,
                        this.$t("message.delivery_boy_add")
                    );
                }).catch((err) => {
                    this.loading.isActive = false;
                    alertService.error(err.response.data.message);
                });
            } catch (err) {
                this.loading.isActive = false;
                alertService.error(err.response.data.message);
            }
        },
    }

}
</script>