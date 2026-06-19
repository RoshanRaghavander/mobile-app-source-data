<template>
    <LoadingComponent :props="loading" />

    <div class="db-card">
        <div class="db-card-header">
            <h3 class="db-card-title">{{ $t("label.why_best") }}</h3>
        </div>
        <div class="db-card-body">
            <div class="row">
                <div class="col-12 sm:col-3">
                    <img class="db-image" alt="why-best" :src="whyBest.image" />
                </div>
                <div class="col-12 sm:col-9">
                    <h3 class="text-lg font-medium capitalize mb-2 text-paragraph">
                        {{ whyBest.title }}
                    </h3>
                    <label class="db-badge" :class="statusClass(whyBest.status)">
                        {{ enums.statusEnumArray[whyBest.status] }}
                    </label>
                    <p class="db-light-text mt-2">
                        {{ whyBest.description }}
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
import { useWhyBestStore } from "../../../../stores/whyBest";

export default {
    name: "WhyBestShowComponent",
    components: {
        LoadingComponent,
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
            whyBestStore: useWhyBestStore(),
        };
    },
    computed: {
        whyBest: function () {
            return this.whyBestStore.show;
        }
    },
    mounted() {
        this.loading.isActive = true;
        this.whyBestStore.fetchShow(this.$route.params.id).then((res) => {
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
};
</script>