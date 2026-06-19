<template>
    <LoadingComponent :props="loading" />

    <div class="db-card">
        <div class="db-card-header">
            <h3 class="db-card-title">{{ $t("label.image_gallery") }}</h3>
        </div>
        <div class="db-card-body">
            <div class="row">
                <div class="col-12 sm:col-3">
                    <img class="db-image" alt="image-gallery" :src="imageGallery.image" />
                </div>
                <div class="col-12 sm:col-9">
                    <h3 class="text-lg font-medium capitalize mb-2 text-paragraph">
                        {{ imageGallery.title }}
                    </h3>
                    <label class="db-badge" :class="statusClass(imageGallery.status)">
                        {{ enums.statusEnumArray[imageGallery.status] }}
                    </label>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import LoadingComponent from "../../components/LoadingComponent.vue";
import statusEnum from "../../../../enums/modules/statusEnum";
import appService from "../../../../services/appService";
import { useImageGalleryStore } from "../../../../stores/imageGallery";

export default {
    name: "ImageGalleryShowComponent",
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
            imageGalleryStore: useImageGalleryStore(),
        };
    },
    computed: {
        imageGallery: function () {
            return this.imageGalleryStore.show;
        }
    },
    mounted() {
        this.loading.isActive = true;
        this.imageGalleryStore.fetchShow(this.$route.params.id).then((res) => {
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