<template>
    <LoadingComponent :props="loading" />
    <section class="container" v-if="aboutUs.title">
        <div class="mt-12 md:mt-14 mb-12 sm:mb-20">
            <div class="row items-center justify-between sm:flex-row flex-col-reverse">
                <div class="col-12 md:col-6">
                    <div class="flex justify-center lg:justify-start">
                        <div class="max-w-[479px]">
                            <img class="w-full" :src="aboutUs.image" alt="about banner">
                        </div>
                    </div>
                </div>
                <div class="col-12 md:col-6">
                    <h6
                        class="text-primary text-base sm:text-[22px] font-semibold sm:font-medium md:rtl:text-right md:ltr:text-left text-center mb-1 sm:mb-2">
                        {{ $t("menu.about_us") }}</h6>
                    <h1
                        class="text-2xl sm:text-[44px] font-semibold leading-8 sm:leading-tight mb-3 sm:mb-6 text-center md:text-start ">
                        {{ aboutUs.title }}</h1>
                    <p class="text-base font-normal text-center md:text-start mb-4 sm:mb-8">{{ aboutUs.description }}
                    </p>
                    <router-link v-if="slug !== 'not-found'" :to="{ name: 'frontend.page', params: { slug: slug } }"
                        class="w-fit bg-primary text-white text-lg font-medium ltr:pl-6 rtl:pr-6 py-1.5 sm:py-2 px-2 mx-auto md:mx-0 rounded-full flex items-center gap-6">{{
                            $t("label.read_more") }}<span
                            class="w-8 sm:w-9 h-8 sm:h-9 rounded-full flex items-center justify-center bg-white"><i
                                class="lab lab-arrow-up-right text-xl text-primary"></i></span></router-link>
                </div>
            </div>
        </div>
    </section>
</template>

<script>
import LoadingComponent from "../components/LoadingComponent.vue";
import { useFrontendAboutUsStore } from "../../../stores/frontend/frontendAboutUs";
import { useFrontendPageStore } from "../../../stores/frontend/frontendPage";

export default {
    name: "AboutUsComponent",
    components: {
        LoadingComponent
    },
    data() {
        return {
            loading: {
                isActive: false
            },
            slug: "not-found",
            frontendAboutUsStore: useFrontendAboutUsStore(),
            frontendPageStore: useFrontendPageStore(),
        }
    },
    computed: {
        aboutUs: function () {
            return this.frontendAboutUsStore.lists;
        },
    },
    mounted() {
        this.loading.isActive = true;
        this.frontendAboutUsStore.fetchLists().then((res) => {
            if (res.data.data.details_page_id > 0) {
                this.frontendPageStore.fetchPageInfo(res.data.data.details_page_id).then(res => {
                    this.slug = res.data.data.slug;
                }).catch();
            }
            this.loading.isActive = false;
        }).catch((err) => {
            this.loading.isActive = false;
        });
    },
}
</script>