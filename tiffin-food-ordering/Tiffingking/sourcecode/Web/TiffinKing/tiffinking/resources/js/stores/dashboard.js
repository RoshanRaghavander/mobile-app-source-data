import { defineStore } from "pinia";
import appService from "../services/appService";
import axios from 'axios'

export const useDashboardStore = defineStore("dashboard", {
    state: () => ({
        overview: [],
        orderStatistics: [],
        orderSummary: [],
        salesSummary: [],
        customerStates: [],
        featuredItems: [],
        mostPopularItems: [],
        topCustomers: [],
    }),
    actions: {
        fetchOverview: function () {
            return new Promise((resolve, reject) => {
                axios.get("admin/dashboard/overview").then((res) => {
                    this.overview = res.data.data;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        fetchOrderStatistics: function (payload) {
            return new Promise((resolve, reject) => {
                let url = "admin/dashboard/order-statistics";
                if (payload) {
                    url = url + appService.requestHandler(payload);
                }
                axios.get(url).then((res) => {
                    this.orderStatistics = res.data.data;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        fetchOrderSummary: function (payload) {
            return new Promise((resolve, reject) => {
                let url = "admin/dashboard/order-summary";
                if (payload) {
                    url = url + appService.requestHandler(payload);
                }
                axios.get(url).then((res) => {
                    this.orderSummary = res.data.data;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        fetchSalesSummary: function (payload) {
            return new Promise((resolve, reject) => {
                let url = "admin/dashboard/sales-summary";
                if (payload) {
                    url = url + appService.requestHandler(payload);
                }
                axios.get(url).then((res) => {
                    this.salesSummary = res.data.data;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        fetchCustomerStates: function (payload) {
            return new Promise((resolve, reject) => {
                let url = "admin/dashboard/customer-states";
                if (payload) {
                    url = url + appService.requestHandler(payload);
                }
                axios.get(url).then((res) => {
                    this.customerStates = res.data.data;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        fetchFeaturedItems: function () {
            return new Promise((resolve, reject) => {
                axios.get("admin/dashboard/featured-items").then((res) => {
                    this.featuredItems = res.data.data;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        fetchMostPopularItems: function () {
            return new Promise((resolve, reject) => {
                axios.get("admin/dashboard/popular-items").then((res) => {
                    this.mostPopularItems = res.data.data;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        fetchTopCustomers: function () {
            return new Promise((resolve, reject) => {
                axios.get("admin/dashboard/top-customers").then((res) => {
                    this.topCustomers = res.data.data;
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
    },
});
