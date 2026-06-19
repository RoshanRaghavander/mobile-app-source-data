<template>
    <LoadingComponent :props="loading" />
    <div class="db-card">
        <div class="db-card-header">
            <h3 class="db-card-title">{{ $t('menu.item_categories') }}</h3>
        </div>
        <div class="db-card-body">
            <div class="row">
                <div class="col-12 sm:col-3">
                    <img class="db-image" alt="category" :src="itemCategory.cover">
                </div>
                <div class="col-12 sm:col-7 md:pl-8">
                    <h3 class="text-lg font-medium capitalize mb-2 text-paragraph">{{ itemCategory.name }}</h3>
                    <label class="db-badge mb-3" :class="statusClass(itemCategory.status)">
                        {{ enums.statusEnumArray[itemCategory.status] }}
                    </label>
                    <p class="db-light-text mt-3">
                        {{ itemCategory.description }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import LoadingComponent from "../../components/LoadingComponent.vue";
import statusEnum from "../../../../enums/modules/statusEnum";
import appService from "../../../../services/appService";
import { useItemCategoryStore } from "../../../../stores/itemCategory";

export default {
    name: "ItemCategoryShowComponent",
    components: {
        LoadingComponent
    },
    data() {
        return {
            loading: {
                isActive: false
            },
            enums: {
                statusEnum: statusEnum,
                statusEnumArray: {
                    [statusEnum.ACTIVE]: this.$t("label.active"),
                    [statusEnum.INACTIVE]: this.$t("label.inactive")
                }
            },
            itemCategoryStore: useItemCategoryStore(),
        }
    },
    computed: {
        itemCategory: function () {
            return this.itemCategoryStore.show;
        }
    },
    mounted() {
        this.loading.isActive = true;
        this.itemCategoryStore.fetchShow(this.$route.params.id).then((res) => {
            this.loading.isActive = false;
        }).catch((error) => {
            this.loading.isActive = false;
        });
    },
    methods: {
        statusClass: function (status) {
            return appService.statusClass(status);
        }
    }
}
</script>