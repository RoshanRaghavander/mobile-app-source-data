<template>
  <LoadingComponent :props="loading" />
  <div class="col-12 xl:col-6">
    <div class="db-card">
      <div class="db-card-header">
        <h3 class="db-card-title">{{ $t('label.orders_summary') }}</h3>
        <div id="order-range" class="cursor-pointer flex items-center gap-3 custom-datepicker">
          <Datepicker hideInputIcon autoApply :enableTimePicker="false" utc="false" @update:modelValue="orderSummary"
            v-model="date" range :preset-dates="presetRanges">
            <template #yearly="{ label, value, presetDateRange }">
              <span @click="presetDateRange(value)">{{ label }}</span>
            </template>
          </Datepicker>
          <i class="lab lab-calendar lab-font-size-24 lab-color-pink"></i>
        </div>
      </div>
      <div class="db-card-body">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
          <apexchart v-if="options" :options="options" :series="options.series"></apexchart>
          <ul class="flex flex-col gap-8 w-full sm:w-36">
            <li class="w-full">
              <span class="block capitalize mb-1 text-heading">
                {{ $t("label.delivered") }} ({{ delivered }}%)
              </span>
              <span class="block w-full h-2 rounded bg-[#CF0106]"></span>
            </li>
            <li class="w-full">
              <span class="block capitalize mb-1 text-heading">
                {{ $t("label.on_going") }} ({{ on_going }}%)
              </span>
              <span class="block w-full h-2 rounded bg-[#567DFF]"></span>
            </li>
            <li class="w-full">
              <span class="block capitalize mb-1 text-heading">
                {{ $t("label.canceled") }} ({{ canceled }}%)
              </span>
              <span class="block w-full h-2 rounded bg-[#A953FF]"></span>
            </li>
            <li class="w-full">
              <span class="block capitalize mb-1 text-heading">
                {{ $t("label.rejected") }} ({{ rejected }}%)
              </span>
              <span class="block w-full h-2 rounded bg-[#FB4E4E]"></span>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import LoadingComponent from "../components/LoadingComponent.vue";
import Datepicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";
import { ref, onMounted } from 'vue';
import { endOfMonth, endOfYear, startOfMonth, startOfYear, subMonths } from 'date-fns';
import { useDashboardStore } from "../../../stores/dashboard";

export default {
  name: "OrderSummaryComponent",
  components: { LoadingComponent, Datepicker },
  data() {
    return {
      loading: {
        isActive: false,
      },
      date: null,
      first_date: null,
      last_date: null,
      delivered: null,
      canceled: null,
      on_going: null,
      rejected: null,
      presetRanges: [
        { label: 'Today', value: [new Date(), new Date()] },
        { label: 'This month', value: [startOfMonth(new Date()), endOfMonth(new Date())] },
        {
          label: 'Last month',
          value: [startOfMonth(subMonths(new Date(), 1)), endOfMonth(subMonths(new Date(), 1))],
        },
        { label: 'This year', value: [startOfYear(new Date()), endOfYear(new Date())] },
        {
          label: 'This year (slot)',
          value: [startOfYear(new Date()), endOfYear(new Date())],
          slot: 'yearly',
        },
      ],
      options: null,
      dashboardStore: useDashboardStore(),
    };
  },
  mounted() {
    const date = new Date();
    const startDate = new Date(date.getFullYear(), date.getMonth(), 1);
    const endDate = new Date(date.getFullYear(), date.getMonth() + 1, 0);
    this.date = [startDate, endDate];
    this.orderSummary();
  },
  methods: {
    orderSummary: function (e) {
      let date = {
        first_date: '',
        last_date: '',
      };
      if (e) {
        this.first_date = e[0];
        this.last_date = e[1];
        date.first_date = e[0];
        date.last_date = e[1];
      }
      this.loading.isActive = true;
      this.dashboardStore.fetchOrderSummary(date).then((res) => {
        this.delivered = res.data.data.delivered;
        this.on_going = res.data.data.on_going;
        this.canceled = res.data.data.canceled;
        this.rejected = res.data.data.rejected;

        this.options = {
          series: [parseInt(this.delivered), parseInt(this.on_going), parseInt(this.canceled), parseInt(this.rejected)],
          chart: {
            height: 320,
            type: 'radialBar',
          },
          plotOptions: {
            radialBar: {
              hollow: { size: '25%' },
              track: { margin: 10 },
              dataLabels: {
                name: {
                  fontSize: '14px',
                  fontFamily: 'inherit',
                },
                value: {
                  fontSize: '14px',
                  fontFamily: 'inherit',
                  fontWeight: 'bold',
                  color: '#1F1F39',
                  offsetY: 5,
                },
                total: {
                  show: true,
                  label: this.$t('label.total'),
                  formatter: function (w) {
                    return w.config.series.reduce((a, b) => a + b, 0);
                  }
                }
              }
            },
          },
          stroke: { lineCap: 'round' },
          colors: ['#CF0106', '#567DFF', '#A953FF', '#FB4E4E'],
          labels: [this.$t('label.delivered'), this.$t('label.on_going'), this.$t('label.canceled'), this.$t('label.rejected')],
        };
        this.loading.isActive = false;
      }).catch((err) => {
        this.loading.isActive = false;
      });
    },
  },
}
</script>