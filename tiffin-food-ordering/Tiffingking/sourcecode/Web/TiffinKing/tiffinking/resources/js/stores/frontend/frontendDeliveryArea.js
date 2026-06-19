import { defineStore } from "pinia";
import appService from "../../services/appService";
import axios from 'axios'

export const useFrontendDeliveryAreaStore = defineStore("frontendDeliveryArea", {
    state: () => ({
        lists: [],
        show: {},
    }),
    actions: {
        fetchLists: function (payload) {
            return new Promise((resolve, reject) => {
                let url = "frontend/delivery-areas";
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
        fetchShow: function (payload) {
            if (payload) {
                return new Promise((resolve, reject) => {
                    axios.get(`frontend/delivery-areas/show/${payload}`).then((res) => {
                        this.show = res.data.data;
                        resolve(res);
                    }).catch((err) => {
                        reject(err);
                    });
                });
            }
        },
    },
});
