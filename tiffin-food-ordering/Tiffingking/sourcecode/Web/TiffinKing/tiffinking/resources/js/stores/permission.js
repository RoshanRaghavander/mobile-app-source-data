import { defineStore } from "pinia";
import appService from "../services/appService";
import axios from 'axios'


    export const usePermissionsStore = defineStore("permission", {
    state: () => ({
        lists: [],
    }),
    actions: {
        fetchLists: function (payload) {
            return new Promise((resolve, reject) => {
                axios.get(`admin/setting/permission/${payload}`).then((res) => {
                    this.lists = res.data.data;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        save: function (payload) {
            return new Promise((resolve, reject) => {
                axios.put(`admin/setting/permission/${payload.id}`, {permissions: payload.form,}).then((res) => {
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
    },
});
