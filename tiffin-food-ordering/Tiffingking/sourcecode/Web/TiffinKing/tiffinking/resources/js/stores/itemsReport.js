import axios from "axios";
import { defineStore } from "pinia";
import appService from "../services/appService";

export const useItemReportStore = defineStore("itemReport", {
    state: () => ({
        lists: [],
        page: {},
        pagination: [],
        show: {},
        temp: {
            temp_id: null,
            isEditing: false,
        },
    }),
    actions: {
        fetchLists: function (payload) {
            return new Promise((resolve, reject) => {
                let url = 'admin/items-report';
                if (payload) {
                    url = url + appService.requestHandler(payload);
                }
                axios.get(url).then((res) => {
                    if (typeof payload.pinia === "undefined" || payload.pinia === true) {
                        this.lists = res.data.data;
                        this.pagination = res.data;
                        if (typeof res.data.meta !== "undefined" && res.data.meta !== null) {
                            this.page = {
                                from: res.data.meta.from,
                                to: res.data.meta.to,
                                total: res.data.meta.total,
                            };
                        }
                    }
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        export: function (payload) {
            return new Promise((resolve, reject) => {
                let url = "admin/items-report/export";
                if (payload) {
                    url = url + appService.requestHandler(payload);
                }
                axios
                    .get(url, { responseType: "blob" })
                    .then((res) => {
                        resolve(res);
                    })
                    .catch((err) => {
                        reject(err);
                    });
            });
        },
        mutations: {
            lists: function (state, payload) {
                state.lists = payload;
            },
            pagination: function (state, payload) {
                state.pagination = payload;
            },
            page: function (state, payload) {
                if (typeof payload !== "undefined" && payload !== null) {
                    state.page = {
                        from: payload.from,
                        to: payload.to,
                        total: payload.total,
                    };
                }
            },
        },
    },
});
