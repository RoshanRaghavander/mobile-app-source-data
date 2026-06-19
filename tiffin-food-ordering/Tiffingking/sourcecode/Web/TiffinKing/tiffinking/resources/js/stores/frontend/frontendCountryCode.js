import { defineStore } from "pinia";
import axios from "axios";

export const useFrontendCountryCodeStore = defineStore("frontendCountryCode", {
    state: () => ({
        show: {},
    }),
    actions: {
        fetchShow: function (payload) {
            return new Promise((resolve, reject) => {
                let url = `frontend/country-code/show/${payload}`;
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
