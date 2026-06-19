import { defineStore } from "pinia";
import axios from 'axios'

export const useTimezoneStore = defineStore("timezone", {
    state: () => ({
        lists: [],
    }),
    actions: {
        fetchLists: function () {
            return new Promise((resolve, reject) => {
                axios.get('admin/timezone').then((res) => {
                    this.lists = res.data.data;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        }
    },
});
