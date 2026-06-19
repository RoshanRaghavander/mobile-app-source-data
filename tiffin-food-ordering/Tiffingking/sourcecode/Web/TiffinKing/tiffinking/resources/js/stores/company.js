import { defineStore } from "pinia";
import axios from 'axios'

export const useCompanyStore = defineStore("company", {
    state: () => ({
        lists: [],
    }),
    actions: {
        fetchLists: function () {
            return new Promise((resolve, reject) => {
                axios.get('admin/setting/company').then((res) => {
                    this.lists = res.data.data;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        save: function (payload) {
            return new Promise((resolve, reject) => {
                axios.put(`/admin/setting/company`, payload).then(res => {
                    this.lists = payload;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        }
    },
});
