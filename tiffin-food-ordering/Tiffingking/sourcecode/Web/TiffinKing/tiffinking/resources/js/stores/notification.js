import { defineStore } from "pinia";
import appService from "../services/appService";
import axios from 'axios'


export const useNotificationStore = defineStore("notification", {
    state: () => ({
        lists: [],
        temp: {
            temp_id: null,
            isEditing: false,
        },
    }),

    actions: {
        fetchLists: function () {
            return new Promise((resolve, reject) => {
                axios.get("admin/setting/notification")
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
                axios.post(`/admin/setting/notification`, payload.form).then((res) => {
                    this.fetchLists(payload.search).then().catch();
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
    },
});
