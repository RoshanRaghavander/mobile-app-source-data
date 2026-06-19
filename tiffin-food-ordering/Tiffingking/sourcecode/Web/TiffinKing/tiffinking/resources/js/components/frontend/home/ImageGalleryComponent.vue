<template>
    <LoadingComponent :props="loading" />
    <section class="container mb-10 sm:mb-20" v-if="imageGalleries.length > 0">
        <h2 class="text-[22px] sm:text-[32px] font-semibold text-center mb-8 sm:mb-12">{{ $t('label.image_gallery')
            }}</h2>
        <div class="image-gallery block xs:grid gap-x-4 md:gap-x-6">
            <div :class="'item item' + (index + 1)" class="transition-all duration-300"
                v-for="(imageGallery, index) in imageGalleries" :key="imageGallery">
                <img class="w-full h-full" :src="imageGallery.image" alt="gallery">
            </div>
        </div>
    </section>
</template>

<script>
import LoadingComponent from "../components/LoadingComponent.vue";
import { useFrontendImageGalleryStore } from "../../../stores/frontend/frontendImageGallery";
import statusEnum from "../../../enums/modules/statusEnum";

export default {
    name: "ImageGalleryComponent",
    components: {
        LoadingComponent
    },
    data() {
        return {
            loading: {
                isActive: false
            },
            imageGalleryProps: {
                search: {
                    paginate: 0,
                    order_column: "sort",
                    order_type: 'asc',
                    status: statusEnum.ACTIVE
                }
            },
            frontendImageGalleryStore: useFrontendImageGalleryStore(),
        }
    },
    computed: {
        imageGalleries: function () {
            return this.frontendImageGalleryStore.lists.slice(0, 6);
        }
    },
    mounted() {
        this.loading.isActive = true;
        this.frontendImageGalleryStore.fetchLists(this.imageGalleryProps.search).then((res) => {
            this.loading.isActive = false;
        }).catch((err) => {
            this.loading.isActive = false;
        });
    }
}
</script>