<template>
    <LoadingComponent :props="loading" />
    <header class="fixed top-0 bg-transparent left-0 w-full z-10 transition-all duration-150 ease-in-out"
        :class="$route.name === 'frontend.home' ? 'header' : 'bg-white shadowheader'">
        <nav class="container flex justify-between items-center py-4 md:py-5">
            <router-link :to="{ name: 'frontend.home' }">
                <img class="h-8" :src="setting.theme_logo" alt="logo">
            </router-link>
            <ul class="hidden lg:flex gap-8 items-center text-sm font-medium">
                <li class="hover:text-primary"><router-link :to="{ name: 'frontend.home' }"
                        :class="checkIsPathAndRoutePathSame('/home') ? 'text-primary' : ''">
                        {{ $t('menu.home') }}
                    </router-link></li>

                <li class="hover:text-primary"><router-link
                        :to="{ name: 'frontend.menu', query: { s: categoryProps.slug } }"
                        :class="checkIsPathAndRoutePathSame('/menu') ? 'text-primary' : ''">
                        {{ $t('label.menu') }}
                    </router-link></li>

                <li class="hover:text-primary" v-if="pages.length > 0" v-for="page in pages">
                    <router-link :to="{ name: 'frontend.page', params: { slug: page.slug } }"
                        :class="checkIsPathAndRoutePathSame('/page/' + page.slug) ? 'text-primary' : ''">{{
                            page.title
                        }}</router-link>
                </li>
            </ul>

            <div class="flex lg:gap-3 items-center">
                <div class="relative dropdown-group language-group"
                    v-if="setting.site_language_switch === enums.activityEnum.ENABLE">
                    <button
                        class="dropdown-btn flex items-center gap-1 font-normal text-xs border px-2 h-8 rounded-full text-black bg-white capitalize"><img
                            class="w-4 h-4 rounded-full" :src="language.image" alt="flag">
                        <span>{{ language.name }}</span></button>
                    <ul v-if="languages.length > 0"
                        class="dropdown-list min-w-32 w-full absolute top-9 right-0 p-2 bg-white shadow-md rounded-lg scale-y-0 transition-all duration-300">
                        <li data-dir="ltr" @click="changeLanguage(language.id, language.code)"
                            v-for="language in languages"
                            class="flex items-center gap-2 justify-between py-1.5 ps-2 rounded-md cursor-pointer hover:bg-gray-100">
                            <div class="flex items-center gap-2">
                                <img :src="language.image" alt="flag" class="w-4 h-4 rounded-full">
                                <span class="text-heading capitalize text-sm">{{ language.name }}</span>
                            </div>
                            <i class="lab lab-tick-circle-2 text-primary"
                                v-if="globalStateStore.lists.language_id === language.id"></i>
                        </li>
                    </ul>
                </div>
                <button @click="frontendDrawerShow('cart')" data-drawer="#cart"
                    class="hidden lg:flex items-center gap-1 font-medium text-sm bg-black/100 px-3 h-8 rounded-full text-white"><i
                        class="lab lab-bag-2 lab-font-size-17"></i>{{
                            currencyFormat(subtotal, setting.site_digit_after_decimal_point,
                                setting.site_default_currency_symbol, setting.site_currency_position)
                        }}</button>
                <div class="relative dropdown-group">
                    <router-link v-if="!logged"
                        class="hidden dropdown-btn lg:flex items-center gap-1 font-medium text-sm bg-primary px-3 h-8 rounded-full text-white"
                        :to="{ name: 'auth.login' }">
                        <i class="lab lab-profile-circle"></i>
                        <span class="whitespace-nowrap">{{ $t('label.login') }}</span>
                    </router-link>
                    <button v-else
                        class="dropdown-btn hidden lg:flex items-center justify-center gap-1 w-fit rounded-3xl capitalize text-sm font-medium h-8 px-3 transition text-white bg-primary">
                        <i class="lab lab-profile-circle"></i>
                        <span class="whitespace-nowrap">{{ $t('label.account') }}</span>
                        <i class="lab lab-arrow-down-2 text-xs ml-1.5 lab-font-size-15"></i>
                    </button>
                    <div v-if="logged"
                        class="dropdown-list min-w-80 w-full absolute top-9 right-0 p-4 bg-white shadow-paper rounded-xl scale-y-0 transition-all duration-300">
                        <div class="flex items-center gap-3 mb-5">
                            <div>
                                <figure
                                    class="overflow-hidden relative z-10 w-[74px] h-[74px] border-2 border-dashed rounded-full inline-flex items-center justify-center border-white bg-gradient-to-t from-[#FFD361] to-[#FF006B]
                        before:absolute before:top-1/2 before:left-1/2 before:-translate-x-1/2 before:-translate-y-1/2 before:w-24 before:h-24 before:rounded-full before:-z-10 before:bg-white">
                                    <img class="w-[70px] h-[70px] rounded-full" :src="profile.image" alt="avatar">
                                    <label for="avatar"
                                        class="block absolute bottom-0 w-full flex items-center justify-center py-1 cursor-pointer bg-white/90">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M20.97 1H18.03C16.76 1 16 1.76 16 3.03V5.97C16 7.24 16.76 8 18.03 8H20.97C22.24 8 23 7.24 23 5.97V3.03C23 1.76 22.24 1 20.97 1ZM21.19 4.31C21.07 4.43 20.91 4.49 20.75 4.49C20.59 4.49 20.43 4.43 20.31 4.31L20.13 4.13V6.37C20.13 6.72 19.85 7 19.5 7C19.15 7 18.87 6.72 18.87 6.37V4.13L18.69 4.31C18.45 4.55 18.05 4.55 17.81 4.31C17.57 4.07 17.57 3.67 17.81 3.43L19.06 2.18C19.11 2.13 19.18 2.09 19.25 2.06C19.27 2.05 19.29 2.05 19.31 2.04C19.36 2.02 19.41 2.01 19.47 2.01C19.49 2.01 19.51 2.01 19.53 2.01C19.6 2.01 19.66 2.02 19.73 2.05C19.74 2.05 19.74 2.05 19.75 2.05C19.82 2.08 19.88 2.12 19.93 2.17C19.94 2.18 19.94 2.18 19.95 2.18L21.2 3.43C21.44 3.67 21.44 4.07 21.19 4.31Z"
                                                fill="#292D32" />
                                            <path
                                                d="M8.99914 10.38C10.3136 10.38 11.3791 9.31443 11.3791 8C11.3791 6.68556 10.3136 5.62 8.99914 5.62C7.6847 5.62 6.61914 6.68556 6.61914 8C6.61914 9.31443 7.6847 10.38 8.99914 10.38Z"
                                                fill="#292D32" />
                                            <path
                                                d="M20.97 8H20.5V12.61L20.37 12.5C19.59 11.83 18.33 11.83 17.55 12.5L13.39 16.07C12.61 16.74 11.35 16.74 10.57 16.07L10.23 15.79C9.52 15.17 8.39 15.11 7.59 15.65L3.85 18.16C3.63 17.6 3.5 16.95 3.5 16.19V7.81C3.5 4.99 4.99 3.5 7.81 3.5H16V3.03C16 2.63 16.07 2.29 16.23 2H7.81C4.17 2 2 4.17 2 7.81V16.19C2 17.28 2.19 18.23 2.56 19.03C3.42 20.93 5.26 22 7.81 22H16.19C19.83 22 22 19.83 22 16.19V7.77C21.71 7.93 21.37 8 20.97 8Z"
                                                fill="#292D32" />
                                        </svg>
                                        <input type="file" id="avatar" @change="saveImage" ref="imageProperty"
                                            accept="image/png, image/jpeg, image/jpg"
                                            class="opacity-0 cursor-pointer absolute inset-0 -z-10">
                                    </label>
                                </figure>
                            </div>
                            <div>
                                <h3 class="font-medium text-sm leading-6 capitalize mb-0.5">{{ profile.name }}</h3>
                                <p class="text-xs mb-0.5 text-black/80">{{ profile.email }}</p>
                                <p class="font-medium text-sm leading-6">{{ profile.currency_balance }}</p>
                            </div>
                        </div>
                        <div>
                            <router-link
                                v-if="profile.role_id !== enums.roleEnum.CUSTOMER && Object.keys(authDefaultPermission).length > 0"
                                :to="{ path: '/admin/' + defaultMenu?.url }"
                                class="py-3 last:pb-0 flex items-center gap-3 border-b last:border-none border-[#EFF0F6] cursor-pointer group hover:text-primary transition">
                                <i class="lab-font-size-17" :class="defaultMenu?.icon"></i>
                                <span class="text-sm font-normal leading-6">{{ $t('menu.' + defaultMenu?.language)
                                    }}</span>
                            </router-link>
                            <router-link :to="{ name: 'frontend.myOrder' }"
                                class="py-3 last:pb-0 flex items-center gap-3 border-b last:border-none border-[#EFF0F6] cursor-pointer group hover:text-primary transition">
                                <i
                                    class="lab lab-reserve-line lab-font-size-17 text-base text-black/80 group-hover:text-primary"></i>
                                <div class="relative">
                                    <span class="text-sm font-normal leading-6 pr-1">{{ $t('button.my_orders') }}</span>
                                </div>
                            </router-link>
                            <router-link :to="{ name: 'frontend.editProfile' }"
                                class="py-3 last:pb-0 flex items-center gap-3 border-b last:border-none border-[#EFF0F6] cursor-pointer group hover:text-primary transition">
                                <i
                                    class="lab lab-edit lab-font-size-17 text-base text-black/80 group-hover:text-primary"></i>
                                <span class="text-sm font-normal leading-6">{{ $t('button.edit_profile') }}</span>
                            </router-link>
                            <router-link :to="{ name: 'frontend.chat' }"
                                class="py-3 last:pb-0 flex items-center gap-3 border-b last:border-none border-[#EFF0F6] cursor-pointer group hover:text-primary transition">
                                <i
                                    class="lab lab-messages-line lab-font-size-17 text-base text-black/80 group-hover:text-primary"></i>
                                <span class="text-sm font-normal leading-6">{{ $t('button.chat') }}</span>
                            </router-link>
                            <router-link :to="{ name: 'frontend.changePassword' }"
                                class="py-3 last:pb-0 flex items-center gap-3 border-b last:border-none border-[#EFF0F6] cursor-pointer group hover:text-primary transition">
                                <i
                                    class="lab lab-key lab-font-size-17 text-base text-black/80 group-hover:text-primary"></i>
                                <span class="text-sm font-normal leading-6">{{ $t('button.change_password') }}</span>
                            </router-link>
                            <button @click="logout()"
                                class="py-3 last:pb-0 flex items-center gap-3 border-b last:border-none border-[#EFF0F6] cursor-pointer group hover:text-primary transition">
                                <i
                                    class="lab lab-logout lab-font-size-17 text-base text-black/80 group-hover:text-primary"></i>
                                <span class="text-sm font-normal leading-6">{{ $t('button.logout') }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <div id="language" class="modal">
        <div class="modal-dialog max-w-xs">
            <div class="modal-header">
                <h3 class="modal-title">{{ $t('menu.languages') }}</h3>
                <button class="modal-close fa-regular fa-circle-xmark" @click="hideLanguageModal()"></button>
            </div>
            <nav class="p-2">
                <button @click="changeLanguage(language.id, language.code)" v-for="language in languages" type="button"
                    class="w-full flex items-center gap-2 py-1.5 px-2.5 rounded-md cursor-pointer hover:bg-gray-100">
                    <img :src="language.image" alt="flag" class="w-4 h-4 rounded-full">
                    <span class="text-heading capitalize text-sm">{{ language.name }}</span>
                </button>
            </nav>
        </div>
    </div>

    <div id="order" v-if="orderNotificationStatus" ref="orderNotificationModal" class="modal active ff-modal">
        <div class="modal-dialog max-w-[360px] p-6 text-center relative">
            <button @click.prevent="closeOrderNotificationModal" class="modal-close absolute top-4 right-4">
                <i class="fa-regular fa-circle-xmark"></i>
            </button>
            <h3 class="text-[18px] font-semibold leading-8 mb-6">
                {{ orderNotificationMessage }}
                <span class="block">{{ $t('message.please_check_your_order_list') }}</span>
            </h3>
            <router-link :to="{ path: '/admin/' + orderNotification.url }"
                class="db-btn h-[38px] shadow-[0px_6px_10px_rgba(207,_0,_6,_0.24)] bg-primary text-white">
                {{ $t('button.let_me_check') }}
            </router-link>
        </div>
    </div>
</template>

<script>
import LoadingComponent from "../../frontend/components/LoadingComponent.vue";
import { useAuthStore } from "../../../stores/auth";
import { useFrontendSettingStore } from "../../../stores/frontend/frontendSetting";
import { useFrontendLanguageStore } from "../../../stores/frontend/frontendLanguage";
import { useFrontendItemCategoryStore } from "../../../stores/frontend/frontendItemCategory";
import { useFrontendCountryCodeStore } from "../../../stores/frontend/frontendCountryCode";
import { useFrontendEditProfileStore } from "../../../stores/frontend/frontendEditProfile";
import { useFrontendCartStore } from "../../../stores/frontend/frontendCart";
import { useGlobalStateStore } from "../../../stores/globalState";
import statusEnum from "../../../enums/modules/statusEnum";
import appService from "../../../services/appService";
import alertService from "../../../services/alertService";
import axios from 'axios'
import { initializeApp } from "firebase/app";
import { getMessaging, getToken, onMessage } from "firebase/messaging";
import activityEnum from "../../../enums/modules/activityEnum";
import roleEnum from "../../../enums/modules/roleEnum";
import _ from "lodash";
import { useFrontendPageStore } from "../../../stores/frontend/frontendPage";

export default {
    name: "FrontendNavbarComponent",
    components: { LoadingComponent },
    data() {
        return {
            loading: {
                isActive: false,
            },
            orderNotificationStatus: false,
            orderNotificationMessage: "",
            currentRoute: "",
            defaultLanguage: null,
            defaultCountryCode: null,
            enums: {
                activityEnum: activityEnum,
                roleEnum: roleEnum
            },
            languageProps: {
                paginate: 0,
                order_column: "id",
                order_type: "asc",
                status: statusEnum.ACTIVE
            },
            categoryProps: {
                search: {
                    paginate: 0,
                    order_column: 'sort',
                    order_type: 'asc',
                    status: statusEnum.ACTIVE
                },
                slug: '',
            },
            orderNotification: {
                permission: false,
                url: ""
            },
            pageSearch: {
                paginate: 0,
                order_column: 'id',
                order_type: 'asc',
                status: statusEnum.ACTIVE
            },
            authStore: useAuthStore(),
            frontendSettingStore: useFrontendSettingStore(),
            frontendLanguageStore: useFrontendLanguageStore(),
            frontendItemCategoryStore: useFrontendItemCategoryStore(),
            globalStateStore: useGlobalStateStore(),
            frontendCountryCodeStore: useFrontendCountryCodeStore(),
            frontendCartStore: useFrontendCartStore(),
            frontendPageStore: useFrontendPageStore(),
            frontendEditProfileStore: useFrontendEditProfileStore(),

        }
    },
    computed: {
        logged: function () {
            return this.authStore.authStatus;
        },
        authDefaultPermission: function () {
            return this.authStore.authDefaultPermission;
        },
        profile: function () {
            return this.authStore.authInfo;
        },
        setting: function () {
            return this.frontendSettingStore.lists;
        },
        language: function () {
            return this.frontendLanguageStore.show;
        },
        languages: function () {
            return this.frontendLanguageStore.lists;
        },
        categories: function () {
            return this.frontendItemCategoryStore.lists;
        },
        subtotal: function () {
            return this.frontendCartStore.subtotal;
        },
        pages: function () {
            return this.frontendPageStore.lists.slice(0, 2).map(page => ({
                id: page.id,
                title: page.title,
                slug: page.slug
            }));
        },
        defaultMenu: function () {
            return this.authStore.authDefaultMenu;
        }
    },
    mounted() {
        this.currentRoute = this.$route.path;
        this.loading.isActive = true;
        this.orderPermissionCheck();
        this.frontendSettingStore.fetchLists().then(res => {
            this.defaultLanguage = res.data.data.site_default_language;
            this.defaultCountryCode = res.data.data.company_country_code;

            const globalState = this.globalStateStore.lists;
            if (globalState.language_id > 0) {
                this.defaultLanguage = globalState.language_id;
            }

            this.frontendPageStore.fetchLists(this.pageSearch).then().catch();
            this.frontendLanguageStore.fetchLists(this.languageProps).then().catch();
            this.frontendLanguageStore.fetchShow(this.defaultLanguage).then(res => {
                this.$i18n.locale = res.data.data.code;
                this.globalStateStore.init({
                    language_code: res.data.data.code
                });
            }).catch();
            this.frontendItemCategoryStore.fetchLists(this.categoryProps.search).then().catch();
            this.loading.isActive = false;

            window.setTimeout(() => {
                this.frontendCountryCodeStore.fetchShow(this.defaultCountryCode).then().catch();
                if (this.authStore.authStatus && res.data.data.notification_fcm_api_key && res.data.data.notification_fcm_auth_domain && res.data.data.notification_fcm_project_id && res.data.data.notification_fcm_storage_bucket && res.data.data.notification_fcm_messaging_sender_id && res.data.data.notification_fcm_app_id && res.data.data.notification_fcm_measurement_id) {
                    initializeApp({
                        apiKey: res.data.data.notification_fcm_api_key,
                        authDomain: res.data.data.notification_fcm_auth_domain,
                        projectId: res.data.data.notification_fcm_project_id,
                        storageBucket: res.data.data.notification_fcm_storage_bucket,
                        messagingSenderId: res.data.data.notification_fcm_messaging_sender_id,
                        appId: res.data.data.notification_fcm_app_id,
                        measurementId: res.data.data.notification_fcm_measurement_id
                    });
                    const messaging = getMessaging();

                    Notification.requestPermission().then((permission) => {
                        if (permission === 'granted') {
                            getToken(messaging, { vapidKey: res.data.data.notification_fcm_public_vapid_key }).then((currentToken) => {
                                if (currentToken) {
                                    axios.post('/frontend/device-token/web', { token: currentToken }).then().catch((error) => {
                                        if (error.response.data.message === 'Unauthenticated.') {
                                            this.authStore.logout();
                                        }
                                    });
                                }
                            }).catch();
                        }
                    });

                    onMessage(messaging, (payload) => {
                        const notificationTitle = payload.notification.title;
                        const notificationOptions = {
                            body: payload.notification.body,
                            icon: '/images/default/firebase-logo.png'
                        };
                        new Notification(notificationTitle, notificationOptions);

                        if (payload.data.topicName === 'new-order-found' && this.orderNotification.permission) {
                            this.orderNotificationStatus = true;
                            this.orderNotificationMessage = payload.notification.body;
                            const audio = new Audio(res.data.data.notification_audio);
                            audio.play();
                        }
                    });
                }
            }, 3000);
            this.loading.isActive = false;
        }).catch((err) => {
            this.loading.isActive = false;
        });
    },

    methods: {
        textShortener: function (text, number = 30) {
            return appService.textShortener(text, number);
        },
        frontendDrawerShow: function (id) {
            return appService.frontendDrawerShow(id);
        },
        checkIsPathAndRoutePathSame(path) {
            if (this.currentRoute === path) {
                return true;
            }
        },
        changeLanguage: function (id, code) {
            this.hideLanguageModal();
            this.defaultLanguage = id;
            this.globalStateStore.set({ language_id: id, language_code: code }).then(res => {
                this.frontendLanguageStore.fetchShow(id).then(res => {
                    this.$i18n.locale = res.data.data.code;
                }).catch();
            }).catch();
        },
        hideLanguageModal: function () {
            appService.modalHide('#language');
        },
        logout: function () {
            this.authStore.logout().then(res => {
                this.$router.push({ name: "frontend.home" });
            }).catch();
        },
        currencyFormat(amount, decimal, currency, position) {
            return appService.currencyFormat(amount, decimal, currency, position);
        },
        search: function () {
            if (typeof this.searchItem !== "undefined" && this.searchItem !== "") {
                this.$router.push({ name: "frontend.search", query: { s: this.searchItem } });
                this.searchItem = "";
            }
        },
        searchReset: function () {
            this.searchItem = "";
        },
        saveImage: function () {
            if (this.$refs.imageProperty.files[0]) {
                try {
                    this.loading.isActive = true;
                    const formData = new FormData();
                    formData.append("image", this.$refs.imageProperty.files[0]);
                    this.frontendEditProfileStore.changeImage({ form: formData }).then((res) => {
                        this.authStore.updateAuthInfo(res.data.data).then(res => {
                            this.loading.isActive = false;
                            alertService.success(this.$t("message.photo_update"));
                            this.$refs.imageProperty.value = null;
                        }).catch((err) => {
                            this.loading.isActive = false;
                            alertService.error(err);
                        });
                    }).catch((err) => { 
                        this.loading.isActive = false;
                        err.response.data.errors.image.map((error) => {
                            alertService.error(error);
                        });
                    });
                } catch (err) {
                    this.loading.isActive = false;
                    alertService.error(err.response.data.message);
                }
            }
        },
        orderPermissionCheck: function () {
            const permissions = this.authStore.authPermission;
            if (permissions.length > 0) {
                _.forEach(permissions, (permission) => {
                    if (permission.name === 'all-orders') {
                        if (permission.access === true) {
                            this.orderNotification.permission = true;
                            this.orderNotification.url = permission.url;
                        }
                    }
                });
            }
        },
        closeOrderNotificationModal: function () {
            const modalTarget = this.$refs.orderNotificationModal;
            modalTarget?.classList?.remove("active");
            document.body.style.overflowY = "auto";
            this.loading.isActive = false;
            this.orderNotificationStatus = false;
        },
    },

    watch: {
        $route(to, from) {
            this.currentRoute = to.path;
        },
        categories: {
            deep: true,
            handler(category) {
                if (category.length > 0) {
                    if (category[0].slug !== "undefined") {
                        this.categoryProps.slug = category[0].slug;
                    }
                }
            }
        }
    },
}
</script>
