import { defineStore } from "pinia";
import axios from "axios";

export const useAuthStore = defineStore("auth", {
    persist: true,
    state: () => ({
        authStatus: false,
        authToken: null,
        authInfo: {},
        authMenu: [],
        authPermission: [],
        authDefaultPermission: {},
        authDefaultMenu: {},
        resetInfo: {
            email: null,
        },
    }),
    actions: {
        profile: function (payload) {
            return new Promise((resolve, reject) => {
                axios
                    .get("admin/profile", payload)
                    .then((res) => {
                        this.authInfo = payload;
                        resolve(res);
                    })
                    .catch((err) => {
                        reject(err);
                    });
            });
        },
        login: function (payload) {
            return new Promise((resolve, reject) => {
                axios
                    .post("auth/login", payload)
                    .then((res) => {
                        this.authStatus = true;
                        this.authToken = res.data.token;
                        this.authInfo = res.data.user;
                        this.authMenu = res.data.menu;
                        this.authPermission = res.data.permission;
                        this.authDefaultPermission = res.data.defaultPermission;
                        this.authDefaultMenu = res.data.defaultMenu;
                        resolve(res);
                    })
                    .catch((err) => {
                        reject(err);
                    });
            });
        },
        logout: function () {
            return new Promise((resolve, reject) => {
                axios
                    .post("auth/logout")
                    .then((res) => {
                        this.authStatus = false;
                        this.authToken = null;
                        this.authInfo = {};
                        this.authMenu = [];
                        this.authPermission = [];
                        this.authDefaultPermission = {};
                        this.authDefaultMenu = {};
                        resolve(res);
                    })
                    .catch((err) => {
                        reject(err);
                    });
            });
        },
        forgetPassword: function (payload) {
            return new Promise((resolve, reject) => {
                axios
                    .post("auth/forgot-password", payload)
                    .then((res) => {
                        this.resetInfo.email = payload.email;
                        resolve(res);
                    })
                    .catch((err) => {
                        reject(err);
                    });
            });
        },
        verifyCode: function (payload) {
            return new Promise((resolve, reject) => {
                axios
                    .post("auth/forgot-password/verify-code", payload)
                    .then((res) => {
                        resolve(res);
                    })
                    .catch((err) => {
                        reject(err);
                    });
            });
        },
        resetPassword: function (payload) {
            return new Promise((resolve, reject) => {
                axios
                    .post("auth/forgot-password/reset-password", payload)
                    .then((res) => {
                        this.resetInfo.email = null;
                        resolve(res);
                    })
                    .catch((err) => {
                        reject(err);
                    });
            });
        },
        updateAuthInfo: function (payload) {
            return new Promise((resolve, reject) => {
                if (this.authInfo.id === payload.id) {
                    this.authInfo = payload;
                    resolve(payload);
                } else {
                    reject("user data not match");
                }
            });
        },
        socialLogin: function (payload) {
            return new Promise((resolve, reject) => {
                let url = "auth/login/" + payload;
                axios
                    .get(url)
                    .then((res) => {
                        resolve(res);
                    })
                    .catch((err) => {
                        reject(err);
                    });
            });
        },
        verifySocialLogin: function (payload) {
            return new Promise((resolve, reject) => {
                axios
                    .post("auth/login/" + payload.provider, payload.code)
                    .then((res) => {
                        this.authStatus = true;
                        this.authToken = res.data.token;
                        this.authInfo = res.data.user;
                        this.authMenu = res.data.menu;
                        this.authPermission = res.data.permission;
                        this.authDefaultPermission = res.data.defaultPermission;
                        this.authDefaultMenu = res.data.defaultMenu;
                        resolve(res);
                    })
                    .catch((err) => {
                        reject(err);
                    });
            });
        },
        authcheck: function (payload) {
            return new Promise((resolve, reject) => {
                axios
                    .post("auth/authcheck", payload)
                    .then((res) => {
                        if (res.data.status === false) {
                            this.authStatus = false;
                            this.authToken = null;
                            this.authInfo = {};
                            this.authMenu = [];
                            this.authPermission = [];
                            this.authDefaultPermission = {};
                            this.authDefaultMenu = {};
                        }
                        resolve(res);
                    })
                    .catch((err) => {
                        reject(err);
                    });
            });
        },
        GuestLoginVerify: function (payload) {
            return new Promise((resolve, reject) => {
                axios
                    .post("auth/guest-signup/verify", payload)
                    .then((res) => {
                        this.authStatus = true;
                        this.authToken = res.data.token;
                        this.authInfo = res.data.user;
                        this.authMenu = res.data.menu;
                        this.authPermission = res.data.permission;
                        this.authDefaultPermission = res.data.defaultPermission;
                        this.authDefaultMenu = res.data.defaultMenu;
                        resolve(res);
                    })
                    .catch((err) => {
                        reject(err);
                    });
            });
        },
    },
});
