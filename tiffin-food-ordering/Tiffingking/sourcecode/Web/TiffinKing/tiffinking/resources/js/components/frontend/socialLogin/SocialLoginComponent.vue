<template>

    <LoadingComponent :props="loading" />
    <p class="h-screen"></p>

</template>

<script>
import router from "../../../router";
import LoadingComponent from "../components/LoadingComponent.vue";
import alertService from "../../../services/alertService";
import appService from "../../../services/appService";
import { useAuthStore } from "../../../stores/auth";
import { useFrontendCartStore } from "../../../stores/frontend/frontendCart";

export default {
    name: "SocialLoginComponent",
    components: {
        LoadingComponent
    },
    data() {
        return {
            loading: {
                isActive: true,
            },
            authStore: useAuthStore(),
            frontendCartStore: useFrontendCartStore()
        };
    },
    computed: {
        carts: function () {
            return this.frontendCartStore.lists;
        },
        permission: function () {
            return this.authStore.authPermission;
        }
    },
    created() {
        this.loading.isActive = true;
        if (this.$route.query.code) {
            this.loading.isActive = true;
            this.authStore.verifySocialLogin({ code: { code: this.$route.query.code }, provider: 'google' }).then(res => {
                this.loading.isActive = false;
                alertService.success(res.data.message);
                if (this.carts.length > 0) {
                    router.push({ name: "frontend.checkout" });
                } else {
                    router.push({ name: "frontend.home" });
                }
                setTimeout(() => {
                    appService.recursiveRouter(router.options.routes, this.permission);
                }, 1000);
            }).catch((error) => {
                this.loading.isActive = false;
                alertService.error(error.response.data.message);
            });
        }
    },
    methods: {

    }
}
</script>