import { defineStore } from "pinia";
import axios from "axios";
import appService from "../../services/appService";

export const useFrontendSocialLoginStore = defineStore("frontendSocialLogin", {
    state: () => ({
        lists: [],
        page: {},
        pagination: [],
    }),

    getters: {
        getLists: (state) => state.lists,
        getPagination: (state) => state.pagination,
        getPage: (state) => state.page,
    },

    actions: {
        async fetchLists(payload) {
            try {
                let url = "frontend/social-login";

                if (payload) {
                    url = url + appService.requestHandler(payload);
                }

                const res = await axios.get(url);

                if (
                    typeof payload?.vuex === "undefined" ||
                    payload?.vuex === true
                ) {
                    this.lists = res.data.data;

                    if (res.data.meta) {
                        this.page = {
                            from: res.data.meta.from,
                            to: res.data.meta.to,
                            total: res.data.meta.total,
                        };
                    }

                    this.pagination = res.data;
                }

                return res;
            } catch (err) {
                throw err;
            }
        },

        async socialLogin(provider) {
            try {
                const res = await axios.get(`auth/login/${provider}`);

                return res;
            } catch (err) {
                throw err;
            }
        },
    },
});
