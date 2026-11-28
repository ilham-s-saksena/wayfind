<script setup>
import { computed, ref } from 'vue';

const props = defineProps({ schedule: { type: Object, required: true }, profile: { type: Object, required: true } });

const activeDay = ref(props.schedule.days?.[0]?.id || null);

const hasDays = computed(() => Boolean(props.schedule.days?.length));
</script>

<template>
    <section class="py-8">
        <div class="mx-auto grid w-[calc(100%-2rem)] max-w-[1328px] gap-7 lg:grid-cols-[.85fr_1.15fr] lg:gap-8">
            <section id="jadwal" aria-labelledby="schedule-title">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <h2 id="schedule-title" class="m-0 flex items-center gap-3 text-lg font-bold text-[#102B55] md:text-xl">
                        <span class="h-6 w-1 rounded-sm bg-[#0759A5]" aria-hidden="true"></span>
                        {{ schedule.title }}
                    </h2>
                    <a :href="schedule.moreHref" class="whitespace-nowrap text-xs font-semibold text-[#0759A5] hover:underline">{{ schedule.moreLabel }} <span aria-hidden="true">→</span></a>
                </div>

                <div v-if="hasDays">
                    <div class="flex flex-wrap border border-[#DCE3EC]" role="tablist" aria-label="Pilihan hari jadwal siaran">
                        <button
                            v-for="day in schedule.days"
                            :key="day.id"
                            type="button"
                            role="tab"
                            :aria-selected="activeDay === day.id"
                            :class="activeDay === day.id ? 'bg-[#0759A5] text-white' : 'bg-white text-[#465A72] hover:bg-[#F4F8FD]'"
                            class="min-h-11 flex-1 border-r border-[#DCE3EC] px-2 text-sm font-semibold transition-colors last:border-r-0 focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-[#1473C9]"
                            @click="activeDay = day.id"
                        >
                            {{ day.label }}
                        </button>
                    </div>

                    <div v-for="day in schedule.days" v-show="activeDay === day.id" :key="day.id" role="tabpanel" class="border border-t-0 border-[#DCE3EC] bg-white px-4">
                        <dl class="m-0 divide-y divide-[#EDF1F5]">
                            <div v-for="item in day.items" :key="item.id" class="flex items-center gap-4 py-3 text-sm">
                                <dt class="w-14 shrink-0 font-semibold tabular-nums text-[#0759A5]">{{ item.time }}</dt>
                                <dd class="m-0 flex items-center gap-3 text-[#31445D]">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#B9C7D8]" aria-hidden="true"></span>
                                    {{ item.title }}
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <p class="mb-0 mt-2 text-[11px] text-[#718096]">{{ schedule.timezone }} · {{ schedule.note }}</p>
                </div>

                <div v-else class="min-h-44 border border-[#E7EDF4] p-4">
                    <div class="bg-[#0759A5] px-3 py-2 text-sm font-semibold text-white">{{ schedule.emptyTitle || schedule.title }}</div>
                    <p class="mt-5 text-sm leading-relaxed text-[#53647A]">{{ schedule.emptyMessage }}</p>
                    <span class="text-xs text-[#718096]">{{ schedule.timezone }}</span>
                </div>
            </section>

            <section id="profil" aria-labelledby="profile-title" class="relative flex h-full min-h-[280px] items-center overflow-hidden bg-[#F1F6FC]">
                <img :src="profile.image" :alt="profile.imageAlt" class="absolute inset-y-0 right-0 h-full w-1/2 object-cover" />
                <div class="absolute inset-0 bg-gradient-to-r from-[#F1F6FC] via-[#F1F6FC]/95 to-[#F1F6FC]/20" aria-hidden="true"></div>

                <div class="relative max-w-[78%] p-5 md:max-w-[62%] md:p-6">
                    <h2 id="profile-title" class="m-0 flex items-center gap-3 text-lg font-bold text-[#102B55] md:text-xl">
                        <span class="h-6 w-1 rounded-sm bg-[#0759A5]" aria-hidden="true"></span>
                        {{ profile.title }}
                    </h2>
                    <p class="mb-0 mt-4 text-sm leading-relaxed text-[#31445D]">{{ profile.description }}</p>

                    <dl v-if="profile.facts?.length" class="mb-0 mt-4 grid gap-2 border-t border-[#DCE3EC] pt-3 text-xs sm:grid-cols-3 sm:gap-3">
                        <div v-for="fact in profile.facts" :key="fact.label">
                            <dt class="text-[10px] uppercase tracking-widest text-[#718096]">{{ fact.label }}</dt>
                            <dd class="m-0 mt-0.5 font-semibold text-[#102B55]">{{ fact.value }}</dd>
                        </div>
                    </dl>

                    <a :href="profile.moreHref" class="mt-5 inline-flex min-h-11 items-center gap-2 bg-[#102B55] px-4 text-xs font-semibold text-white transition-colors hover:bg-[#0759A5]">{{ profile.moreLabel }} <span aria-hidden="true">→</span></a>
                </div>
            </section>
        </div>
    </section>
</template>
