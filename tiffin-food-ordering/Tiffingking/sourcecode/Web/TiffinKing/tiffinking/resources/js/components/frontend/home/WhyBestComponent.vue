<template>
    <LoadingComponent :props="loading" />

    <section class="bg-herobg mb-2 sm:mb-20 py-12 sm:py-20" v-if="whyBests.length > 0">
        <div class="container">
            <h2 class="text-center font-semibold text-[22px] sm:text-[32px] mb-2 sm:mb-4">{{ $t('message.why_best') }}
                <span class="text-primary"> {{ $t('message.best') }} </span>
            </h2>
            <p class="text-sm sm:text-base font-normal text-center mb-2.5 sm:mb-6">{{ $t('label.why_best_short_text')
                }}</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div v-for="whyBest in whyBests" :key="whyBest"
                    class="flex flex-col justify-center items-center text-center">
                    <img class="mb-6" :src="whyBest.image" alt="features">
                    <h3 class="text-lg font-semibold mb-2">{{ whyBest.title }}</h3>
                    <p>{{ whyBest.description }}</p>
                </div>
            </div>
        </div>
    </section>
</template>

<script>
import LoadingComponent from "../components/LoadingComponent.vue";
import { useFrontendWhyBestStore } from "../../../stores/frontend/frontendWhyBest";
import statusEnum from "../../../enums/modules/statusEnum";

export default {
    name: "WhyBestComponent",
    components: {
        LoadingComponent
    },
    data() {
        return {
            loading: {
                isActive: false
            },
            whyBestProps: {
                search: {
                    paginate: 0,
                    order_column: "sort",
                    order_type: 'asc',
                    status: statusEnum.ACTIVE
                }
            },
            frontendWhyBestStore: useFrontendWhyBestStore(),
        }
    },
    computed: {
        whyBests: function () {
            return this.frontendWhyBestStore.lists;
        }
    },
    mounted() {
        this.loading.isActive = true;
        this.frontendWhyBestStore.fetchLists(this.whyBestProps.search).then((res) => {
            this.loading.isActive = false;
        }).catch((err) => {
            this.loading.isActive = false;
        });
    }
}
</script>