import { defineStore } from "pinia";
import appService from "../services/appService";
import axios from 'axios'

export const useItemCategoryStore = defineStore("itemCategory", {
    state: () => ({
        lists: [],
        page: {},
        pagination: [],
        show: {},
        temp: {
            temp_id: null,
            isEditing: false,
        }
    }),
    actions: {
        fetchLists: function (payload) {
            return new Promise((resolve, reject) => {
                let url = 'admin/setting/item-category';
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
        save: function (payload) {
            return new Promise((resolve, reject) => {
                let method = axios.post;
                let url = '/admin/setting/item-category';
                if (this.temp.isEditing) {
                    method = axios.post;
                    url = `/admin/setting/item-category/${this.temp.temp_id}`;
                }
                method(url, payload.form).then(res => {
                    this.fetchLists(payload.search).then().catch();
                    this.lists = res.data.data;
                    this.temp.temp_id = null;
                    this.temp.isEditing = false;
                    resolve(res);
                }).catch((err) => {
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
                axios.delete(`admin/setting/item-category/${payload.id}`).then((res) => {
                    this.fetchLists(payload.search).then().catch();
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        fetchShow: function (payload) {
            return new Promise((resolve, reject) => {
                axios.get(`admin/setting/item-category/show/${payload}`).then((res) => {
                    this.show = res.data.data;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        sortCategory: function (payload) {
            return new Promise((resolve, reject) => {
                let method = axios.post;
                let url = '/admin/setting/item-category/sort/category';
                method(url, payload.form).then(res => {
                    this.fetchLists(payload.search).then().catch();
                    this.temp.temp_id = null;
                    this.temp.isEditing = false;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        export: function (payload) {
            return new Promise((resolve, reject) => {
                let url = 'admin/setting/item-category/export';
                if (payload) {
                    url = url + appService.requestHandler(payload);
                }
                axios.get(url, { responseType: 'blob' }).then((res) => {
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        downloadSample: function () {
            return new Promise((resolve, reject) => {
                let url = 'admin/setting/item-category/download-sample/';
                axios.get(url, { responseType: 'blob' }).then((res) => {
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        import: function (payload) {
            return new Promise((resolve, reject) => {
                axios.post('/admin/setting/item-category/import/file', payload.form).then((res) => {
                    resolve(res);
                }).catch((err) => {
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
    }
});
