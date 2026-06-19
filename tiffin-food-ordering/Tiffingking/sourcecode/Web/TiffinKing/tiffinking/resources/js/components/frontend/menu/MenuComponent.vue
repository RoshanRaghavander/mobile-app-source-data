<template>
    <LoadingComponent :props="loading" />
    <section class="mb-16 pt-24 sm:pt-28 mb-6 sm:mb-12">
        <div class="container">

            <CategoryComponent :categories="categories" :design="categoryProps.design" v-if="categories.length > 0" />

            <div v-if="Object.keys(category).length > 0">
                <div class="flex flex-wrap gap-3 w-full mb-6 sm:mb-12 veg-navs">
                    <button :disabled="itemProps.type !== null && itemProps.type === itemTypeEnum.VEG"
                        @click.prevent="itemProps.type === itemTypeEnum.NON_VEG ? itemTypeReset() : itemTypeSet(itemTypeEnum.NON_VEG)"
                        :class="itemProps.type === itemTypeEnum.NON_VEG ? 'veg-active' : ''" type="button"
                        class="flex items-center gap-3 w-fit pl-3 pr-4 py-1.5 rounded-3xl transition hover:shadow-filter hover:bg-white bg-[#EFF0F6]">
                        <img :src="setting.image_vag" alt="category" class="h-6">
                        <span class="capitalize text-sm font-medium text-heading">{{ $t('label.non_veg')
                            }}</span>
                        <i
                            class="lab-close-circle-line text-xl text-red-500 transition opacity-0 ltr:-ml-8 rtl:-mr-8 clear-item-type-filter font-fill-danger lab-font-size-24"></i>
                    </button>
                    <button :disabled="itemProps.type !== null && itemProps.type === itemTypeEnum.NON_VEG"
                        @click.prevent="itemProps.type === itemTypeEnum.VEG ? itemTypeReset() : itemTypeSet(itemTypeEnum.VEG)"
                        :class="itemProps.type === itemTypeEnum.VEG ? 'veg-active' : ''" type="button"
                        class="flex items-center gap-3 w-fit pl-3 pr-4 py-1.5 rounded-3xl transition hover:shadow-filter hover:bg-white bg-[#EFF0F6]">
                        <img :src="setting.image_non_vag" alt="category" class="h-6">
                        <span class="capitalize text-sm font-medium text-heading">{{ $t('label.veg') }}</span>
                        <i
                            class="lab-close-circle-line text-xl text-red-500 transition opacity-0 ltr:-ml-8 rtl:-mr-8 font-fill-danger lab-font-size-24"></i>
                    </button>
                </div>
                <div class="flex gap-4 items-center justify-between mb-4 sm:mb-6">
                    <h2
                        class="capitalize text-lg sm:text-[32px] leading-[40px] font-semibold text-center sm:text-left text-primary">
                        {{ category.name }}</h2>
                    <nav class="flex items-center gap-4 dimension-navs">
                        <button type="button" v-on:click="itemProps.design = itemDesignEnum.LIST" title="Horizontal"
                            class="lab lab-row-vertical lab-font-size-24 icon-vertical text-2xl"
                            :class="itemProps.design === itemDesignEnum.LIST ? 'text-primary' : 'text-[#A0A3BD]'"></button>
                        <button type="button" v-on:click="itemProps.design = itemDesignEnum.GRID" title="Vertical"
                            class="lab lab-element-3 lab-font-size-24 icon-horizontal text-2xl dimension-active"
                            :class="itemProps.design === itemDesignEnum.GRID ? 'text-primary' : 'text-[#A0A3BD]'"></button>
                    </nav>
                </div>
                <ItemComponent :items="items.items" :type="itemProps.type" :design="itemProps.design" />
            </div>

        </div>
    </section>
</template>

<script>

import statusEnum from "../../../enums/modules/statusEnum";
import categoryDesignEnum from "../../../enums/modules/categoryDesignEnum";
import CategoryComponent from "../components/CategoryComponent.vue";
import ItemComponent from "../components/ItemComponent.vue";
import itemDesignEnum from "../../../enums/modules/itemDesignEnum";
import itemTypeEnum from "../../../enums/modules/itemTypeEnum";
import LoadingComponent from "../components/LoadingComponent.vue";
import { useFrontendItemCategoryStore } from "../../../stores/frontend/frontendItemCategory";
import { useFrontendSettingStore } from "../../../stores/frontend/frontendSetting";

export default {
    name: "MenuComponent",
    components: { CategoryComponent, ItemComponent, LoadingComponent },
    data() {
        return {
            loading: {
                isActive: false
            },
            itemDesignEnum: itemDesignEnum,
            itemTypeEnum: itemTypeEnum,
            category: {},
            items: {},
            categoryProps: {
                search: {
                    paginate: 0,
                    order_column: 'sort',
                    order_type: 'asc',
                    status: statusEnum.ACTIVE
                },
                design: categoryDesignEnum.SECOND
            },
            itemProps: {
                design: itemDesignEnum.LIST,
                type: null
            },
            frontendItemCategoryStore: useFrontendItemCategoryStore(),
            frontendSettingStore: useFrontendSettingStore(),
        }
    },
    computed: {
        categories: function () {
            return this.frontendItemCategoryStore.lists;
        },
        setting: function () {
            return this.frontendSettingStore.lists;
        }
    },
    mounted() {
        this.loading.isActive = true;
        this.frontendItemCategoryStore.fetchLists(this.categoryProps.search).then((res) => {
            this.loading.isActive = false;
        }).catch((err) => {
            this.loading.isActive = false;
        });
        this.categoryShow();
    },
    methods: {
        itemTypeSet: function (e) {
            this.itemProps.type = e;
        },
        itemTypeReset: function () {
            this.itemProps.type = null;
        },
        categoryShow: function () {
            if (typeof this.$route.query.s !== "undefined" && this.$route.query.s !== "") {
                this.loading.isActive = true;
                this.frontendItemCategoryStore.fetchShow({
                    slug: this.$route.query.s,
                    pinia: false
                }).then((res) => {
                    this.category = res.data.data;
                    this.items = res.data.data;
                    this.loading.isActive = false;
                }).catch((err) => {
                    this.loading.isActive = false;
                });
            }
        }
    },
    watch: {
        $route() {
            this.categoryShow();
        }
    }
}
</script>