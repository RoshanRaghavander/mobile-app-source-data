import { defineStore } from "pinia";
import axios from "axios";
import appService from "../services/appService";

export const useSubscriberStore = defineStore("subscriber", {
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
        fetchLists(payload) {
            return new Promise((resolve, reject) => {
                let url = "admin/subscriber";
                if (payload) {
                    url += appService.requestHandler(payload);
                }
                axios
                    .get(url)
                    .then((res) => {
                        if (
                            typeof payload.pinia === "undefined" ||
                            payload.pinia === true
                        ) {
                            this.lists = res.data.data;
                            this.pagination = res.data;
                            if (
                                typeof res.data.meta !== "undefined" &&
                                res.data.meta !== null
                            ) {
                                this.page = {
                                    from: res.data.meta.from,
                                    to: res.data.meta.to,
                                    total: res.data.meta.total,
                                };
                            }
                        }
                        resolve(res);
                    })
                    .catch((err) => {
                        reject(err);
                    });
            });
        },
        destroy: function (payload) {
            return new Promise((resolve, reject) => {
                axios
                    .delete(`admin/subscriber/${payload.id}`)
                    .then((res) => {
                        this.fetchLists(payload.search).then().catch();
                        resolve(res);
                    })
                    .catch((err) => {
                        reject(err);
                    });
            });
        },
        sendEmail(payload) {
            return new Promise((resolve, reject) => {
                axios.post('admin/subscriber/send-email', payload.form)
                    .then((res) => {
                        this.fetchLists(payload.search).then().catch();
                        resolve(res);
                    })
                    .catch((err) => {
                        reject(err);
                    });
            });
        },            
        export(payload) {
            let url = "admin/subscriber/export";
            if (payload) {
                url += appService.requestHandler(payload);
            }
            return axios.get(url, { responseType: "blob" });
        },
    },
});
