import { defineStore } from "pinia";
import axios from "axios";

export const useFrontendSignupStore = defineStore("frontendSignup", {
    persist: true,
    state: () => ({
        phone: {},
    }),
    actions: {
        otp: function (payload) {
            return new Promise((resolve, reject) => {
                let url = "auth/signup/otp";
                axios.post(url, payload).then((res) => {
                    this.phone = payload;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        verify: function (payload) {
            return new Promise((resolve, reject) => {
                let url = "auth/signup/verify";
                axios.post(url, payload).then((res) => {
                    this.phone.status = true;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        signup: function (payload) {
            return new Promise((resolve, reject) => {
                let url = "auth/signup/register";
                axios.post(url, payload).then((res) => {
                    this.phone = {};
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        reset: function () {
            this.phone = {};
        },
    },
});
