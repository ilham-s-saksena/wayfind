<script setup>
defineProps({ live: { type: Object, required: true }, programs: { type: Object, required: true } });
</script>

<template>
    <section class="bg-[#F4F8FD] py-8" aria-label="Siaran dan program">
        <div class="mx-auto grid w-[calc(100%-2rem)] max-w-[1328px] gap-7 lg:grid-cols-[.78fr_1.22fr] lg:gap-8">
            <section id="siaran-langsung" aria-labelledby="live-title" class="flex flex-col bg-[#102B55] p-5 text-white md:p-6">
                <div class="flex items-center justify-between gap-3">
                    <h2 id="live-title" class="m-0 flex items-center gap-2 text-lg font-bold md:text-xl">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-white text-[#102B55]">
                            <svg viewBox="0 0 20 20" class="h-3.5 w-3.5 fill-current" aria-hidden="true"><path d="m7 4.5 8 5.5-8 5.5z"/></svg>
                        </span>
                        {{ live.title }}
                    </h2>
                    <span class="border border-[#547097] px-2 py-1 text-[10px] font-semibold uppercase tracking-wide text-[#CBDDEE]">{{ live.status }}</span>
                </div>

                <p class="mb-4 mt-3 text-sm leading-relaxed text-[#DCE9F7]">{{ live.description }}</p>

                <img :src="live.image" :alt="live.imageAlt" class="aspect-[16/9] w-full object-cover" />

                <a
                    v-if="live.streamUrl"
                    :href="live.streamUrl"
                    class="mt-4 inline-flex min-h-11 items-center justify-center gap-2 bg-white px-4 text-sm font-semibold text-[#102B55] hover:bg-[#E8F1FB]"
                >
                    {{ live.actionLabel }}
                    <span aria-hidden="true">›</span>
                </a>
                <button v-else type="button" disabled class="mt-4 inline-flex min-h-11 cursor-not-allowed items-center justify-center gap-2 bg-white px-4 text-sm font-semibold text-[#102B55] opacity-70">
                    {{ live.actionLabel }}
                    <span aria-hidden="true">›</span>
                </button>

                <p v-if="live.availabilityNote" class="mb-0 mt-3 border-t border-white/15 pt-3 text-[11px] leading-4 text-[#B7CCE3]">{{ live.availabilityNote }}</p>
            </section>

            <section id="program" aria-labelledby="program-title" class="flex flex-col">
                <div class="mb-4 flex items-center justify-between gap-4">
                    <h2 id="program-title" class="m-0 flex items-center gap-3 text-lg font-bold text-[#102B55] md:text-xl">
                        <span class="h-6 w-1 rounded-sm bg-[#0759A5]" aria-hidden="true"></span>
                        {{ programs.title }}
                    </h2>
                    <a :href="programs.moreHref" class="whitespace-nowrap text-xs font-semibold text-[#0759A5] hover:underline">{{ programs.moreLabel }} <span aria-hidden="true">→</span></a>
                </div>

                <div v-if="programs.items.length" class="grid flex-1 grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-3">
                    <article v-for="program in programs.items" :key="program.id" class="group flex flex-col bg-white">
                        <div class="relative aspect-[4/3] overflow-hidden bg-[#102B55]">
                            <img
                                :src="program.image || program.fallbackImage"
                                :alt="program.imageAlt || program.title"
                                class="h-full w-full object-cover"
                                @error="$event.target.src = program.fallbackImage"
                            />
                            <span class="absolute left-0 top-0 bg-[#102B55]/90 px-2 py-1 text-[10px] font-semibold uppercase tracking-wide text-white">{{ program.category }}</span>
                        </div>
                        <div class="flex flex-1 flex-col p-3">
                            <h3 class="m-0 text-sm font-bold leading-snug text-[#102B55]">{{ program.title }}</h3>
                            <p class="mb-0 mt-1 text-xs leading-5 text-[#53647A]">{{ program.description }}</p>
                        </div>
                    </article>
                </div>

                <div v-else class="flex flex-1 flex-col items-center justify-center border border-[#E7EDF4] bg-white p-7 text-center">
                    <svg viewBox="0 0 32 32" class="mb-3 h-9 w-9 fill-none stroke-[#0759A5]" aria-hidden="true"><rect x="4" y="7" width="24" height="18" rx="1" stroke-width="1.5"/><path d="m13 12 8 4-8 4zM10 3l6 4m6-4-6 4" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/></svg>
                    <h3 class="font-bold text-[#102B55]">{{ programs.emptyTitle || programs.title }}</h3>
                    <p class="mt-2 max-w-sm text-sm leading-relaxed text-[#53647A]">{{ programs.emptyMessage }}</p>
                </div>
            </section>
        </div>
    </section>
</template>
