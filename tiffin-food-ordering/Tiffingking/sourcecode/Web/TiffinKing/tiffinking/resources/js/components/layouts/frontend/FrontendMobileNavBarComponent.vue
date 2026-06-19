<template>
    <section class="w-full lg:hidden bottom-0 left-0 z-20 fixed drop-shadow-mobile-nav">
        <div class="bg-white grid grid-cols-5 justify-items-center h-[56px]">
            <router-link :class="checkIsPathAndRoutePathSame('/home') ? 'text-primary' : ''"
                :to="{ name: 'frontend.home' }" class="flex flex-col items-center justify-center text-[#6E7191]">
                <i class="lab lab-home text-base capitalize"></i>
                <h6 class="text-xs font-normal">{{ $t('menu.home') }}</h6>
            </router-link>

            <router-link :class="checkIsPathAndRoutePathSame('/menu') ? 'text-primary' : ''"
                :to="{ name: 'frontend.menu', query: { s: categoryProps.slug } }"
                class="flex flex-col items-center justify-center text-[#6E7191]">
                <i class="fa-solid fa-layer-group text-base"></i>
                <h6 class="text-xs font-normal capitalize">{{ $t('label.menu') }}</h6>
            </router-link>

            <button @click="frontendDrawerShow('cart')" data-drawer="#cart"
                class="w-12 h-12 rounded-full bg-primary -mt-5 flex items-center justify-center relative shadow-mobile-cartBtn">
                <i class="fa-solid fa-bag-shopping text-2xl text-white"></i>
                <div v-if="subtotal > 0" class="absolute top-2 right-1.5 w-2 h-2 rounded-full bg-[#FFDB1F]"></div>
            </button>

            <router-link :to="{ name: 'frontend.myOrder' }"
                :class="checkIsPathAndRoutePathSame('/my-orders') ? 'text-primary' : ''"
                class="flex flex-col items-center justify-center text-[#6E7191]">
                <i class="lab lab-reserve text-base"></i>
                <h6 class="text-xs font-normal">{{ $t('button.my_orders') }}</h6>
            </router-link>

            <router-link :class="checkIsPathAndRoutePathSame('/login') ? 'text-primary' : ''" v-if="!logged"
                class="flex flex-col items-center justify-center text-[#6E7191]" :to="{ name: 'auth.login' }">
                <i class="fa-solid fa-circle-user text-base"></i>
                <span class="text-xs font-normal capitalize">{{ $t('label.login') }}</span>
            </router-link>

            <button v-else data-drawer="#profile" class="flex flex-col items-center justify-center text-[#6E7191]"
                @click="frontendDrawerShow('profile')">
                <i class="fa-solid fa-circle-user text-base"></i>
                <h6 class="text-xs font-normal capitalize">Profile</h6>
            </button>
        </div>
    </section>
</template>

<script>
import statusEnum from "../../../enums/modules/statusEnum";
import { useAuthStore } from "../../../stores/auth";
import { useFrontendItemCategoryStore } from "../../../stores/frontend/frontendItemCategory";
import { useFrontendCartStore } from "../../../stores/frontend/frontendCart";
import appService from "../../../services/appService";
export default {
    name: "FrontendMobileNavBarComponent",
    data() {
        return {
            loading: {
                isActive: false,
            },
            currentRoute: "",
            categoryProps: {
                search: {
                    paginate: 0,
                    order_column: 'sort',
                    order_type: 'asc',
                    status: statusEnum.ACTIVE
                },
                slug: '',
            },
            authStore: useAuthStore(),
            frontendItemCategoryStore: useFrontendItemCategoryStore(),
            frontendCartStore: useFrontendCartStore(),
        };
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
    computed: {
        logged: function () {
            return this.authStore.authStatus;
        },
        categories: function () {
            return this.frontendItemCategoryStore.lists;
        },
        subtotal: function () {
            return this.frontendCartStore.subtotal;
        }
    },
    mounted() {
        this.currentRoute = this.$route.path;
        this.loading.isActive = true;
        this.frontendItemCategoryStore.fetchLists(this.categoryProps.search).then().catch();
        this.loading.isActive = false;
    },
    methods: {
        checkIsPathAndRoutePathSame(path) {
            if (this.currentRoute === path) {
                return true;
            }
        },
        frontendDrawerShow: function (id) {
            appService.frontendDrawerShow(id);
            document.body.style.overflowY = "hidden";
        }
    }

}
</script>