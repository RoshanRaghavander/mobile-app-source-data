<template>
    <LoadingComponent :props="loading" />

    <div id="company" class="db-card db-tab-div active">
        <div class="db-card-header">
            <h3 class="db-card-title">{{ $t("menu.banner") }}</h3>
        </div>
        <div class="db-card-body">
            <form @submit.prevent="save">
                <div class="form-row">
                    <div class="form-col-12 sm:form-col-6">
                        <label for="banner_title" class="db-field-title required">
                            {{ $t("label.title") }}
                        </label>
                        <input v-model="form.banner_title" v-bind:class="errors.banner_title ? 'invalid' : ''"
                            type="text" id="banner_title" class="db-field-control" />
                        <small class="db-field-alert" v-if="errors.banner_title">{{ errors.banner_title[0] }}</small>
                    </div>

                    <div class="form-col-12 sm:form-col-6">
                        <label for="name" class="db-field-title required">
                            {{ $t("label.description") }}
                        </label>
                        <input v-model="form.banner_description"
                            v-bind:class="errors.banner_description ? 'invalid' : ''" type="text" id="name"
                            class="db-field-control" />
                        <small class="db-field-alert" v-if="errors.banner_description">{{ errors.banner_description[0]
                        }}</small>
                    </div>

                    <div class="form-col-12 sm:form-col-6">
                        <label for="image" class="db-field-title required">
                            {{ $t("label.image") }} (480px,400px)
                        </label>
                        <input @change="changeImage" v-bind:class="errors.image ? 'invalid' : ''" id="image" type="file"
                            class="db-field-control" ref="imageProperty" accept="image/png, image/jpeg, image/jpg" />
                        <small class="db-field-alert" v-if="errors.banner_image">{{
                            errors.banner_image[0]
                            }}</small>
                        <img class="w-[150px] h-[120px] object-fill rounded-lg mt-2" alt="logo" v-if="image_reader"
                            :src="image_reader" />
                    </div>

                    <div class="form-col-12">
                        <button type="submit" class="db-btn text-white bg-primary">
                            <i class="lab lab-save"></i>
                            <span>{{ $t("button.save") }}</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</template>

<script>
import LoadingComponent from "../../components/LoadingComponent.vue";
import alertService from "../../../../services/alertService";
import { useBannerStore } from "../../../../stores/banner";

export default {
    name: "BannerComponent",
    components: { LoadingComponent },
    data() {
        return {
            loading: {
                isActive: false
            },
            form: {
                banner_title: "",
                banner_description: ""
            },
            image: "",
            image_reader: "",
            errors: {},
            bannerStore: useBannerStore()
        };
    },
    mounted() {
        this.list();
    },
    methods: {
        changeImage: function (e) {
            this.image = e.target.files[0];
        },
        list: function () {
            this.loading.isActive = true;
            this.bannerStore.fetchLists().then((res) => {
                this.form.banner_title = res.data.data.title;
                this.form.banner_description = res.data.data.description;
                this.image_reader = res.data.data.image;
                this.loading.isActive = false;
            }).catch((err) => {
                alertService.error(err);
                this.loading.isActive = false;
            });
        },
        save: function () {
            try {
                const fd = new FormData();
                fd.append('banner_title', this.form.banner_title);
                fd.append('banner_description', this.form.banner_description);
                if (this.image) {
                    fd.append("banner_image", this.image);
                }
                this.loading.isActive = true;
                this.bannerStore.save({ form: fd }).then((res) => {
                    this.loading.isActive = false;
                    alertService.successFlip(1, this.$t("menu.banner"));
                    this.list();
                    this.image = "";
                    this.errors = {};
                    this.$refs.imageProperty.value = null;
                }).catch((err) => {
                    this.loading.isActive = false;
                    this.errors = err.response.data.errors;
                });
            } catch (err) {
                this.loading.isActive = false;
                alertService.error(err);
            }
        }
    }
};
</script>