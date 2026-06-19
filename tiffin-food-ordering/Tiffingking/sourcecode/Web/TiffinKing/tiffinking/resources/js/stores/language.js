import { defineStore } from "pinia";
import appService from "../services/appService";
import axios from 'axios'

export const useLanguageStore = defineStore("language", {
    state: () => ({
        lists: [],
        page: {},
        pagination: [],
        show: {},
        temp: {
            temp_id: null,
            isEditing: false,
        },
        fileList: [],
        fileText: {}
    }),
    actions: {
        fetchLists: function (payload) {
            return new Promise((resolve, reject) => {
                let url = "admin/setting/language";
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
                let url = "/admin/setting/language";
                if (this.temp.isEditing) {
                    method = axios.post;
                    url = `/admin/setting/language/update/${this.temp.temp_id}`;
                }
                method(url, payload.form).then((res) => {
                    this.fetchLists(payload.search).then().catch();
                    this.temp.temp_id = null;
                    this.temp.isEditing = false;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        edit: function (payload) {
            return new Promise((resolve, reject) => {
                this.temp.temp_id = payload;
                this.temp.isEditing = true;
                resolve();
            })
        },
        destroy: function (payload) {
            return new Promise((resolve, reject) => {
                axios.delete(`admin/setting/language/${payload.id}`).then((res) => {
                    this.fetchLists(payload.search).then().catch();
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        fetchShow: function (payload) {
            return new Promise((resolve, reject) => {
                axios.get(`admin/setting/language/show/${payload}`).then((res) => {
                    this.show = res.data.data;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        fetchFileList: function (payload) {
            return new Promise((resolve, reject) => {
                let url = `/admin/setting/language/file-list/${payload}`;
                axios.get(url).then((res) => {
                    this.fileList = res.data.data;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        fetchFileText: function (payload) {
            return new Promise((resolve, reject) => {
                let url = `/admin/setting/language/file-text`;
                axios.post(url, payload).then((res) => {
                    this.fileText = res.data;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        fileStore: function (payload) {
            return new Promise((resolve, reject) => {
                let url = `/admin/setting/language/file-text/store`;
                axios.post(url, payload).then((res) => {
                    this.fileText = {};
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
    },
});
