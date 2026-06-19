<template>
    <LoadingComponent :props="loading" />
    <section class="pt-28 mb-16">
        <div class="container max-w-[360px] p-4 mb-6 sm:shadow-card rounded-2xl bg-white">
            <h2 class="capitalize mb-8 sm:mb-6 text-center text-[22px] font-semibold leading-[34px] text-heading">
                {{ $t('label.welcome_back') }}!</h2>
            <div v-if="errors.validation"
                class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 mb-5 rounded relative" role="alert">
                <span class="block sm:inline">{{ errors.validation }}</span>
                <i @click="close" class="lab lab-close-circle-line absolute top-1 right-1 cursor-pointer"></i>
            </div>
            <form @submit.prevent="login">
                <div class="mb-4">
                    <label class="text-xs capitalize mb-1 font-normal">{{ $t('label.email') }}</label>
                    <input type="text" :class="errors.email ? 'invalid' : ''" v-model="form.email"
                        class="w-full h-12 rounded-lg border px-4 border-[#D9DBE9]" id="formEmail">
                    <small class="db-field-alert" v-if="errors.email">{{ errors.email[0] }}</small>
                </div>
                <div class="mb-4">
                    <label class="text-xs capitalize mb-1 font-normal">password</label>
                    <input autocomplete="off" type="password" :class="errors.password ? 'invalid' : ''"
                        v-model="form.password" class="w-full h-12 rounded-lg border px-4 border-[#D9DBE9]"
                        id="formPassword">
                    <small class="db-field-alert" v-if="errors.password">{{ errors.password[0] }}</small>
                </div>
                <div class="flex items-center justify-between mb-6">
                    <div class="db-field-checkbox p-0">
                        <div class="custom-checkbox w-3 h-3">
                            <input type="checkbox" id="checkbox2" class="custom-checkbox-field">
                            <i
                                class="fa-solid fa-check custom-checkbox-icon leading-[9px] text-[8px] rounded-[3px] border-[#6E7191]"></i>
                        </div>
                        <label for="checkbox2" class="db-field-label text-xs font-normal">{{ $t('label.remember_me')
                        }}</label>
                    </div>
                    <router-link :to="{ name: 'auth.forgetPassword' }"
                        class="capitalize text-xs font-medium transition text-primary">
                        {{ $t('button.forget_password') }}
                    </router-link>
                </div>
                <button type="submit"
                    class="w-full h-12 text-center capitalize font-medium rounded-3xl mb-6 text-white bg-primary">{{
                        $t('button.login') }}</button>
                <div v-if="socialLoginProviders.length > 0" class="flex items-center gap-3 mb-4">
                    <span class="w-full h-[1px] bg-gradient-to-r from-[#FFFFFF] to-[#D9DBE9]"></span>
                    <span class="text-sm">Or</span>
                    <span class="w-full h-[1px] bg-gradient-to-l from-[#FFFFFF] to-[#D9DBE9]"></span>
                </div>
                <div v-if="socialLoginProviders.length > 0" class="flex justify-center flex-wrap gap-[10px] mb-6">
                    <div v-for="socialLoginProvider in socialLoginProviders" :key="socialLoginProvider.id"
                        @click.prevent="socialLogin(socialLoginProvider.slug)"
                        class="flex items-center justify-center gap-1.5 bg-[#F7F7FC] px-3 h-10 rounded-lg cursor-pointer">
                        <img class="h-6 w-6 rounded-full" :src="socialLoginProvider.image"
                            :alt="socialLoginProvider.name" />
                        <span class="font-medium text-text">{{ $t('label.' + socialLoginProvider.slug) }}</span>
                    </div>
                </div>
                <div class="flex items-center justify-center gap-2 mb-4">
                    <span class="text-xs text-[#6E7191]">{{ $t('message.have_account') }}</span>
                    <router-link :to="{ name: 'auth.signupPhone' }" class="text-xs font-medium text-primary">
                        {{ $t('button.signup') }}
                    </router-link>
                </div>
                <p v-if="setting.site_guest_login == activityEnum.ENABLE"
                    class="text-xs uppercase text-center mb-3 text-[#6E7191] font-normal">{{
                        $t('label.or') }}</p>
                <router-link :to="{ name: 'auth.guestLogin' }" v-if="setting.site_guest_login == activityEnum.ENABLE"
                    class="block w-full h-12 leading-[46px] text-center capitalize font-medium rounded-3xl border text-primary border-primary bg-white">
                    {{ $t('button.login_as_guest') }}
                </router-link>
            </form>
        </div>
        <div v-if="demo === 'true' || demo === 'TRUE' || demo === 'True' || demo === '1' || demo === 1"
            class="container max-w-[360px] py-6 p-4 sm:px-6 shadow-xs rounded-2xl bg-white">
            <h2 class="mb-6 text-center text-lg font-medium text-heading">{{ $t('message.for_quick_demo') }}</h2>
            <nav class="grid grid-cols-2 gap-3">
                <button @click.prevent="setupCredit('admin')"
                    class="click-to-prop w-full h-10 leading-10 rounded-lg text-center text-sm capitalize text-white bg-orange-500"
                    id="adminClick">
                    {{ $t('label.admin') }}
                </button>
                <button @click.prevent="setupCredit('customer')"
                    class="click-to-prop w-full h-10 leading-10 rounded-lg text-center text-sm capitalize text-white bg-emerald-500"
                    id="customerClick">
                    {{ $t('label.customer') }}
                </button>
                <button @click.prevent="setupCredit('manager')"
                    class="click-to-prop w-full h-10 leading-10 rounded-lg text-center text-sm capitalize text-white bg-sky-600"
                    id="managerClick">
                    {{ $t('label.manager') }}
                </button>
                <button @click.prevent="setupCredit('posOperator')"
                    class="click-to-prop w-full h-10 leading-10 rounded-lg text-center text-sm capitalize text-white bg-purple-500"
                    id="posOperatorClick">
                    {{ $t('label.pos_operator') }}
                </button>
            </nav>
        </div>
    </section>
</template>

<script>
import router from "../../../router";
import LoadingComponent from "../components/LoadingComponent.vue";
import alertService from "../../../services/alertService";
import appService from "../../../services/appService";
import ENV from "../../../config/env";
import { useFrontendCartStore } from "../../../stores/frontend/frontendCart";
import { useFrontendSettingStore } from "../../../stores/frontend/frontendSetting";
import { useAuthStore } from "../../../stores/auth";
import { routes } from "../../../router";
import activityEnum from "../../../enums/modules/activityEnum";
import { useFrontendSocialLoginStore } from "../../../stores/frontend/frontendSocialLogin";

export default {
    name: "LoginComponent",
    components: { LoadingComponent },
    data() {
        return {
            loading: {
                isActive: false,
            },
            form: {
                email: "",
                password: ""
            },
            socialLoginProviders: [],
            activityEnum: activityEnum,
            errors: {},
            permissions: {},
            firstMenu: null,
            demo: ENV.DEMO,
            frontendCartStore: useFrontendCartStore(),
            authStore: useAuthStore(),
            frontendSettingStore: useFrontendSettingStore(),
            frontendSocialLoginStore: useFrontendSocialLoginStore(),
        }
    },
    computed: {
        carts: function () {
            return this.frontendCartStore.lists;
        },
        setting: function () {
            return this.frontendSettingStore.lists;
        },
        permission: function () {
            return this.authStore.authPermission;
        },
    },
    mounted() {
        this.frontendSocialLoginStore.fetchLists({ pinia: true }).then((res) => {
            this.socialLoginProviders = res.data.data;
        }).catch();
    },
    methods: {
        login: function () {
            try {
                this.loading.isActive = true;
                this.authStore.login(this.form).then((res) => {
                    this.loading.isActive = false;
                    alertService.success(res.data.message);
                    if (this.carts.length > 0) {
                        router.push({ name: "frontend.checkout" });
                    } else {
                        router.push({ name: "frontend.home" });
                    }
                    setTimeout(() => {
                        appService.recursiveRouter(routes, this.permission);
                    }, 1000);
                }).catch((err) => {
                    this.loading.isActive = false;
                    this.errors = err.response.data.errors;
                })
            } catch (err) {
                this.loading.isActive = false;
            }
        },
        close: function () {
            this.errors = {}
        },
        socialLogin: function (provider) {
            this.loading.isActive = true;
            this.frontendSocialLoginStore.socialLogin(provider).then((res) => {
                window.location.href = res.data.url;
            }).catch((err) => {
                this.loading.isActive = false;
                alertService.error(err.response.data.message);
            });
        },
        setupCredit: function (e) {
            if (e === 'admin') {
                this.form.email = 'admin@example.com';
                this.form.password = '123456';
            } else if (e === 'customer') {
                this.form.email = 'customer@example.com';
                this.form.password = '123456';
            } else if (e === 'manager') {
                this.form.email = 'manager@example.com';
                this.form.password = '123456';
            } else if (e === 'posOperator') {
                this.form.email = 'posoperator@example.com';
                this.form.password = '123456';
            }
        }
    }
}
</script>