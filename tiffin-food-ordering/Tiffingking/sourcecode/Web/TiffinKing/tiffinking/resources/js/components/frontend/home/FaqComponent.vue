<template>
    <LoadingComponent :props="loading" />
    <section class="container mb-16 sm:mb-20" v-if="faqs.length > 0">
        <h2 class="text-[22px] sm:text-[32px] font-semibold mb-8 sm:mb-12 text-center">{{ $t('label.f_a_q') }}
        </h2>
        <div class="flex flex-col gap-4">
            <div v-for="(faq, index) in faqs" :key="index" @click="toggleAccordion($event)"
                class="accordionBtn border border-[#EFF0F6] py-3 sm:py-6 rounded-2xl cursor-pointer">
                <div class="px-3 sm:px-6 h-full flex justify-between items-center w-full">
                    <h6 class="text-base sm:text-[22px] font-medium leading-normal">{{ faq.question }}</h6>
                    <i
                        class="accordion-icon lab lab-arrow-down-2 lab-font-size-24 text-primary text-base sm:text-2xl transition-all duration-300"></i>
                </div>
                <div class="h-0 overflow-hidden px-3 sm:px-6 transition-all duration-300 ease-in-out">
                    <p class="py-2">{{ faq.answer }}</p>
                </div>
            </div>
        </div>
    </section>
</template>

<script>
import LoadingComponent from "../components/LoadingComponent.vue";
import { useFrontendFaqStore } from "../../../stores/frontend/frontendFaq";
import statusEnum from "../../../enums/modules/statusEnum";

export default {
    name: "FaqComponent",
    components: {
        LoadingComponent
    },
    data() {
        return {
            loading: {
                isActive: false
            },
            faqProps: {
                search: {
                    paginate: 0,
                    order_column: 'sort',
                    order_type: 'asc',
                    status: statusEnum.ACTIVE
                }
            },
            frontendFaqStore: useFrontendFaqStore(),
            faqIndex: null,
        };
    },
    computed: {
        faqs() {
            return this.frontendFaqStore.lists;
        }
    },
    mounted() {
        this.loading.isActive = true;
        this.frontendFaqStore.fetchLists(this.faqProps.search)
            .finally(() => {
                this.loading.isActive = false;
            });
    },
    methods: {
        toggleAccordion($event) {
            const btn = $event.currentTarget
            const content = btn.lastElementChild;
            const icon = btn.querySelector('.accordion-icon');
            const expanded = btn.getAttribute('aria-expanded') === 'true';
            const allButtons = document.querySelectorAll('.accordionBtn');
            allButtons.forEach((el) => {
                const elContent = el.lastElementChild;
                const elIcon = el.querySelector('.accordion-icon');
                el.setAttribute('aria-expanded', 'false');
                elContent.style.height = '0px';
                elContent.classList.remove('mt-3');
                elIcon.classList.remove('rotate-180');
            });
            if (expanded) {
                content.style.height = '0px';
                icon.classList.remove('rotate-180');
                content.classList.remove('mt-3');
            } else {
                content.style.height = `${content.scrollHeight}px`;
                icon.classList.add('rotate-180');
                content.classList.add('mt-3');
            }
            btn.setAttribute('aria-expanded', !expanded);
        }
    }
};
</script>