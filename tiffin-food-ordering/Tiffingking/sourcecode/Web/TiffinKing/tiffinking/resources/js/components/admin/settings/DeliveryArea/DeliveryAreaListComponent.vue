<template>
    <LoadingComponent :props="loading" />

    <div class="db-card db-tab-div active">
        <div class="db-card-header border-none">
            <h3 class="db-card-title">{{ $t("menu.delivery_areas") }}</h3>
            <div class="db-card-filter">
                <TableLimitComponent :method="list" :search="props.search" :page="paginationPage" />
                <DeliveryAreaCreateComponent :props="props" />
            </div>
        </div>

        <div class="db-table-responsive">
            <table class="db-table stripe">
                <thead class="db-table-head">
                    <tr class="db-table-head-tr">
                        <th class="db-table-head-th">{{ $t("label.name") }}</th>
                        <th class="db-table-head-th">{{ $t("label.delivery_charge") }}</th>
                        <th class="db-table-head-th">{{ $t('label.status') }}</th>
                        <th class="db-table-head-th">
                            {{ $t("label.action") }}
                        </th>
                    </tr>
                </thead>
                <tbody class="db-table-body" v-if="deliveryAreas.length > 0">
                    <tr class="db-table-body-tr" v-for="deliveryArea in deliveryAreas" :key="deliveryArea">
                        <td class="db-table-body-td">
                            {{ deliveryArea.name }}
                        </td>
                        <td class="db-table-body-td">
                            {{ deliveryArea.flat_delivery_charge }}
                        </td>
                        <td class="db-table-body-td">
                            <span :class="statusClass(deliveryArea.status)">
                                {{ enums.statusEnumArray[deliveryArea.status] }}
                            </span>
                        </td>
                        <td class="db-table-body-td">
                            <div class="flex justify-start items-center sm:items-start sm:justify-start gap-1.5">
                                <SmIconSidebarModalEditComponent @click="edit(deliveryArea)" />
                                <SmIconDeleteComponent @click="destroy(deliveryArea.id)" />
                            </div>
                        </td>
                    </tr>
                </tbody>
                <tbody class="p-4 text-center w-full" v-else>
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
                </tbody>
            </table>
        </div>

        <div class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-6"
            v-if="deliveryAreas.length > 0">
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
import DeliveryAreaCreateComponent from "./DeliveryAreaCreateComponent.vue";
import alertService from "../../../../services/alertService";
import PaginationTextComponent from "../../components/pagination/PaginationTextComponent.vue";
import PaginationBox from "../../components/pagination/PaginationBox.vue";
import PaginationSMBox from "../../components/pagination/PaginationSMBox.vue";
import appService from "../../../../services/appService";
import TableLimitComponent from "../../components/TableLimitComponent.vue";
import SmIconSidebarModalEditComponent from "../../components/buttons/SmIconSidebarModalEditComponent.vue";
import SmIconDeleteComponent from "../../components/buttons/SmIconDeleteComponent.vue";
import statusEnum from "../../../../enums/modules/statusEnum";
import { useDeliveryAreaStore } from "../../../../stores/deliveryArea";
import ENV from '../../../../config/env';

export default {
    name: "DeliveryAreaListComponent",
    components: {
        TableLimitComponent,
        PaginationSMBox,
        PaginationBox,
        PaginationTextComponent,
        DeliveryAreaCreateComponent,
        LoadingComponent,
        SmIconSidebarModalEditComponent,
        SmIconDeleteComponent,
    },
    data() {
        return {
            loading: {
                isActive: false,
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
                    name: "",
                    delivery_charge: "",
                    status: statusEnum.ACTIVE,
                },
                search: {
                    paginate: 1,
                    page: 1,
                    per_page: 10,
                    order_column: "id",
                    order_type: "desc",
                },
                errors: {},
            },
            ENV: ENV,
            deliveryAreaStore: useDeliveryAreaStore(),
        };
    },

    mounted() {
        this.list();
    },
    computed: {
        deliveryAreas: function () {
            return this.deliveryAreaStore.lists;
        },
        pagination: function () {
            return this.deliveryAreaStore.pagination;
        },
        paginationPage: function () {
            return this.deliveryAreaStore.page;
        },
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
            this.deliveryAreaStore.fetchLists(this.props.search).then((res) => {
                this.loading.isActive = false;
            }).catch((err) => {
                this.loading.isActive = false;
            });
        },
        edit: function (deliveryArea) {
            appService.sideDrawerShow();
            this.loading.isActive = true;
            this.deliveryAreaStore.edit(deliveryArea.id);
            this.loading.isActive = false;
            this.props.errors = {};
            this.props.form = {
                name: deliveryArea.name,
                delivery_charge: deliveryArea.flat_delivery_charge,
                status: deliveryArea.status,
            };
        },
        destroy: function (id) {
            appService.destroyConfirmation().then((res) => {
                try {
                    this.loading.isActive = true;
                    this.deliveryAreaStore.destroy({
                        id: id,
                        search: this.props.search,
                    })
                        .then((res) => {
                            this.loading.isActive = false;
                            alertService.successFlip(
                                null,
                                this.$t("menu.delivery_areas")
                            );
                        })
                        .catch((err) => {
                            this.loading.isActive = false;
                            alertService.error(err.response.data.message);
                        });
                } catch (err) {
                    this.loading.isActive = false;
                    alertService.error(err.response.data.message);
                }
            })
                .catch((err) => {
                    this.loading.isActive = false;
                });
        },
    },
};
</script>