<template>
    <LoadingComponent :props="loading" />
    <section class="bg-herobg pt-24 sm:pt-32">
        <div class="container  mb-16 sm:mb-20">
            <div class="row items-center justify-between gap-y-2" v-if="banner.title">
                <div class="col-12 md:col-6">
                    <h1
                        class="text-2xl sm:text-[44px] font-semibold leading-tight mb-3 sm:mb-6 text-center md:text-start">
                        {{ beforeHighlight }} <span class="text-primary"> {{ afterHighlight }}</span></h1>
                    <p class="text-base font-normal text-center md:text-start mb-4 sm:mb-8">{{ banner.description }}</p>
                    <router-link :to="{ name: 'frontend.menu', query: { s: categoryProps.slug } }"
                        class=" w-fit bg-primary text-white text-lg font-medium ltr:pl-6 rtl:pr-6 py-1.5 sm:py-2 px-2 mx-auto md:mx-0 rounded-full flex items-center gap-6">
                        {{ $t("label.order_now") }}
                        <span class="w-8 sm:w-9 h-8 sm:h-9 rounded-full flex items-center justify-center bg-white">
                            <i class="lab lab-arrow-up-right text-xl text-primary"></i>
                        </span>
                    </router-link>
                </div>
                <div class="col-12 md:col-6">
                    <div class="flex justify-center lg:justify-end">
                        <div class="max-w-[479px]">
                            <img class="w-full" :src="banner.image" alt="hero banner">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script>
import LoadingComponent from "../components/LoadingComponent.vue";
import { useFrontendBannerStore } from "../../../stores/frontend/frontendBanner";
import { useFrontendItemCategoryStore } from "../../../stores/frontend/frontendItemCategory";

export default {
    name: "BannerComponent",
    components: {
        LoadingComponent
    },
    data() {
        return {
            loading: {
                isActive: false
            },
            categoryProps: {
                slug: '',
            },
            beforeHighlight: "",
            afterHighlight: "",
            frontendBannerStore: useFrontendBannerStore(),
            frontendItemCategoryStore: useFrontendItemCategoryStore(),
        }
    },
    computed: {
        banner: function () {
            return this.frontendBannerStore.lists;
        },
        categories: function () {
            return this.frontendItemCategoryStore.lists;
        },
    },
    mounted() {
        this.loading.isActive = true;
        this.frontendBannerStore.fetchLists().then((res) => {
            const separator = '-'
            const index = res.data.data.title.indexOf(separator)
            this.beforeHighlight = res.data.data.title.slice(0, index + separator.length)
            this.afterHighlight = res.data.data.title.slice(index + separator.length)
            this.loading.isActive = false;
        }).catch((err) => {
            this.loading.isActive = false;
        });
    },
    watch: {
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