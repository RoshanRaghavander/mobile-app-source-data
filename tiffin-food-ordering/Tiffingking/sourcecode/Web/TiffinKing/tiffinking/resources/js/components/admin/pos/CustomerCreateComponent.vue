<template>
    <LoadingComponent :props="loading" />

    <div id="addCustomer" class="modal">
        <div class="modal-dialog">
            <div class="modal-header pb-3 border-b border-[#D9DBE9]">
                <h3 class="capitalize font-medium">{{ $t('button.add_customer') }}</h3>
                <button @click="resetCustomer"
                    class="close-modal lab-close-circle-line text-negative text-base"></button>
            </div>
            <div class="modal-body">
                <form @submit.prevent="saveCustomer">
                    <div class="row mb-3">
                        <div class="col-12 sm:col-6">
                            <label class="db-field-title required">{{ $t("label.name") }}</label>
                            <input type="text" v-model="props.form.name" v-bind:class="errors.name ? 'invalid' : ''"
                                id="name"
                                class="w-full h-12 text-sm rounded-lg border px-4 text-heading border-[#D9DBE9]" />
                            <small class="db-field-alert" v-if="errors.name">{{
                                errors.name[0]
                            }}</small>
                        </div>
                        <div class="col-12 sm:col-6">
                            <label for="phone" class="db-field-title">{{ $t("label.phone") }}</label>
                            <div :class="errors.phone ? 'invalid' : ''"
                                class="w-full h-12 rounded-lg border px-4 flex items-center border-[#D9DBE9]">
                                <div class="w-fit flex-shrink-0 dropdown-group">
                                    <button type="button" class="flex items-center gap-1 dropdown-btn">
                                        {{ props.flag }}
                                        <span class="whitespace-nowrap flex-shrink-0 text-xs">
                                            {{
                                                props.form.country_code
                                            }}
                                        </span>
                                        <input type="hidden" v-model="props.form.country_code
                                            " />
                                    </button>
                                </div>
                                <input v-model="props.form.phone" v-on:keypress="phoneNumber($event)"
                                    v-bind:class="errors.phone ? 'invalid' : ''" type="text" id="phone"
                                    class="pl-2 text-sm w-full h-full" />
                            </div>
                            <small class="db-field-alert" v-if="errors.phone">
                                {{ errors.phone[0] }}
                            </small>
                        </div>
                        <div class="col-12 sm:col-6">
                            <label class="db-field-title required">{{ $t("label.email") }}</label>
                            <input type="email" id="email" v-model="props.form.email"
                                v-bind:class="errors.email ? 'invalid' : ''"
                                class="w-full h-12 text-sm rounded-lg border px-4 text-heading border-[#D9DBE9]" />
                            <small class="db-field-alert" v-if="errors.email">{{
                                errors.email[0]
                            }}</small>
                        </div>
                        <div class="col-12 sm:col-6">
                            <label for="password" class="db-field-title required">{{ $t("label.password") }}</label>
                            <input v-model="props.form.password" v-bind:class="errors.password ? 'invalid' : ''"
                                type="text" id="password"
                                class="w-full h-12 text-sm rounded-lg border px-4 text-heading border-[#D9DBE9]"
                                autocomplete="off" />
                            <small class="db-field-alert" v-if="errors.password">{{ errors.password[0] }}</small>
                        </div>
                        <input type="hidden" v-model="props.form.password_confirmation" />
                    </div>
                    <button type="submit"
                        class="rounded-3xl text-base py-3 px-3 font-medium w-full text-white bg-primary">
                        {{ $t('button.add_customer') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</template>
<script>
import LoadingComponent from "../components/LoadingComponent.vue";
import appService from "../../../services/appService";
import alertService from "../../../services/alertService";
import statusEnum from "../../../enums/modules/statusEnum";
import { useUserStore } from "../../../stores/user";

export default {
    name: "CustomerCreateComponent",
    components: { LoadingComponent },
    props: {
        props: Object,
        customerId: Number
    },
    data() {
        return {
            loading: {
                isActive: false,
            },
            errors: {},
            userStore: useUserStore(),
        };
    },
    computed: {
        setting: function () {
            return this.frontendSettingStore.lists;
        },
    },
    mounted() {
    },
    methods: {
        phoneNumber(e) {
            return appService.phoneNumber(e);
        },
        resetCustomer: function () {
            appService.modalHide("#addCustomer");
            this.userStore.resetTemp();
            this.errors = {};
            this.$props.props.form = {
                name: "",
                email: "",
                phone: "",
                password: "123456",
                password_confirmation: "123456",
                status: statusEnum.ACTIVE,
                country_code: this.$props.props.form.country_code,
            };
        },
        saveCustomer: function () {
            try {
                this.loading.isActive = true;
                this.userStore.save(this.props)
                    .then((res) => {
                        appService.modalHide("#addCustomer");
                        alertService.successFlip(0, this.$t("menu.customers"));
                        this.userStore.fetchLists({
                            order_column: "id",
                            order_type: "asc",
                            status: statusEnum.ACTIVE
                        }).then((customerResponse) => {
                            this.loading.isActive = false;
                            this.$emit("update:customerId", res.data.data.id);
                        }).catch((err) => {
                            this.loading.isActive = false;
                        });

                        this.$props.props.form = {
                            name: "",
                            email: "",
                            phone: "",
                            password: "123456",
                            password_confirmation: "123456",
                            status: statusEnum.ACTIVE,
                            country_code: this.$props.props.form.country_code,
                        };
                        this.errors = {};
                    })
                    .catch((err) => {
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