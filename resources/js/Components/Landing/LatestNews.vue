<script setup>
defineProps({ section: { type: Object, required: true }, labels: { type: Object, required: true } });
</script>

<template>
    <section id="berita" aria-labelledby="news-title" class="py-8">
        <div class="mx-auto w-[calc(100%-2rem)] max-w-[1328px]">
            <div class="mb-4 flex items-center justify-between gap-4">
                <h2 id="news-title" class="flex items-center gap-3 text-xl font-bold tracking-tight text-[#102B55] md:text-2xl">
                    <span class="h-6 w-1 rounded-sm bg-[#0759A5]" aria-hidden="true"></span>
                    {{ section.title }}
                </h2>
                <a :href="section.moreHref" class="whitespace-nowrap text-xs font-semibold text-[#0759A5] hover:underline">{{ section.moreLabel }} <span aria-hidden="true">→</span></a>
            </div>

            <div v-if="section.lead && section.items.length" class="grid gap-6 lg:grid-cols-[1.05fr_1fr] lg:gap-8">
                <article class="group relative flex min-h-[280px] overflow-hidden bg-[#102B55] md:min-h-[350px]">
                    <img
                        :src="section.lead.image"
                        :alt="section.lead.imageAlt"
                        class="absolute inset-0 h-full w-full object-cover"
                        @error="$event.target.src = section.lead.fallbackImage"
                    />
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0C254B] via-[#0C254B]/45 to-transparent" aria-hidden="true"></div>
                    <a :href="section.lead.href" class="relative flex min-h-[280px] w-full flex-col justify-end p-5 text-white md:min-h-[350px] md:p-6">
                        <span class="mb-3 inline-flex w-fit bg-[#0759A5] px-2.5 py-1 text-[11px] font-semibold">{{ section.lead.category }}</span>
                        <h3 class="m-0 max-w-[520px] text-[22px] font-bold leading-tight md:text-[28px]">{{ section.lead.title }}</h3>
                        <p class="mb-0 mt-2 max-w-[480px] text-sm leading-relaxed text-[#DCE9F7]">{{ section.lead.excerpt }}</p>
                        <div class="mt-4 flex items-center gap-2 text-xs text-[#C6D7EA]">
                            <svg viewBox="0 0 24 24" class="h-4 w-4 fill-none stroke-current" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="1" stroke-width="1.6"/><path d="M8 3v4M16 3v4M3 11h18" stroke-linecap="round" stroke-width="1.6"/></svg>
                            <time>{{ section.lead.publishedAt }}</time>
                        </div>
                    </a>
                </article>

                <div class="flex flex-col divide-y divide-[#DCE3EC]">
                    <article v-for="item in section.items" :key="item.id" class="group py-4 first:pt-0 last:pb-0">
                        <a :href="item.href" class="grid grid-cols-[132px_1fr] items-start gap-4 sm:grid-cols-[168px_1fr]">
                            <img
                                :src="item.image"
                                :alt="item.imageAlt"
                                class="aspect-[16/10] w-full object-cover"
                                @error="$event.target.src = item.fallbackImage"
                            />
                            <div class="min-w-0">
                                <span class="inline-flex bg-[#102B55] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-white">{{ item.category }}</span>
                                <h3 class="mb-0 mt-1.5 text-[15px] font-bold leading-snug text-[#14243B] transition-colors group-hover:text-[#0759A5] sm:text-base">{{ item.title }}</h3>
                                <div class="mt-1.5 flex items-center gap-2 text-[11px] text-[#718096]">
                                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 fill-none stroke-current" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="1" stroke-width="1.6"/><path d="M8 3v4M16 3v4M3 11h18" stroke-linecap="round" stroke-width="1.6"/></svg>
                                    <time>{{ item.publishedAt }}</time>
                                </div>
                            </div>
                        </a>
                    </article>
                </div>
            </div>

            <div v-else class="grid gap-4 md:grid-cols-[1.1fr_.9fr]">
                <div class="flex min-h-56 flex-col justify-end bg-[#EEF2F6] p-6 text-[#53647A] md:min-h-72"><p class="text-sm">{{ labels.newsEmpty }}</p></div>
                <div class="flex items-center border-y border-[#DCE3EC] py-5 text-sm leading-relaxed text-[#53647A]">{{ labels.newsPlaceholder }}</div>
            </div>
        </div>
    </section>
</template>
