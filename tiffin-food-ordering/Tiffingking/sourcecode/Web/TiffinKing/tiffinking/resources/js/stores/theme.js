import axios from "axios";
import { defineStore } from "pinia";

export const useThemeStore = defineStore('theme', {
    state: () => ({
        lists: []
    }),

    actions: {
        fetchLists: function () {
            return new Promise((resolve, reject) => {
                axios.get("admin/setting/theme").then((res) => {
                    this.lists = res.data.data;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },

        save: function (payload) {
            return new Promise((resolve, reject) => {
                axios.post("/admin/setting/theme", payload.form, {
                    headers: {
                        "Content-Type": "multipart/form-data"
                    }
                }).then((res) => {
                    this.lists = res.data.data
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                })
            });
        }
    },
});
