import { defineStore } from "pinia";
import axios from 'axios'

export const useSocialMediaStore = defineStore("socialMedia", {
    state: () => ({
        lists: [],
    }),

    actions: {
        fetchLists: function () {
            return new Promise((resolve, reject) => {
                axios
                    .get("admin/setting/social-media")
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
                axios.put(`/admin/setting/social-media`, payload).then(res => {
                    this.lists = payload;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        }
    },
});
