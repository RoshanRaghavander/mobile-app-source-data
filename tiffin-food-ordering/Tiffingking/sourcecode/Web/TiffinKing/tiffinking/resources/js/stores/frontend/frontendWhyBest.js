import { defineStore } from "pinia";
import appService from "../../services/appService";
import axios from 'axios'

export const useFrontendWhyBestStore = defineStore("frontendWhyBest", {
    state: () => ({
        lists: [],
    }),
    actions: {
        fetchLists: function (payload) {
            return new Promise((resolve, reject) => {
                let url = "frontend/why-best";
                if (payload) {
                    url = url + appService.requestHandler(payload);
                }
                axios.get(url).then((res) => {
                    if (typeof payload.pinia === "undefined" || payload.pinia === true) {
                        this.lists = res.data.data;
                    }
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
    }
});
