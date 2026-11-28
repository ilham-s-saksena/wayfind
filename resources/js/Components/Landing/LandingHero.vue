<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({ slide: { type: Object, required: true } });
</script>

<template>
    <section aria-labelledby="hero-title" class="relative overflow-hidden bg-[#102B55] text-white">
        <img
            :src="slide.image"
            :alt="slide.imageAlt"
            class="absolute inset-0 h-full w-full object-cover opacity-45"
        />

        <img
            src="/images/hero-overlay.png"
            alt=""
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-20 h-full w-full object-cover"
        />

        <div class="relative z-30 mx-auto grid min-h-[380px] w-[calc(100%-2rem)] max-w-[1328px] items-center py-12 md:min-h-[430px] md:grid-cols-2">
            <div class="max-w-[620px] py-4">
                <p class="mb-3 text-sm font-semibold text-[#DCEBFA]">{{ slide.eyebrow }}</p>

                <h1 id="hero-title" class="text-[clamp(2.2rem,4.6vw,3.5rem)] font-bold leading-[1.08] tracking-tight">
                    {{ slide.title }}
                </h1>

                <p class="mb-6 mt-4 max-w-[510px] text-base leading-relaxed text-[#EDF4FF] md:text-lg">
                    {{ slide.description }}
                </p>

                <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                    <Link
                        v-for="action in slide.actions"
                        :key="action.label"
                        :href="action.href"
                        class="inline-flex min-h-12 items-center justify-center gap-2 rounded-md border px-4 text-sm font-semibold transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-white"
                        :class="action.variant === 'primary'
                            ? 'border-white bg-white text-[#102B55] hover:bg-[#E8F1FB]'
                            : 'border-white/90 text-white hover:bg-white/10'"
                    >
                        <svg v-if="action.icon === 'map'" viewBox="0 0 24 24" class="h-5 w-5 fill-none stroke-current" aria-hidden="true">
                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" stroke-linejoin="round" stroke-width="1.7" />
                            <circle cx="12" cy="10" r="2.5" stroke-width="1.7" />
                        </svg>

                        <svg v-else viewBox="0 0 24 24" class="h-5 w-5 fill-none stroke-current" aria-hidden="true">
                            <path d="m2 9 10-5 10 5-10 5L2 9Z" stroke-linejoin="round" stroke-width="1.7" />
                            <path d="M6 11v5c3.8 3 8.2 3 12 0v-5M22 9v6" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                        </svg>

                        {{ action.label }} <span aria-hidden="true">›</span>
                    </Link>
                </div>
            </div>

            <span v-if="slide.count > 1" class="absolute bottom-5 left-0 text-xs text-[#D8E7F8]">
                01 <span class="text-white/65">/ {{ String(slide.count).padStart(2, '0') }}</span>
            </span>
        </div>
    </section>
</template>
