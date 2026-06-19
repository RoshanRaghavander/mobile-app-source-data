<template>
    <LoadingComponent :props="loading" />

    <div class="col-12">
        <div class="grid grid-cols-1 sm:grid-cols-3 mb-4 sm:mb-0">
            <button type="button" @click="handleTab($event, '#allOrders', '.db-tabBtn', '.db-tabDiv', 'active')"
                class="db-tabBtn !justify-start active">
                <i class="lab lab-information lab-font-size-16"></i>
                {{ $t('label.all_orders') }}
            </button>
            <button type="button" @click="handleTab($event, '#todayorders', '.db-tabBtn', '.db-tabDiv', 'active')"
                class="db-tabBtn !justify-start">
                <i class="lab lab-information lab-font-size-16"></i>
                {{ $t('label.today_orders') }}
            </button>
            <button type="button" @click="handleTab($event, '#tomorrowOrders', '.db-tabBtn', '.db-tabDiv', 'active')"
                class="db-tabBtn !justify-start">
                <i class="lab lab-information lab-font-size-16"></i>
                {{ $t('label.tomorrow_orders') }}
            </button>
        </div>
        <div class="db-tabDiv active" id="allOrders">
            <AllOrderListComponent />
        </div>
        <div class="db-tabDiv" id="todayorders">
            <TodayOrderListComponent />
        </div>
        <div class="db-tabDiv" id="tomorrowOrders">
            <TomorrowOrderListComponent />
        </div>
    </div>
</template>

<script>
import LoadingComponent from "../components/LoadingComponent.vue";
import appService from "../../../services/appService";
import AllOrderListComponent from "./allOrders/AllOrderListComponent.vue";
import TodayOrderListComponent from "./todayOrders/TodayOrderListComponent.vue";
import TomorrowOrderListComponent from "./tomorrowOrders/TomorrowOrderListComponent.vue";

export default {
    name: "OrderShowComponent",
    components: {
        LoadingComponent,
        AllOrderListComponent,
        TodayOrderListComponent,
        TomorrowOrderListComponent
    },
    data() {
        return {
            loading: {
                isActive: false
            },
        }
    },
    methods: {
        handleTab: function (event, targetID, targetButton, targetDiv, activeClass) {
            return appService.handleTab(event, targetID, targetButton, targetDiv, activeClass);
        },
    }
}
</script>