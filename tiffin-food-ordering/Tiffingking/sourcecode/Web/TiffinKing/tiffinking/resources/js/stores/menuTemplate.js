import { defineStore } from "pinia";
import appService from "../services/appService";
import axios from 'axios'

export const useMenuTemplateStore = defineStore("menuTemplate", {
    state: () => ({
        lists: [],
        page: {},
        pagination: [],
        temp: {
            temp_id: null,
            isEditing: false,
        },
    }),
    actions: {
        fetchLists: function (payload) {
            return new Promise((resolve, reject) => {
                let url = "admin/setting/menu-template";
                if (payload) {
                    url = url + appService.requestHandler(payload);
                }
                axios.get(url).then((res) => {
                    this.lists = res.data.data;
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
