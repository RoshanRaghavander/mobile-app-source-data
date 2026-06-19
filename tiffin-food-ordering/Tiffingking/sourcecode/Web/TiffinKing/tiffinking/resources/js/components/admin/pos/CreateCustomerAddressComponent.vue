<template>
    <LoadingComponent :props="loading" />
    <div id="addressModal" class="modal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 class="modal-title">{{ $t("label.delivery_address") }}</h3>
                <button class="close-modal lab-close-circle-line text-negative text-base" @click="reset"></button>
            </div>
            <div class="modal-body">
                <form @submit.prevent="save">
                    <div class="row">
                        <div class="col-12">
                            <label class="text-xs capitalize mb-1 text-heading db-field-title required"
                                for="address_name">{{
                                    $t('label.house_office_name')
                                }}</label>
                            <input type="text" v-model="props.form.name" id="address_name"
                                v-bind:class="errors.name ? 'invalid' : ''"
                                class="w-full h-12 text-sm rounded-lg border px-4 text-heading border-[#D9DBE9]">
                            <small class="db-field-alert" v-if="errors.name">{{ errors.name[0] }}</small>
                        </div>
                        <div class="col-12">
                            <label class="text-xs capitalize mb-1 text-heading db-field-title required" for="address">{{
                                $t('label.full_address')
                                }}</label>
                            <input type="text" v-model="props.form.address" id="address"
                                v-bind:class="errors.address ? 'invalid' : ''"
                                class="w-full h-12 text-sm rounded-lg border px-4 text-heading border-[#D9DBE9]">
                            <small class="db-field-alert" v-if="errors.address">{{ errors.address[0] }}</small>
                        </div>
                        <div class="col-12 sm:col-6">
                            <label class="text-xs capitalize mb-1 text-heading db-field-title required" for="area">{{
                                $t('label.area')
                            }}</label>
                            <vue-select v-bind:class="errors.area_id ? 'invalid' : ''"
                                class="w-full h-12 text-sm rounded-lg border px-4 text-heading border-[#D9DBE9] f-b-custom-select"
                                id="area" v-model="props.form.area_id" :options="deliveryAreas" label-by="name"
                                value-by="id" :closeOnSelect="true" :searchable="true" :clearOnClose="true"
                                placeholder="--" search-placeholder="--" />
                            <small class="db-field-alert" v-if="errors.area_id">{{ errors.area_id[0] }}</small>
                        </div>
                        <div class="col-12 sm:col-6">
                            <label class="text-xs capitalize mb-1 text-heading db-field-title required"
                                for="address_phone">{{
                                    $t('label.phone_number')
                                }}</label>

                            <div class="col-12 w-full h-12 rounded-lg border px-4 flex items-center border-[#D9DBE9]"
                                v-bind:class="errors.phone ? 'invalid' : ''">
                                <div class="w-fit flex-shrink-0 dropdown-group">
                                    <button type="button" class="flex items-center gap-1 dropdown-btn">
                                        {{ props.flag }}
                                        <span class="whitespace-nowrap flex-shrink-0 text-xs">
                                            {{ props.form.country_code }}
                                        </span>
                                        <input type="hidden" v-model="props.form.country_code">
                                    </button>
                                </div>
                                <input id="address_phone" type="text" v-on:keypress="phoneNumber($event)"
                                    v-model="props.form.phone" class="pl-4 text-sm w-full h-full text-heading">
                            </div>
                            <small class="db-field-alert" v-if="errors.phone">{{ errors.phone[0] }}</small>
                        </div>
                        <div class="form-col-12">
                            <div class="modal-btns">
                                <button type="button" class="modal-btn-outline modal-close" @click="reset">
                                    <i class="lab lab-close"></i>
                                    <span>{{ $t("button.close") }}</span>
                                </button>

                                <button type="submit" class="db-btn py-2 text-white bg-primary">
                                    <i class="lab lab-save"></i>
                                    <span>{{ $t("button.save") }}</span>
                                </button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
<script>
import SmModalCreateComponent from "../components/buttons/SmModalCreateComponent.vue";
import LoadingComponent from "../components/LoadingComponent.vue";
import appService from "../../../services/appService";
import alertService from "../../../services/alertService";
import { useFrontendDeliveryAreaStore } from "../../../stores/frontend/frontendDeliveryArea";
import { useUserStore } from "../../../stores/user";

export default {
    name: "CreateCustomerAddressComponent",
    components: { SmModalCreateComponent, LoadingComponent },
    props: {
        props: Object,
        areaId: Number
    },
    data() {
        return {
            loading: {
                isActive: false,
            },
            errors: {},
            frontendDeliveryAreaStore: useFrontendDeliveryAreaStore(),
            userStore: useUserStore(),
        };
    },
    computed: {
        addButton: function () {
            return { title: this.$t('button.add_address') };
        },
        deliveryAreas: function () {
            return this.frontendDeliveryAreaStore.lists;
        },
    },
    methods: {
        phoneNumber(e) {
            return appService.phoneNumber(e);
        },
        reset: function () {
            appService.modalHide();
            this.userStore.resetTemp();
            this.errors = {};
            this.$props.props.form.name = "";
            this.$props.props.form.address = "";
            this.$props.props.form.area_id = null;
            this.$props.props.form.phone = "";
            this.$props.props.form.user_id = this.props.form.user_id;
        },
        save: function () {
            try {
                const tempId = this.userStore.temp.temp_id;
                this.loading.isActive = true;
                this.userStore.saveAddress({
                    form: this.props.form,
                    id: this.props.form.user_id,
                }).then((res) => {
                    appService.modalHide();
                    this.loading.isActive = false;
                    alertService.successFlip(tempId === null ? 0 : 1, this.$t("label.address"));
                    this.userStore.fetchAddressLists({ id: this.props.form.user_id }).then(res => {
                        this.loading.isActive = false;
                        this.$emit("update:areaId", res.data.data.area_id);
                    }).catch((err) => {
                        this.loading.isActive = false;
                    });
                    this.$props.props.form.name = "";
                    this.$props.props.form.address = "";
                    this.$props.props.form.area_id = null;
                    this.$props.props.form.phone = "";
                    this.$props.props.form.user_id = this.props.form.user_id;



                    this.errors = {};
                }).catch((err) => {
                    this.loading.isActive = false;
                    this.errors = err.response.data.errors;
                });
            } catch (err) {
                this.loading.isActive = false;
                alertService.error(err);
            }
        },
    },
};
</script>