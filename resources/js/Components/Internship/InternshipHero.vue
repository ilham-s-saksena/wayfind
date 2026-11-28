<script setup>
defineProps({
    hero: { type: Object, required: true },
});
</script>

<template>
    <section aria-labelledby="internship-hero-title" class="relative overflow-hidden bg-[#102B55] text-white">
        <img
            :src="hero.image"
            :alt="hero.imageAlt"
            class="absolute inset-0 h-full w-full object-cover opacity-45"
        />

        <img
            src="/images/hero-overlay.png"
            alt=""
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-20 h-full w-full object-cover"
        />

        <div class="relative z-30 mx-auto grid min-h-[300px] w-[calc(100%-2rem)] max-w-[1328px] items-center py-10 md:min-h-[340px] md:grid-cols-2 md:py-12">
            <div class="max-w-[620px] py-4">
                <p class="mb-3 text-sm font-semibold text-[#DCEBFA]">{{ hero.eyebrow }}</p>

                <h1 id="internship-hero-title" class="text-[clamp(1.9rem,3.8vw,3rem)] font-bold leading-[1.1] tracking-tight">
                    {{ hero.title }}
                </h1>

                <p class="mb-6 mt-4 max-w-[510px] text-base leading-relaxed text-[#EDF4FF] md:text-lg">
                    {{ hero.description }}
                </p>

                <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                    <a
                        :href="hero.primaryAction.href"
                        class="inline-flex min-h-12 items-center justify-center gap-2 rounded-md border border-white bg-white px-4 text-sm font-semibold text-[#102B55] transition-colors hover:bg-[#E8F1FB] focus-visible:outline focus-visible:outline-2 focus-visible:outline-white"
                    >
                        <svg viewBox="0 0 24 24" class="h-5 w-5 fill-none stroke-current" aria-hidden="true">
                            <path d="m2 9 10-5 10 5-10 5L2 9Z" stroke-linejoin="round" stroke-width="1.7" />
                            <path d="M6 11v5c3.8 3 8.2 3 12 0v-5M22 9v6" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                        </svg>
                        {{ hero.primaryAction.label }} <span aria-hidden="true">›</span>
                    </a>
                </div>

                <dl v-if="hero.facts?.length" class="mb-0 mt-7 grid gap-x-6 gap-y-4 border-t border-white/25 pt-5 sm:grid-cols-3">
                    <div v-for="fact in hero.facts" :key="fact.label">
                        <dt class="text-[10px] font-semibold uppercase tracking-[0.14em] text-[#C4D8EE]">{{ fact.label }}</dt>
                        <dd class="m-0 mt-1 text-sm leading-snug text-white">{{ fact.value }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </section>
</template>
