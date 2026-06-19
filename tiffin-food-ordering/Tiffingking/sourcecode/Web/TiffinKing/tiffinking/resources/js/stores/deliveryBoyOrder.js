import { defineStore } from "pinia";
import appService from "../services/appService";
import axios from 'axios'


export const useDeliveryBoyOrderStore = defineStore("deliveryBoyOrder", {
    state: () => ({
        deliveredOrders: [],
        deliveredOrderPage: {},
        deliveredOrderPagination: [],

        deliveredOrderDetails: {},
        orderItems: {},
        orderUser: {},
        orderAddress: {},
    }),
    actions: {
        fetchDeliveredOrders: function (payload) {
            return new Promise((resolve, reject) => {
                let url = `admin/delivery-boy/delivered-order/${payload.id}`;
                if (payload.search) {
                    url = url + appService.requestHandler(payload.search);
                }
                axios.get(url).then((res) => {
                    if (typeof payload.pinia === "undefined" || payload.vuex === true) {
                        this.deliveredOrders = res.data.data;
                        this.deliveredOrderPage = res.data.meta;
                        this.deliveredOrderPagination = res.data;
                    }
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        fetchDeliveredOrderDetails: function (payload) {
            return new Promise((resolve, reject) => {
                let url = `admin/delivery-boy/delivered-order/show/${payload.id}/${payload.orderId}`;
                if (payload) {
                    url = url + appService.requestHandler(payload);
                }
                axios.get(url).then((res) => {
                    this.deliveredOrderDetails = res.data.data;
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
