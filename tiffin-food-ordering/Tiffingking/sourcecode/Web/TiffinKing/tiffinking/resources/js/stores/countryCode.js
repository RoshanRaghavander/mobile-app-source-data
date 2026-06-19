import { defineStore } from "pinia";
import axios from 'axios'

export const useCountryCodeStore = defineStore("countryCode", {
    state: () => ({
        lists: [],
        show: [],
    }),
    actions: {
        fetchLists: function () {
            return new Promise((resolve, reject) => {
                axios
                    .get("admin/country-code")
                    .then((res) => {
                        this.lists = res.data.data;
                        resolve(res);
                    })
                    .catch((err) => {
                        reject(err);
                    });
            });
        },
        fetchShow: function (payload) {
            return new Promise((resolve, reject) => {
                let url = `admin/country-code/show/${payload}`;
                axios
                    .get(url)
                    .then((res) => {
                        this.show = res.data.data;
                        resolve(res);
                    })
                    .catch((err) => {
                        reject(err);
                    });
            });
        },
    },
});
