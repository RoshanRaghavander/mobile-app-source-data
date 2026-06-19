import { defineStore } from "pinia";
import axios from 'axios'

export const useBannerStore = defineStore("banner", {
    state: () => ({
        lists: [],
    }),
    actions: {
        fetchLists: function () {
            return new Promise((resolve, reject) => {
                axios.get("admin/setting/banner").then((res) => {
                    this.lists = res.data.data;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        save: function (payload) {
            return new Promise((resolve, reject) => {
                let method = axios.post;
                let url = "/admin/setting/banner";
                method(url, payload.form).then((res) => {
                    this.lists = payload;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        }
    }
});
