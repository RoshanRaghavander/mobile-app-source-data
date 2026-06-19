<template>
    <aside @click="closeBackdrop($event)" id="cart" class="frontend-drawer">
        <div class="max-w-96 w-full frontend-drawer-content !h-dvh">
            <div class="h-[calc(100vh-138px)] p-4 thin-scrolling">
                <div class="sidebar-header flex items-center justify-between mb-3.5 w-full">
                    <h2 class="text-[22px] font-medium flex-grow text-center">{{ $t('label.my_cart') }}</h2>
                    <i @click="frontendDrawerHide('cart')" class="lab lab-close text-negative cursor-pointer"></i>
                </div>
                <div v-if="carts.length === 0"
                    class="h-full flex items-center justify-center flex-col text-center flex-col text-center overflow-y-auto">
                    <img class="w-40 mb-12" :src="setting.image_cart" alt="gif">
                    <p class="text-sm max-w-xs">{{ $t('message.empty_cart') }}</p>
                </div>
                <ul v-if="carts.length > 0">
                    <li v-for="(cart, index) in carts"
                        class="flex flex-col items-start gap-3 mb-3 pb-3 border-b last:mb-2 last:pb-0 last:border-b-0 border-gray-2">
                        <div class="flex items-start gap-3 w-full">
                            <img class="w-20 h-20 rounded-lg" :src="cart.image" alt="product">
                            <div class="w-full">
                                <p
                                    class="w-fit text-[10px] font-medium leading-5 px-2 rounded-full text-[#008BBA] bg-[#E0F8FF]">
                                    {{ cart.item_category.name }}</p>
                                <a href="#" class="text-sm font-normal leading-6">{{ textShortener(cart.name, 30) }}</a>
                                <p v-if="Object.keys(cart.item_variations.variations).length !== 0"
                                    class="capitalize text-xs mb-1.5 text-black/80"><span
                                        v-for="(variation, variationName, index) in cart.item_variations.names">{{
                                            variationName
                                        }}: {{ variation }}
                                        <span v-if="index + 1 < Object.keys(cart.item_variations.names).length">,
                                            &nbsp;</span>
                                    </span></p>
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="text-xs font-semibold"> {{ currencyFormat(cart.total,
                                        setting.site_digit_after_decimal_point,
                                        setting.site_default_currency_symbol, setting.site_currency_position)
                                    }}</h3>
                                    <div class="flex items-center indec-group">
                                        <button @click.prevent="quantityDecrement(index)"
                                            :class="cart.quantity === 1 ? 'fa-trash-can' : 'fa-minus'"
                                            class="fa-solid text-[10px] w-[18px] h-[18px] leading-4 text-center rounded-full border transition text-primary border-primary hover:bg-primary hover:text-white indec-minus"></button>
                                        <input v-on:keypress="onlyNumber($event)" v-on:keyup="quantityUp(index, $event)"
                                            type="number" :value="cart.quantity"
                                            class="appearance-none text-center w-7 text-xs font-semibold text-heading indec-value">
                                        <button @click.prevent="quantityIncrement(index)"
                                            class="fa-solid fa-plus text-[10px] w-[18px] h-[18px] leading-4 text-center rounded-full border transition text-primary border-primary hover:bg-primary hover:text-white indec-plus"></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <ul class="flex flex-col gap-1" v-if="cart.instruction !== ''">
                            <li>
                                <h3 class="capitalize text-sm w-fit whitespace-nowrap"> {{
                                    $t('label.instruction') }}:
                                </h3>
                                <p class="text-xs text-black/80">{{ textShortener(cart.instruction, 120) }}</p>
                            </li>
                        </ul>
                    </li>
                </ul>

            </div>
            <div class="p-4" v-if="carts.length > 0">
                <div class="flex items-center justify-between gap-2 rounded-xl p-3 mb-3 border border-gray-1">
                    <h3 class="capitalize text-sm font-medium">{{ $t('label.subtotal') }}</h3>
                    <h4 class="text-sm font-medium text-[#1AB759]"> {{
                        currencyFormat(subtotal, setting.site_digit_after_decimal_point,
                            setting.site_default_currency_symbol, setting.site_currency_position)
                    }}</h4>
                </div>
                <router-link @click.prevent="closeSidebar" :to="{ name: 'frontend.checkout' }"
                    class="flex justify-center rounded-3xl text-center capitalize text-base font-medium py-3 px-3 w-full text-white bg-primary">
                    {{ $t('button.proceed_checkout') }}
                </router-link>
            </div>
        </div>
    </aside>
</template>

<script>
import appService from "../../../services/appService";
import activityEnum from "../../../enums/modules/activityEnum";
import { useFrontendSettingStore } from "../../../stores/frontend/frontendSetting";
import { useFrontendCartStore } from "../../../stores/frontend/frontendCart";

export default {
    name: "FrontendCartComponent",
    data() {
        return {
            activityEnum: activityEnum,
            frontendSettingStore: useFrontendSettingStore(),
            frontendCartStore: useFrontendCartStore(),
        }
    },
    computed: {
        setting: function () {
            return this.frontendSettingStore.lists;
        },
        carts: function () {
            return this.frontendCartStore.lists;
        },
        subtotal: function () {
            return this.frontendCartStore.subtotal;
        },
    },
    methods: {
        onlyNumber: function (e) {
            return appService.onlyNumber(e);
        },
        frontendDrawerHide: function (id) {
            appService.frontendDrawerHide(id);
        },
        textShortener: function (text, number = 30) {
            return appService.textShortener(text, number);
        },
        closeBackdrop: function (e) {
            document.body.style.overflowY = "auto";
            return appService.closeBackdrop(e);
        },
        currencyFormat(amount, decimal, currency, position) {
            return appService.currencyFormat(amount, decimal, currency, position);
        },
        quantityUp: function (id, e) {
            if (e.target.value > 0) {
                this.frontendCartStore.quantity({ id: id, status: e.target.value });
            }
        },
        quantityIncrement: function (id) {
            this.frontendCartStore.quantity({ id: id, status: "increment" });
        },
        quantityDecrement: function (id) {
            this.frontendCartStore.quantity({ id: id, status: "decrement" });
            if (!this.carts.length > 0) {
                this.frontendCartStore.resetCart();
            }
        },
        closeSidebar: function () {
            const cart = document.getElementById('cart');
            cart?.classList?.remove('active');
            document.body.classList.remove('overflow-hidden');
            document?.querySelector(".backdrop")?.classList?.remove("active");
        }
    }
}
</script>