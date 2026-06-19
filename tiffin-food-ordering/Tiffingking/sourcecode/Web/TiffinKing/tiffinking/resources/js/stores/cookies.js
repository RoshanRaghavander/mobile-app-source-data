import { defineStore } from "pinia";
import axios from 'axios'

export const useCookiesStore = defineStore("cookies", {
    state: () => ({
        lists: [],
    }),

    actions: {
        fetchLists: function () {
            return new Promise((resolve, reject) => {
                axios
                    .get("admin/setting/cookies")
                    .then((res) => {
                        this.lists = res.data.data;
                        resolve(res);
                    })
                    .catch((err) => {
                        reject(err);
                    });
            });
        },

        save: function (payload) {
            return new Promise((resolve, reject) => {
                axios.put(`/admin/setting/cookies`, payload).then(res => {
                    this.lists = payload;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        }
    },
});
