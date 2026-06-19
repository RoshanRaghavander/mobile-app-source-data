<template>
    <LoadingComponent :props="loading" />

    <div id="company" class="db-card db-tab-div active">
        <div class="db-card-header">
            <h3 class="db-card-title">{{ $t("menu.about_us") }}</h3>
        </div>
        <div class="db-card-body">
            <form @submit.prevent="save">
                <div class="form-row">
                    <div class="form-col-12 sm:form-col-6">
                        <label for="about_us_details_page_id" class="db-field-title required">
                            {{ $t("label.about_us_details_page") }}
                        </label>
                        <vue-select class="db-field-control f-b-custom-select" id="about_us_details_page_id"
                            v-bind:class="errors.about_us_details_page_id ? 'invalid' : ''"
                            v-model="form.about_us_details_page_id" :options="pages" label-by="title" value-by="id"
                            :closeOnSelect="true" :searchable="true" :clearOnClose="true" placeholder="--"
                            search-placeholder="--" />
                        <small class="db-field-alert" v-if="errors.about_us_details_page_id">
                            {{ errors.about_us_details_page_id[0] }}
                        </small>
                    </div>
                    <div class="form-col-12 sm:form-col-6">
                        <label for="name" class="db-field-title required">
                            {{ $t("label.title") }}
                        </label>
                        <input v-model="form.about_us_title" v-bind:class="errors.about_us_title ? 'invalid' : ''"
                            type="text" id="name" class="db-field-control" />
                        <small class="db-field-alert" v-if="errors.about_us_title">{{ errors.about_us_title[0]
                            }}</small>
                    </div>

                    <div class="form-col-12 sm:form-col-12">
                        <label for="name" class="db-field-title required">
                            {{ $t("label.description") }}
                        </label>
                        <input v-model="form.about_us_description"
                            v-bind:class="errors.about_us_description ? 'invalid' : ''" type="text" id="name"
                            class="db-field-control" />
                        <small class="db-field-alert" v-if="errors.about_us_description">{{
                            errors.about_us_description[0] }}</small>
                    </div>

                    <div class="form-col-12 sm:form-col-6">
                        <label for="about_us_image" class="db-field-title required">
                            {{ $t("label.image") }} (480px,400px)
                        </label>
                        <input @change="changeImage" v-bind:class="errors.about_us_image ? 'invalid' : ''" id="image"
                            type="file" class="db-field-control" ref="imageProperty"
                            accept="image/png, image/jpeg, image/jpg" />
                        <small class="db-field-alert" v-if="errors.about_us_image">{{
                            errors.about_us_image[0]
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
import { useAboutUsStore } from "../../../../stores/aboutUs";
import { usePageStore } from "../../../../stores/page";
import statusEnum from "../../../../enums/modules/statusEnum";

export default {
    name: "AboutUsComponent",
    components: { LoadingComponent },
    data() {
        return {
            loading: {
                isActive: false
            },
            form: {
                about_us_title: "",
                about_us_description: "",
                about_us_details_page_id: null
            },
            image: "",
            image_reader: "",
            errors: {},
            aboutUsStore: useAboutUsStore(),
            PageStore: usePageStore(),
        };
    },
    computed: {
        pages() {
            return this.PageStore.lists;
        },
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
            this.PageStore.fetchLists({ order_column: "id", order_type: "asc", status: statusEnum.ACTIVE });
            this.aboutUsStore.fetchLists().then((res) => {
                this.form.about_us_title = res.data.data.title;
                this.form.about_us_description = res.data.data.description;
                this.form.about_us_details_page_id = res.data.data.details_page_id ? parseInt(res.data.data.details_page_id) : null;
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
                fd.append('about_us_details_page_id', this.form.about_us_details_page_id ? this.form.about_us_details_page_id : '');
                fd.append('about_us_title', this.form.about_us_title);
                fd.append('about_us_description', this.form.about_us_description);
                if (this.image) {
                    fd.append("about_us_image", this.image);
                }
                this.loading.isActive = true;
                this.aboutUsStore.save({ form: fd }).then((res) => {
                    this.loading.isActive = false;
                    alertService.successFlip(1, this.$t("menu.about_us"));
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