<template>
    <LoadingComponent :props="loading" />
    <footer class="pt-8 sm:pt-12 bg-primary/100 lg:mb-0 mb-14">
        <div class="container flex md:flex-row flex-col items-start justify-between gap-6">
            <div>
                <router-link :to="{ name: 'frontend.home' }">
                    <img class="mb-6 w-32 h-auto" :src="setting.theme_footer_logo" alt="logo">
                </router-link>
                <div class="mb-6">
                    <p class="text-xs font-normal mb-3 text-white">{{ $t('label.subscribe_short_text') }}</p>
                    <form @submit.prevent="saveSubscription" class="h-12 p-2 rounded-lg bg-white flex">
                        <input type="email" v-model="subscriptionProps.post.email"
                            :placeholder="$t('label.your_email_address')" class="w-full h-full ltr:pl-2 rtl:pr-2"
                            placeholder="Your email address">
                        <button type="submit"
                            class="p-2 rounded-md bg-primary h-8 flex items-center justify-center text-white">{{
                                $t('button.subscribe') }}</button>
                    </form>
                </div>

                <div class="mb-0 md:mb-8"
                    v-if="setting.social_media_facebook || setting.social_media_twitter || setting.social_media_instagram || setting.social_media_youtube">
                    <p class="text-xs font-normal mb-4 text-white">{{ $t('label.follow_us_on') }}</p>
                    <div class="flex items-center gap-6 social-icon">
                        <a v-if="setting.social_media_facebook" target="_blank" :href="setting.social_media_facebook"
                            class="fa-brands fa-facebook-f text-sm w-7 h-7 leading-7 rounded-full shadow-lg bg-white text-primary"></a>
                        <a v-if="setting.social_media_twitter" target="_blank" :href="setting.social_media_twitter"
                            class="fa-brands fa-x-twitter text-sm w-7 h-7 leading-7 rounded-full shadow-lg bg-white text-primary"></a>
                        <a v-if="setting.social_media_instagram" target="_blank" :href="setting.social_media_instagram"
                            class="fa-brands fa-instagram text-sm w-7 h-7 leading-7 rounded-full shadow-lg bg-white text-primary"></a>
                        <a v-if="setting.social_media_youtube" target="_blank" :href="setting.social_media_youtube"
                            class="fa-brands fa-youtube text-sm w-7 h-7 leading-7 rounded-full shadow-lg bg-white text-primary"></a>
                    </div>
                </div>
            </div>
            <div class="text-white">
                <h2 class="text-lg font-semibold mb-4">{{ $t('label.legal') }}</h2>
                <ul class="[&_li]:text-base [&_li]:font-normal flex flex-col gap-3" v-if="pages.length > 0">
                    <li v-for="page in pages">
                        <router-link class="capitalize text-white hover:underline"
                            :to="{ name: 'frontend.page', params: { slug: page.slug } }">
                            {{ page.title }}
                        </router-link>
                    </li>
                </ul>
            </div>
            <div class="text-white">
                <h2 class="text-lg font-semibold mb-2">{{ $t('label.download_our_apps') }}</h2>
                <div class="flex gap-3 items-center mb-6">
                    <a target="_blank" v-if="setting.site_android_app_link" :href="setting.site_android_app_link">
                        <img class="rounded-lg w-full" :src="setting.image_play_store" alt="app">
                    </a>
                    <a target="_blank" v-if="setting.site_ios_app_link" :href="setting.site_ios_app_link">
                        <img class="rounded-lg w-full" :src="setting.image_app_store" alt="app">
                    </a>
                </div>
                <div class="flex gap-2 mb-3">
                    <i class="lab lab-sms-tracking lab-font-size-24"></i>
                    <span class="text-lg font-normal">{{ setting.company_email }}</span>
                </div>
                <div class="flex gap-2">
                    <i class="lab lab-call-center lab-font-size-24"></i>
                    <span class="text-lg font-normal">{{ setting.company_phone }}</span>
                </div>
            </div>
        </div>
        <div class="p-4 lg:p-6 border-t border-primary-light/40">
            <p class="text-sm font-normal leading-6 text-center text-white">{{ setting.site_copyright }}</p>
        </div>
    </footer>
</template>


<script>
import statusEnum from "../../../enums/modules/statusEnum";
import menuSectionEnum from "../../../enums/modules/menuSectionEnum";
import axios from "axios";
import alertService from "../../../services/alertService";
import LoadingComponent from "../../frontend/components/LoadingComponent.vue";
import { useFrontendSettingStore } from "../../../stores/frontend/frontendSetting";
import { useFrontendPageStore } from "../../../stores/frontend/frontendPage";
import _ from "lodash";

export default {
    name: "FrontendFooterComponent",
    components: { LoadingComponent },
    data() {
        return {
            loading: {
                isActive: false,
            },
            subscriptionProps: {
                post: {
                    email: ""
                }
            },
            frontendSettingStore: useFrontendSettingStore(),
            frontendPageStore: useFrontendPageStore(),
        }
    },
    computed: {
        setting: function () {
            return this.frontendSettingStore.lists;
        },
        pages: function () {
            return this.frontendPageStore.lists;
        }
    },
    mounted() {
        this.loading.isActive = true;
        this.frontendPageStore.fetchLists({
            paginate: 0,
            order_column: "id",
            order_type: "asc",
            menu_section_id: menuSectionEnum.FOOTER,
            status: statusEnum.ACTIVE
        }).then(res => {
            this.loading.isActive = false;
        }).catch((err) => {
            this.loading.isActive = false;
        });
    },
    methods: {
        saveSubscription: function () {
            const url = '/frontend/subscriber';
            this.loading.isActive = true;
            axios.post(url, this.subscriptionProps.post).then(res => {
                this.loading.isActive = false;
                this.subscriptionProps.post.email = "";
                alertService.success(this.$t("message.subscribe"));
            }).catch((err) => {
                if (typeof err.response.data.errors === 'object') {
                    _.forEach(err.response.data.errors, (error) => {
                        alertService.error(error[0]);
                    });
                }
                this.loading.isActive = false;
            });
        }
    }
}
</script>