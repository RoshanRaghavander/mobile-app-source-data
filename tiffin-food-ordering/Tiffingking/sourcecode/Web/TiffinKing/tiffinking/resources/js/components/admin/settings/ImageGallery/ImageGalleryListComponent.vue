<template>
    <LoadingComponent :props="loading" />

    <div class="db-card db-tab-div active">
        <div class="db-card-header border-none">
            <h3 class="db-card-title">{{ $t("menu.image_gallery") }}</h3>
            <div class="db-card-filter">
                <TableLimitComponent :method="list" :search="props.search" :page="paginationPage" />
                <ImageGalleryCreateComponent :props="props" />
            </div>
        </div>

        <div class="db-table-responsive">
            <table class="db-table stripe">
                <thead class="db-table-head">
                    <tr class="db-table-head-tr">
                        <th class="db-table-head-th"><i class="lab lab-list"></i></th>
                        <th class="db-table-head-th">
                            {{ $t("label.title") }}
                        </th>
                        <th class="db-table-head-th">
                            {{ $t("label.status") }}
                        </th>
                        <th class="db-table-head-th">
                            {{ $t("label.action") }}
                        </th>
                    </tr>
                </thead>
                <draggable tag="tbody" class="db-table-body" v-if="imageGalleries.length > 0"
                    v-model="modelsortImageGalleries" @end="sortImageGallery" :handle="'.drag-handle'">
                    <tr class="db-table-body-tr" v-for="imageGallery in imageGalleries" :key="imageGallery">
                        <td class="db-table-body-td"><i class="lab lab-move cursor-move drag-handle"></i></td>
                        <td class="db-table-body-td">
                            {{ textShortener(imageGallery.title) }}
                        </td>
                        <td class="db-table-body-td">
                            <span :class="statusClass(imageGallery.status)">
                                {{ enums.statusEnumArray[imageGallery.status] }}
                            </span>
                        </td>
                        <td class="db-table-body-td">
                            <div class="flex justify-start items-center sm:items-start sm:justify-start gap-1.5">
                                <SmViewComponent :link="'admin.settings.imageGallery.show'" :id="imageGallery.id" />
                                <SmModalEditComponent @click="edit(imageGallery)" />
                                <SmDeleteComponent @click="destroy(imageGallery.id)" />
                            </div>
                        </td>
                    </tr>
                </draggable>
                <draggable tag="tbody" class="db-table-body p-4 text-center w-full" v-else>
                    <tr class="db-table-body-tr">
                        <td colspan="4" class="db-table-body-td">
                            <div class="p-4">
                                <div class="w-full flex items-center justify-center mt-2 mb-3">
                                    <img class="max-w-[300px] w-full h-full"
                                        :src="ENV.API_URL + '/images/order/order-not-found.png'" alt="Not Found">
                                </div>
                                <span class="d-block text-lg text-[#6E7191]">{{ $t('message.no_data_available') }}</span>
                            </div>
                        </td>
                    </tr>
                </draggable>
            </table>
        </div>
        <div class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-6"
            v-if="imageGalleries.length > 0">
            <PaginationSMBox :pagination="pagination" :method="list" />
            <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                <PaginationTextComponent :props="{ page: paginationPage }" />
                <PaginationBox :pagination="pagination" :method="list" />
            </div>
        </div>
    </div>
</template>

<script>
import LoadingComponent from "../../components/LoadingComponent.vue";
import ImageGalleryCreateComponent from "./ImageGalleryCreateComponent.vue";
import alertService from "../../../../services/alertService";
import PaginationTextComponent from "../../components/pagination/PaginationTextComponent.vue";
import PaginationBox from "../../components/pagination/PaginationBox.vue";
import PaginationSMBox from "../../components/pagination/PaginationSMBox.vue";
import appService from "../../../../services/appService";
import statusEnum from "../../../../enums/modules/statusEnum";
import TableLimitComponent from "../../components/TableLimitComponent.vue";
import SmDeleteComponent from "../../components/buttons/SmDeleteComponent.vue";
import SmModalEditComponent from "../../components/buttons/SmModalEditComponent.vue";
import SmViewComponent from "../../components/buttons/SmViewComponent.vue";
import { VueDraggableNext } from 'vue-draggable-next';
import { useImageGalleryStore } from "../../../../stores/imageGallery";
import ENV from '../../../../config/env';

export default {
    name: "ImageGalleryListComponent",
    components: {
        TableLimitComponent,
        PaginationSMBox,
        PaginationBox,
        PaginationTextComponent,
        ImageGalleryCreateComponent,
        LoadingComponent,
        SmDeleteComponent,
        SmModalEditComponent,
        SmViewComponent,
        draggable: VueDraggableNext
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
            props: {
                form: {
                    title: "",
                    status: statusEnum.ACTIVE,
                },
                search: {
                    paginate: 1,
                    page: 1,
                    per_page: 10,
                    order_column: 'sort',
                    order_type: 'asc'
                }
            },
            ENV: ENV,
            modelsortImageGalleries: [],
            imageGalleryStore: useImageGalleryStore(),
        };
    },
    mounted() {
        this.list();
    },
    computed: {
        imageGalleries: function () {
            return this.imageGalleryStore.lists;
        },
        pagination: function () {
            return this.imageGalleryStore.pagination;
        },
        paginationPage: function () {
            return this.imageGalleryStore.page;
        }
    },
    methods: {
        statusClass: function (status) {
            return appService.statusClass(status);
        },
        textShortener: function (text, number = 30) {
            return appService.textShortener(text, number);
        },
        list: function (page = 1) {
            this.loading.isActive = true;
            this.props.search.page = page;
            this.imageGalleryStore.fetchLists(this.props.search).then((res) => {
                this.modelsortImageGalleries = res.data.data;
                this.loading.isActive = false;
            }).catch((err) => {
                this.loading.isActive = false;
            });
        },
        edit: function (imageGallery) {
            appService.modalShow();
            this.loading.isActive = true;
            this.imageGalleryStore.edit(imageGallery.id);
            this.props.form = {
                title: imageGallery.title,
                status: imageGallery.status,
            };
            this.loading.isActive = false;
        },
        destroy: function (id) {
            appService.destroyConfirmation().then((res) => {
                try {
                    this.loading.isActive = true;
                    this.imageGalleryStore.destroy({ id: id, search: this.props.search }).then((res) => {
                        this.loading.isActive = false;
                        alertService.successFlip(null, this.$t("menu.image_gallery"));
                    }).catch((err) => {
                        this.loading.isActive = false;
                        alertService.error(err.response.data.message);
                    });
                } catch (err) {
                    this.loading.isActive = false;
                    alertService.error(err.response.data.message);
                }
            }).catch((err) => {
                this.loading.isActive = false;
            });
        },
        sortImageGallery: function () {
            const sortedIds = this.modelsortImageGalleries.map(imageGallery => imageGallery.id);
            this.imageGalleryStore.sortImageGallery({
                form: { imageGalleryId: sortedIds },
                search: this.props.search
            }).then((res) => {
                this.list();
            }).catch((err) => {
                alertService.error(err.response.data.message);
            })
        }
    }
};
</script>