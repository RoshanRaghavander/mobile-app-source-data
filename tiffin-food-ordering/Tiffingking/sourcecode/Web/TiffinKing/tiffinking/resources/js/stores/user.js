import axios from 'axios'
import { defineStore } from "pinia";
import appService from "../services/appService";

export const useUserStore = defineStore("user", {
    state: () => ({
        lists: [],
        page: {},
        pagination: [],
        addressList: {},
        temp: {
            temp_id: null,
            isEditing: false,
        },
    }),
    actions: {
        fetchLists(payload) {
            return new Promise((resolve, reject) => {
                let url = 'admin/users';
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
                    }).catch((err) => {
                        reject(err);
                    });
            });
        },
        save(payload) {
            return new Promise((resolve, reject) => {
                let method = axios.post;
                let url = "admin/users";
                if (this.temp.isEditing) {
                    url = `admin/users/${this.temp.temp_id}`;
                }
                method(url, payload.form)
                    .then((res) => {
                        this.fetchLists(payload.search)
                            .then(() => {
                                this.temp.temp_id = null;
                                this.temp.isEditing = false;
                                resolve(res);
                            })
                            .catch(reject);
                    }).catch(reject);
            });
        },
        fetchAddressLists: function (payload) {
            return new Promise((resolve, reject) => {
                let url = `admin/users/address/${payload.id}`;
                axios.get(url).then((res) => {
                    this.addressList = res.data.data;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        saveAddress: function (payload) {
            return new Promise((resolve, reject) => {
                let method = axios.post;
                let url = `/admin/users/address/${payload.id}`;
                if (this.temp.isEditing) {
                    method = axios.put;
                    url = `/admin/users/address/${payload.id}/${this.temp.temp_id}`;
                }
                method(url, payload.form).then(res => {
                    this.addressList = res.data.data;
                    this.temp.temp_id = null;
                    this.temp.isEditing = false;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        setTemp(payload) {
            this.temp.temp_id = payload;
            this.temp.isEditing = true;
        },
        resetTemp() {
            this.temp.temp_id = null;
            this.temp.isEditing = false;
        },
    },
});
