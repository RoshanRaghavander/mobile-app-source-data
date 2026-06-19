import { defineStore } from "pinia";
import axios from "axios";

export const useFrontendMessageStore = defineStore("frontendMessage", {
    state: () => ({
        lists: [],
    }),
    actions: {
        fetchLists: function (payload) {
            return new Promise((resolve, reject) => {
                axios.get(`frontend/message`, {
                    params: payload
                }).then((res) => {
                    this.lists = res.data.data;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        save: function (payload) {
            return new Promise((resolve, reject) => {
                let method = axios.post;
                method("/frontend/message", payload).then((res) => {
                    this.lists = {
                        user_id: payload.user_id,
                    };
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
    },
});
