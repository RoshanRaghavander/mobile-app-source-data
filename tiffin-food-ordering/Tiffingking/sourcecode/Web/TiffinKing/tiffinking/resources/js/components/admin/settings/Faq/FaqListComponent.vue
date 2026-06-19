<template>
    <LoadingComponent :props="loading" />

    <div class="db-card db-tab-div active">
        <div class="db-card-header border-none">
            <h3 class="db-card-title">{{ $t("menu.faq") }}</h3>
            <div class="db-card-filter">
                <TableLimitComponent :method="list" :search="props.search" :page="paginationPage" />
                <FaqCreateComponent :props="props" />
            </div>
        </div>

        <div class="db-table-responsive">
            <table class="db-table stripe">
                <thead class="db-table-head">
                    <tr class="db-table-head-tr">
                        <th class="db-table-head-th"><i class="lab lab-list"></i>
                        </th>
                        <th class="db-table-head-th">
                            {{ $t("label.question") }}
                        </th>
                        <th class="db-table-head-th">
                            {{ $t("label.answer") }}
                        </th>
                        <th class="db-table-head-th">
                            {{ $t("label.status") }}
                        </th>
                        <th class="db-table-head-th">
                            {{ $t("label.action") }}
                        </th>
                    </tr>
                </thead>
                <draggable tag="tbody" class="db-table-body" v-if="faqs.length > 0" v-model="modelsortfaqs"
                    @end="sortFaq" :handle="'.drag-handle'">
                    <tr class="db-table-body-tr" v-for="faq in faqs" :key="faq">
                        <td class="db-table-body-td"><i class="lab lab-move cursor-move drag-handle"></i>
                        </td>
                        <td class="db-table-body-td">
                            {{ textShortener(faq.question) }}
                        </td>
                        <td class="db-table-body-td">
                            {{ textShortener(faq.answer) }}
                        </td>
                        <td class="db-table-body-td">
                            <span :class="statusClass(faq.status)">
                                {{ enums.statusEnumArray[faq.status] }}
                            </span>
                        </td>
                        <td class="db-table-body-td">
                            <div class="flex justify-start items-center sm:items-start sm:justify-start gap-1.5">
                                <SmViewComponent :link="'admin.settings.faq.show'" :id="faq.id" />
                                <SmModalEditComponent @click="edit(faq)" />
                                <SmDeleteComponent @click="destroy(faq.id)" />
                            </div>
                        </td>
                    </tr>
                </draggable>
                <draggable tag="tbody" class="db-table-body p-4 text-center w-full" v-else>
                    <tr class="db-table-body-tr">
                        <td colspan="5" class="db-table-body-td">
                            <div class="p-4">
                                <div class="w-full flex items-center justify-center mt-2 mb-3">
                                    <img class="max-w-[300px] w-full h-full"
                                        :src="ENV.API_URL + '/images/order/order-not-found.png'" alt="Not Found">
                                </div>
                                <span class="d-block text-lg">{{ $t('message.no_data_available') }}</span>
                            </div>
                        </td>
                    </tr>
                </draggable>
            </table>
        </div>

        <div class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-6"
            v-if="faqs.length > 0">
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
import FaqCreateComponent from "./FaqCreateComponent.vue";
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
import { useFaqStore } from "../../../../stores/faq";
import { VueDraggableNext } from 'vue-draggable-next';
import ENV from '../../../../config/env';

export default {
    name: "FaqListComponent",
    components: {
        TableLimitComponent,
        PaginationSMBox,
        PaginationBox,
        PaginationTextComponent,
        FaqCreateComponent,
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
                    question: "",
                    answer: "",
                    status: statusEnum.ACTIVE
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
            modelsortfaqs: [],
            faqStore: useFaqStore(),
        };
    },
    mounted() {
        this.list();
    },
    computed: {
        faqs: function () {
            return this.faqStore.lists;
        },
        pagination: function () {
            return this.faqStore.pagination;
        },
        paginationPage: function () {
            return this.faqStore.page;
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
            this.faqStore.fetchLists(this.props.search).then((res) => {
                this.modelsortfaqs = res.data.data;
                this.loading.isActive = false;
            }).catch((err) => {
                this.loading.isActive = false;
            });
        },
        edit: function (faq) {
            appService.modalShow();
            this.loading.isActive = true;
            this.faqStore.edit(faq.id);
            this.props.form = {
                question: faq.question,
                answer: faq.answer,
                status: faq.status
            };
            this.loading.isActive = false;
        },
        destroy: function (id) {
            appService.destroyConfirmation().then((res) => {
                try {
                    this.loading.isActive = true;
                    this.faqStore.destroy({ id: id, search: this.props.search }).then((res) => {
                        this.loading.isActive = false;
                        alertService.successFlip(null, this.$t("menu.faq"));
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
        sortFaq: function () {
            const sortedIds = this.modelsortfaqs.map(faq => faq.id);
            this.faqStore.sortFaq({
                form: { faqId: sortedIds },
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