<template>
    <section class="h-screen flex flex-col items-center justify-center">
        <img class="mb-8 w-full max-w-[220px]" :src="setting.image_four_zero_three_page" alt="gif">
        <h3 class="capitalize text-[26px] font-medium leading-[40px] mb-2">{{ $t('message.403_page') }}</h3>
        <p class="text-lg font-normal leading-[34px] mb-8">{{ $t('message.not_authorize') }}</p>
        <router-link v-if="Object.keys(authDefaultPermission).length > 0" :to="type + '/' + authDefaultPermission.url"
            class="w-full max-w-[250px] py-3 rounded-3xl capitalize text-base font-medium leading-6 text-center bg-primary text-white">
            {{ $t('menu.' + authDefaultPermission.name) }}
        </router-link>
    </section>
</template>
<script>
import { useFrontendSettingStore } from "../../../stores/frontend/frontendSetting";
import { useAuthStore } from "../../../stores/auth";
export default {
    name: "ExceptionComponent",
    data() {
        return {
            type: "admin",
            frontendSettingStore: useFrontendSettingStore(),
            authStore: useAuthStore(),
        }
    },
    computed: {
        setting: function () {
            return this.frontendSettingStore.lists;
        },
        authDefaultPermission: function () {
            return this.authStore.authDefaultPermission;
        }
    }
}
</script>