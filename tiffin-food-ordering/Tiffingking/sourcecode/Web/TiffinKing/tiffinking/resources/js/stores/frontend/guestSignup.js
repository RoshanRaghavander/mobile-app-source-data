import { defineStore } from "pinia";
import axios from "axios";

export const useGuestSignupStore = defineStore("guestSignup", {
    persist: true,
    state: () => ({
        phone: {},
    }),
    actions: {
        otp: function (payload) {
            return new Promise((resolve, reject) => {
                let url = "auth/guest-signup/otp";
                axios.post(url, payload).then((res) => {
                    this.phone = payload;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        reset: function () {
            this.phone = {};
        },
    }
});
