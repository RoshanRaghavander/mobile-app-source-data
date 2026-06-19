<template>
    <section class="pt-20 lg:pt-24">
        <div class="container max-w-3xl px-0 sm:px-4 mb-6">
            <router-link :to="{ name: 'frontend.home' }" class="mb-3 px-4 inline-flex items-center gap-2 text-primary">
                <i class="lab lab-undo lab-font-size-16"></i>
                <span class="text-xs font-medium leading-6">{{ $t('label.back_to_home') }}</span>
            </router-link>
            <div class="sm:rounded-xl sm:shadow-card bg-white">
                <div class="rounded-t-xl p-4 shadow-card">
                    <h4 class="text-base font-medium">{{ setting.company_name }}</h4>
                </div>
                <ul class="chat-list h-[calc(100vh-371px)]">
                    <div v-if="userMessages.length > 0" v-for="message in userMessages" :key="message">
                        <li class="chat-item chat-admin" v-if="message.user_id !== user.id">
                            <img class="chat-avatar" :src="message.user_image" alt="avatar">
                            <div class="chat-group">
                                <div class="chat-group-text" v-if="message.text && message.image">
                                    <p class="chat-text">{{ message.text }}</p>
                                    <p class="chat-text"><img class="w-full max-w-xs" :src="message.image" alt="images">
                                    </p>
                                </div>
                                <div class="chat-group-text" v-else>
                                    <p class="chat-text" v-if="message.text">{{ message.text }}</p>
                                    <p class="chat-text" v-else><img class="w-full max-w-xs" :src="message.image"
                                            alt="images"></p>
                                </div>
                                <div class="chat-group-meta">
                                    <span class="chat-meta">{{ $t("label.reply_from") }} {{ message.user_name }}</span>
                                    <span class="chat-meta" dir="ltr">{{ message.reply_at }}</span>
                                </div>
                            </div>
                        </li>
                        <li class="chat-item chat-user" v-else>
                            <img class="chat-avatar" :src="message.user_image" alt="avatar">
                            <div class="chat-group">
                                <div class="chat-group-text" v-if="message.text && message.image">
                                    <p class="chat-text">{{ message.text }}</p>
                                    <p class="chat-text"><img class="w-full max-w-xs" :src="message.image" alt="images">
                                    </p>
                                </div>
                                <div class="chat-group-text" v-else>
                                    <p class="chat-text" v-if="message.text">{{ message.text }}</p>
                                    <p class="chat-text" v-if="message.image"><img class="w-full max-w-xs"
                                            :src="message.image" alt="images"></p>
                                </div>
                                <div class="chat-group-meta">
                                    <span class="chat-meta" dir="ltr">{{ message.reply_at }}</span>
                                </div>
                            </div>
                        </li>
                    </div>
                </ul>
                <form @submit.prevent="save">
                    <div class="chat-footer">
                        <label for="media" class="chat-footer-file-label">
                            <i class="lab lab-image lab-font-size-32 text-primary"></i>
                            <input id="media" @change="changeImage" ref="imageProperty" type="file"
                                class="chat-footer-file-input" accept="image/png, image/jpeg, image/jpg">
                        </label>
                        <div class="chat-footer-data">
                            <ul @click.prevent="deleteImage" class="chat-footer-data-list hidden"></ul>
                            <input v-model="chatProps.form.text" type="text" placeholder="Type a message"
                                class="chat-footer-data-input">
                        </div>
                        <button type="submit" class="chat-footer-sent">
                            <i class="lab lab-send-2 lab-font-size-32 rtl:-rotate-90"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</template>

<script>

import alertService from "../../../../services/alertService";
import askEnum from "../../../../enums/modules/askEnum";
import LoadingComponent from "../../components/LoadingComponent.vue";
import { useFrontendMessageStore } from "../../../../stores/frontend/frontendMessage";
import { useAuthStore } from "../../../../stores/auth";
import { useFrontendSettingStore } from "../../../../stores/frontend/frontendSetting";

export default {
    name: "ChatComponent",
    components: {
        LoadingComponent
    },
    data() {
        return {
            loading: {
                isActive: false,
            },
            enums: {
                askEnum: askEnum,
            },
            chatProps: {
                form: {
                    message_id: "",
                    user_id: "",
                    is_read: "",
                    text: "",
                    receiver_id: "",
                }
            },
            userMessages: {},
            messages: {},
            user: {},
            customer: {},
            defaultProps: {
                id: null,
            },
            image: "",
            frontendMessageStore: useFrontendMessageStore(),
            authStore: useAuthStore(),
            frontendSettingStore: useFrontendSettingStore()
        };
    },
    mounted() {
        const customer = this.authStore.authInfo;
        this.customer = customer;
        this.chatProps.form = {
            user_id: customer.id,
        };
        this.messageList(customer);
    },
    computed: {
        message: function () {
            return this.frontendMessageStore.lists;
        },
        setting: function () {
            return this.frontendSettingStore.lists;
        },
    },
    methods: {
        changeImage: function (e) {
            this.image = e.target.files[0];
            let fileName = e.target.value?.split('\\').pop();
            let fileList = document.querySelector(".chat-footer-data-list");
            fileList.classList.remove('hidden');

            let fileItem = document.createElement('li');
            fileItem.classList.add('chat-footer-data-item');
            fileItem.innerHTML = `
                <i class="fa-solid fa-file-lines"></i>
                <span>${fileName}</span>
                <button class="fa-solid fa-circle-xmark close-the-image-file" type="button"></button>
            `;
            fileList.appendChild(fileItem);
        },
        messageList: function (customer) {
            this.chatProps.form.receiver_id = customer.id;
            this.user = customer;

            this.loading.isActive = true;
            this.frontendMessageStore.fetchLists({
                user_id: customer.id
            }).then((res) => {
                this.messages = res.data.data;
                this.loading.isActive = false;
            }).catch((err) => {
                this.loading.isActive = false;
            });
            this.defaultProps.id = customer.id;
        },
        save: function (e) {
            if (typeof this.chatProps.form.text !== "undefined" && this.chatProps.form.text !== "" || this.image != "") {
                this.loading.isActive = true;
                const fd = new FormData();
                fd.append("message_id", this.chatProps.form.message_id);
                fd.append("user_id", this.chatProps.form.user_id);
                fd.append("is_read", this.chatProps.form.is_read);
                fd.append("text", typeof this.chatProps.form.text === "undefined" ? "" : this.chatProps.form.text);
                fd.append("receiver_id", this.chatProps.form.receiver_id);
                if (this.image) {
                    fd.append("image", this.image);
                }
                this.frontendMessageStore.save(fd).then((res) => {
                    this.chatProps.form.text = "";
                    this.image = "";
                    this.$refs.imageProperty.value = null;
                    let fileList = document.querySelector(".chat-footer-data-list");
                    let fileItems = document.querySelectorAll(".chat-footer-data-item");
                    fileItems.forEach(function (fileItem) {
                        fileItem.remove();
                    });
                    fileList.classList.add('hidden');
                    this.messageList(this.defaultProps);
                    this.loading.isActive = false;
                }).catch((err) => {
                    this.loading.isActive = false;
                    alertService.error(err.response.data.message);
                });
            }
        },
        deleteImage: function () {
            this.image = "";
            this.$refs.imageProperty.value = null;
        }
    },
    watch: {
        messages: {
            deep: true,
            handler(message) {
                if (message.length > 0) {
                    if (message[0].message !== "undefined") {
                        this.userMessages = message[0].message;
                        this.chatProps.form.message_id = message[0].id;
                        this.chatProps.form.is_read = this.enums.askEnum.NO;
                    }
                } else {
                    this.userMessages = {};
                    this.chatProps.form.message_id = "";
                    this.chatProps.form.is_read = this.enums.askEnum.NO;
                }
            }
        }
    },
}
</script>