import { defineStore } from "pinia";
import axios from 'axios'


export const useMyOrderDetailsStore = defineStore("myOrderDetails", {
    state: () => ({
        orderDetails: {},
        orderItems: {},
        orderUser: {},
        orderAddress: {},
    }),
    actions: {
        fetchOrderDetails: function (payload) {
            return new Promise((resolve, reject) => {
                axios.get(`admin/my-order/show/${payload.id}/${payload.orderId}`).then((res) => {
                    this.orderDetails = res.data.data;
                    this.orderItems = res.data.data.order_items;
                    this.orderUser = res.data.data.user;
                    this.orderAddress = res.data.data.order_address;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
    },
});
