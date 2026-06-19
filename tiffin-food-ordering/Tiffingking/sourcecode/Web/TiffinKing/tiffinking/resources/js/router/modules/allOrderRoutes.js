import OrderComponent from "../../components/admin/orders/OrderComponent.vue";
import OrderShowComponent from "../../components/admin/orders/OrderShowComponent.vue";
import AllOrderShowComponent from "../../components/admin/orders/allOrders/AllOrderShowComponent.vue";
import TodayOrderShowComponent from "../../components/admin/orders/todayOrders/TodayOrderShowComponent.vue";
import TomorrowOrderShowComponent from "../../components/admin/orders/tomorrowOrders/TomorrowOrderShowComponent.vue";

export default [
    {
        path: '/admin/all-orders',
        component: OrderComponent,
        name: 'admin.order',
        redirect: { name: 'admin.allorder.list' },
        meta: {
            isFrontend: false,
            auth: true,
            permissionUrl: 'all-orders',
            breadcrumb: 'all_orders'
        },
        children: [
            {
                path: '',
                component: OrderShowComponent,
                name: 'admin.allorder.list',
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: 'all-orders',
                    breadcrumb: ''
                },
            },
            {
                path: "show/:id",
                component: AllOrderShowComponent,
                name: "admin.allorder.show",
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: "all-orders",
                    breadcrumb: "view",
                },
            }
        ]
    },
    {
        path: '/admin/today-orders',
        component: OrderComponent,
        name: 'admin.todayorder',
        redirect: { name: 'admin.allorder.list' },
        meta: {
            isFrontend: false,
            auth: true,
            permissionUrl: 'all-orders',
            breadcrumb: 'today_orders',
        },
        children: [
            {
                path: 'show/:id',
                component: TodayOrderShowComponent,
                name: 'admin.todayorder.show',
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: 'all-orders',
                    breadcrumb: 'view'
                },
            },
        ]
    },
    {
        path: '/admin/tomorrow-orders',
        component: OrderComponent,
        name: 'admin.tomorroworder',
        redirect: { name: 'admin.allorder.list' },
        meta: {
            isFrontend: false,
            auth: true,
            permissionUrl: 'all-orders',
            breadcrumb: 'tomorrow_orders',
        },
        children: [
            {
                path: 'show/:id',
                component: TomorrowOrderShowComponent,
                name: 'admin.tomorroworder.show',
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: 'all-orders',
                    breadcrumb: 'view'
                },
            },
        ]
    },
]
