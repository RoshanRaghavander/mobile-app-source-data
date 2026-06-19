import { defineStore } from "pinia";
import appService from "../services/appService";
import axios from "axios";

export const useItemStore = defineStore("item", {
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
                let url = "admin/item";
                if (payload) {
                    url = url + appService.requestHandler(payload);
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
        save: function (payload) {
            return new Promise((resolve, reject) => {
                let method = axios.post;
                let url = "/admin/item";
                if (this.temp.isEditing) {
                    method = axios.post;
                    url = `/admin/item/${this.temp.temp_id}`;
                }
                method(url, payload.form)
                    .then((res) => {
                        this.fetchLists(payload.search).then().catch();
                        this.temp.temp_id = null;
                        this.temp.isEditing = false;
                        resolve(res);
                    })
                    .catch((err) => {
                        reject(err);
                    });
            });
        },
        edit: function (payload) {
            this.temp.temp_id = payload;
            this.temp.isEditing = true;
        },
        destroy: function (payload) {
            return new Promise((resolve, reject) => {
                axios
                    .delete(`admin/item/${payload.id}`)
                    .then((res) => {
                        this.fetchLists(payload.search).then().catch();
                        resolve(res);
                    })
                    .catch((err) => {
                        reject(err);
                    });
            });
        },
        fetchShow: function (payload) {
            return new Promise((resolve, reject) => {
                axios
                    .get(`admin/item/show/${payload}`)
                    .then((res) => {
                        this.show = res.data.data;
                        resolve(res);
                    })
                    .catch((err) => {
                        reject(err);
                    });
            });
        },
        changeImage: function (payload) {
            return new Promise((resolve, reject) => {
                axios
                    .post(
                        `/admin/item/change-image/${payload.id}`,
                        payload.form,
                        {
                            headers: {
                                "Content-Type": "multipart/form-data",
                            },
                        }
                    )
                    .then((res) => {
                        this.show = res.data.data;
                        resolve(res);
                    })
                    .catch((err) => {
                        reject(err);
                    });
            });
        },
        reset: function () {
            return new Promise((resolve, reject) => {
                this.temp.temp_id = null;
                this.temp.isEditing = false;
                resolve();
            });
        },
        export: function (payload) {
            return new Promise((resolve, reject) => {
                let url = "admin/item/export";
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
        downloadSample: function () {
            return new Promise((resolve, reject) => {
                let url = "admin/item/download-sample/";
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
        import: function (payload) {
            return new Promise((resolve, reject) => {
                axios
                    .post("/admin/item/import/file", payload.form)
                    .then((res) => {
                        resolve(res);
                    })
                    .catch((err) => {
                        reject(err);
                    });
            });
        },
        details: function (payload) {
            return new Promise((resolve, reject) => {
                let url = `admin/item/details/${payload}`;
                axios
                    .get(url, payload)
                    .then((res) => {
                        resolve(res);
                    })
                    .catch((err) => {
                        reject(err);
                    });
            });
        },
    },
});
