<template>
  <div :dir="direction">
    <div v-if="theme === 'frontend'">
      <FrontendNavbarComponent />
      <FrontendCartComponent />
      <router-view></router-view>
      <FrontendMobileNavBarComponent />
      <FrontendMobileAccountComponent />
      <FrontendCookiesComponent />
      <FrontendFooterComponent />
    </div>

    <div v-if="theme === 'backend'">
      <main class="db-main" v-if="logged">
        <BackendNavbarComponent />
        <BackendMenuComponent />
        <router-view></router-view>
      </main>

      <div v-if="!logged">
        <router-view></router-view>
      </div>
    </div>

  </div>
</template>

<script>
import BackendNavbarComponent from "./layouts/backend/BackendNavbarComponent.vue";
import BackendMenuComponent from "./layouts/backend/BackendMenuComponent.vue";
import FrontendNavbarComponent from "./layouts/frontend/FrontendNavBarComponent.vue";
import FrontendCartComponent from "./layouts/frontend/FrontendCartComponent.vue";
import { useFrontendLanguageStore } from "../stores/frontend/frontendLanguage";
import { useFrontendSettingStore } from "../stores/frontend/frontendSetting";
import { useGlobalStateStore } from "../stores/globalState";
import { useAuthStore } from "../stores/auth";
import { useFrontendCartStore } from "../stores/frontend/frontendCart";
import FrontendFooterComponent from "./layouts/frontend/FrontendFooterComponent.vue";
import FrontendMobileNavBarComponent from "./layouts/frontend/FrontendMobileNavBarComponent.vue";
import FrontendMobileAccountComponent from "./layouts/frontend/FrontendMobileAccountComponent.vue";
import FrontendCookiesComponent from "./layouts/frontend/FrontendCookiesComponent.vue";
import displayModeEnum from "../enums/modules/displayModeEnum";
import env from "../config/env";

export default {
  name: "DefaultComponent",
  components: {
    FrontendMobileAccountComponent,
    FrontendMobileNavBarComponent,
    FrontendCookiesComponent,
    FrontendFooterComponent,
    FrontendNavbarComponent,
    FrontendCartComponent,
    BackendNavbarComponent,
    BackendMenuComponent,
  },
  data() {
    return {
      theme: "frontend",
      frontendLanguageStore: useFrontendLanguageStore(),
      frontendSettingStore: useFrontendSettingStore(),
      globalStateStore: useGlobalStateStore(),
      authStore: useAuthStore(),
      frontendCartStore: useFrontendCartStore(),
    };
  },
  computed: {
    direction: function () {
      return this.frontendLanguageStore.show.display_mode === displayModeEnum.RTL ? 'rtl' : 'ltr';
    },
    logged: function () {
      return this.authStore.authStatus;
    },
  },
  beforeMount() {
    this.frontendSettingStore.fetchLists()
      .then((res) => {
        this.globalStateStore.init({
          language_id: res.data.data.site_default_language,
        });
      })
      .catch();


    if (env.DEMO === "true" || env.DEMO === true || env.DEMO === "1" || env.DEMO === 1) {
      this.authStore.authcheck().then(res => {
        if (res.data.status === false && (this.theme == "frontend" || this.theme == "backend")) {
          this.$router.push({ name: "frontend.home" });
        };
      }).catch();
    }

  },
  methods: {
    resetCart: function () {
      this.frontendCartStore.resetCart;
    }
  },
  watch: {
    $route(e) {
      if (e.meta.isFrontend === true) {
        this.theme = "frontend";
      } else {
        this.theme = "backend";
      }

      if (e.query.cart && e.query.cart === 'reset') {
        this.resetCart();
      }
    },
  },
};
</script>