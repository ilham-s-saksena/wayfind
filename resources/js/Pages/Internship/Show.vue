<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import InternshipHeader from '@/Components/Internship/InternshipHeader.vue';
import AvailabilityBadge from '@/Components/Internship/AvailabilityBadge.vue';
import CapacityIndicator from '@/Components/Internship/CapacityIndicator.vue';
import AvailabilityTimeline from '@/Components/Internship/AvailabilityTimeline.vue';
import ActiveInternList from '@/Components/Internship/ActiveInternList.vue';
import SiteFooter from '@/Components/Landing/SiteFooter.vue';
const props = defineProps({
    content: { type: Object, required: true },
    division: { type: Object, default: null },
});

const content = props.content;
const capacityLabels = computed(() => content.detail.capacityLabels);
</script>

<template>
    <Head :title="division ? `${division.name} · ${content.title}` : content.title" />
    <div class="min-h-screen bg-white font-sans text-[#14243B] antialiased">
        <InternshipHeader
            :brand="content.brand"
            :navigation="content.navigation"
            :utility-links="content.utilityLinks"
            :labels="content.headerLabels"
            :active-href="content.activeHref"
        />

        <main v-if="division">
            <section class="border-b border-[#DCE3EC] bg-[#F4F8FD]">
                <div class="mx-auto w-[calc(100%-2rem)] max-w-[1328px] py-6 md:py-8">
                    <nav aria-label="Breadcrumb" class="mb-4 text-xs text-[#718096]">
                        <ol class="m-0 flex list-none flex-wrap items-center gap-2 p-0">
                            <li><Link href="/" class="hover:text-[#0759A5]">Beranda</Link></li>
                            <li aria-hidden="true">/</li>
                            <li><Link :href="content.activeHref" class="hover:text-[#0759A5]">Program Magang</Link></li>
                            <li aria-hidden="true">/</li>
                            <li><span class="font-semibold text-[#102B55]" aria-current="page">{{ division.name }}</span></li>
                        </ol>
                    </nav>

                    <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
                        <div class="max-w-[720px]">
                            <p class="mb-2 text-[11px] font-semibold uppercase tracking-[0.18em] text-[#0759A5]">{{ division.category }}</p>
                            <h1 class="m-0 text-[clamp(1.8rem,3.4vw,2.6rem)] font-bold leading-tight tracking-tight text-[#102B55]">{{ division.name }}</h1>
                            <p class="mb-0 mt-3 max-w-[640px] text-base leading-relaxed text-[#53647A]">{{ division.description }}</p>
                        </div>
                        <div class="flex shrink-0 flex-col items-start gap-2 md:items-end">
                            <AvailabilityBadge :status="division.availability" :label="division.statusLabel" />
                            <p class="m-0 max-w-[280px] text-xs leading-5 text-[#53647A] md:text-right">{{ division.statusDescription }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <div class="mx-auto grid w-[calc(100%-2rem)] max-w-[1328px] gap-8 py-8 lg:grid-cols-[1fr_360px] lg:gap-10 lg:py-10">
                <div class="min-w-0">
                    <section aria-labelledby="overview-title">
                        <h2 id="overview-title" class="m-0 flex items-center gap-2.5 text-xl font-bold text-[#102B55]">
                            <span class="h-5 w-1 rounded-sm bg-[#0759A5]" aria-hidden="true"></span>
                            {{ content.detail.overviewTitle }}
                        </h2>
                        <p class="mb-0 mt-4 text-base leading-relaxed text-[#465A72]">{{ division.summary }}</p>
                        <dl class="mb-0 mt-5 grid gap-x-6 gap-y-4 border-y border-[#DCE3EC] py-4 sm:grid-cols-3">
                            <div>
                                <dt class="text-[11px] uppercase tracking-widest text-[#718096]">{{ content.detail.categoryLabel }}</dt>
                                <dd class="m-0 mt-1 text-sm font-semibold text-[#102B55]">{{ division.category }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] uppercase tracking-widest text-[#718096]">{{ content.detail.durationLabel }}</dt>
                                <dd class="m-0 mt-1 text-sm font-semibold text-[#102B55]">{{ division.duration }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] uppercase tracking-widest text-[#718096]">{{ content.detail.capacityLabels.capacity }}</dt>
                                <dd class="m-0 mt-1 text-sm font-semibold text-[#102B55]">{{ division.capacity }} {{ content.divisionCard.slot }}</dd>
                            </div>
                        </dl>
                    </section>

                    <section aria-labelledby="activities-title" class="mt-8 border-t border-[#DCE3EC] pt-6">
                        <h2 id="activities-title" class="m-0 flex items-center gap-2.5 text-xl font-bold text-[#102B55]">
                            <span class="h-5 w-1 rounded-sm bg-[#0759A5]" aria-hidden="true"></span>
                            {{ content.detail.activitiesTitle }}
                        </h2>
                        <ul class="mb-0 mt-4 grid list-none gap-2.5 p-0 sm:grid-cols-2">
                            <li v-for="activity in division.activities" :key="activity" class="flex gap-2.5 border-l-2 border-[#DCE3EC] pl-3 text-sm leading-relaxed text-[#465A72]">
                                <span>{{ activity }}</span>
                            </li>
                        </ul>
                    </section>

                    <section aria-labelledby="requirements-title" class="mt-8 border-t border-[#DCE3EC] pt-6">
                        <h2 id="requirements-title" class="m-0 flex items-center gap-2.5 text-xl font-bold text-[#102B55]">
                            <span class="h-5 w-1 rounded-sm bg-[#0759A5]" aria-hidden="true"></span>
                            {{ content.detail.requirementsTitle }}
                        </h2>
                        <ul class="mb-0 mt-4 grid list-none gap-2.5 p-0">
                            <li v-for="requirement in division.requirements" :key="requirement" class="flex gap-2.5 text-sm leading-relaxed text-[#465A72]">
                                <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#0759A5]" aria-hidden="true"></span>
                                <span>{{ requirement }}</span>
                            </li>
                        </ul>
                    </section>

                    <section aria-labelledby="interns-title" class="mt-8 border-t border-[#DCE3EC] pt-6">
                        <div class="mb-4 flex items-baseline justify-between gap-3">
                            <h2 id="interns-title" class="m-0 flex items-center gap-2.5 text-xl font-bold text-[#102B55]">
                                <span class="h-5 w-1 rounded-sm bg-[#0759A5]" aria-hidden="true"></span>
                                {{ content.detail.internsTitle }}
                            </h2>
                            <span class="text-xs text-[#718096]">{{ division.activePlacements.length }} / {{ division.capacity }}</span>
                        </div>
                        <ActiveInternList
                            :placements="division.activePlacements"
                            :labels="{ ...content.detail.internTable, title: content.detail.internsTitle }"
                            :empty-message="content.detail.internsEmpty"
                            :privacy-note="content.detail.privacyNote"
                        />
                    </section>

                    <section aria-labelledby="detail-application-title" class="mt-8 border-t border-[#DCE3EC] pt-6">
                        <h2 id="detail-application-title" class="m-0 flex items-center gap-2.5 text-xl font-bold text-[#102B55]">
                            <span class="h-5 w-1 rounded-sm bg-[#0759A5]" aria-hidden="true"></span>
                            {{ content.detail.applicationTitle }}
                        </h2>
                        <ol class="mb-0 mt-4 grid list-none gap-3 p-0">
                            <li v-for="(step, index) in content.application.steps" :key="step" class="flex gap-3">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center border border-[#CBD7E4] text-[11px] font-bold text-[#0759A5]" aria-hidden="true">{{ index + 1 }}</span>
                                <span class="text-sm leading-relaxed text-[#465A72]">{{ step }}</span>
                            </li>
                        </ol>
                        <p class="mb-0 mt-4 border-l-2 border-[#B7791F] bg-[#FCF7EC] px-4 py-3 text-xs leading-5 text-[#7A5310]">{{ content.application.note }}</p>
                    </section>
                </div>

                <aside class="min-w-0">
                    <div class="border border-[#DCE3EC] bg-white">
                        <div class="border-b border-[#DCE3EC] bg-[#F7F9FC] px-5 py-3">
                            <h2 class="m-0 text-sm font-bold uppercase tracking-wide text-[#102B55]">{{ content.detail.capacityTitle }}</h2>
                        </div>
                        <div class="p-5">
                            <CapacityIndicator
                                :capacity="division.capacity"
                                :occupied="division.occupied"
                                :available="division.available"
                                :labels="capacityLabels"
                                :closed="division.availability === 'closed'"
                            />

                            <div v-if="division.availability !== 'closed'" class="mt-4 border-t border-[#EDF1F5] pt-3">
                                <p class="m-0 text-[11px] font-semibold uppercase tracking-widest text-[#718096]">{{ content.detail.nextAvailabilityLabel }}</p>
                                <p v-if="division.nextAvailability" class="m-0 mt-1 text-sm font-semibold text-[#102B55]">
                                    {{ division.nextAvailability.label }}
                                    <span class="block text-xs font-normal text-[#53647A]">{{ division.nextAvailability.slots }} {{ content.divisionCard.slotExpected }}</span>
                                </p>
                                <p v-else class="m-0 mt-1 text-sm text-[#53647A]">
                                    {{ division.available > 0 ? content.detail.availableNow : content.detail.notScheduled }}
                                </p>
                            </div>

                            <div v-if="division.closedNote" class="mt-4 border border-[#DCE3EC] bg-[#EEF2F6] px-3 py-2.5">
                                <p class="m-0 text-[11px] font-semibold uppercase tracking-widest text-[#53647A]">{{ content.detail.closedLabel }}</p>
                                <p class="m-0 mt-1 text-xs leading-5 text-[#53647A]">{{ division.closedNote }}</p>
                            </div>

                            <dl class="mb-0 mt-4 grid gap-2 border-t border-[#EDF1F5] pt-3 text-xs">
                                <div class="flex justify-between gap-3">
                                    <dt class="text-[#718096]">{{ content.detail.categoryLabel }}</dt>
                                    <dd class="m-0 text-right font-semibold text-[#102B55]">{{ division.category }}</dd>
                                </div>
                                <div class="flex justify-between gap-3">
                                    <dt class="text-[#718096]">{{ content.detail.durationLabel }}</dt>
                                    <dd class="m-0 text-right font-semibold text-[#102B55]">{{ division.duration }}</dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <div class="mt-4 border border-[#DCE3EC] bg-[#F7F9FC] p-5">
                        <h2 class="m-0 text-sm font-bold text-[#102B55]">{{ content.detail.timelineTitle }}</h2>
                        <div class="mt-3">
                            <AvailabilityTimeline
                                v-if="division.availability !== 'closed'"
                                :capacity="division.capacity"
                                :occupied="division.occupied"
                                :available="division.available"
                                :timeline="division.timeline"
                                :labels="content.detail.timelineLabels"
                            />
                            <p v-else class="m-0 text-xs leading-5 text-[#53647A]">{{ division.closedNote }}</p>
                        </div>
                    </div>

                    <Link
                        v-if="division.isAccepting"
                        :href="`/magang/${division.slug}/daftar`"
                        class="mt-4 inline-flex min-h-12 w-full items-center justify-center gap-2 bg-[#0759A5] px-4 text-sm font-semibold text-white transition-colors hover:bg-[#102B55] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1473C9]"
                    >
                        {{ content.divisionCard.apply }}
                        <span aria-hidden="true">→</span>
                    </Link>
                    <p v-else class="m-0 mt-4 border border-[#DCE3EC] bg-[#EEF2F6] px-4 py-3 text-xs leading-5 text-[#53647A]">
                        {{ content.divisionCard.applyClosed }}
                    </p>

                    <Link
                        :href="content.activeHref"
                        class="mt-3 inline-flex min-h-11 w-full items-center justify-center gap-2 border border-[#CBD7E4] bg-white px-4 text-sm font-semibold text-[#0759A5] transition-colors hover:border-[#0759A5] hover:bg-[#E8F1FB] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1473C9]"
                    >
                        <span aria-hidden="true">←</span>
                        {{ content.detail.backToPortal }}
                    </Link>
                </aside>
            </div>
        </main>

        <main v-else>
            <div class="mx-auto w-[calc(100%-2rem)] max-w-[720px] py-20 text-center">
                <p class="mb-2 text-[11px] font-semibold uppercase tracking-[0.18em] text-[#0759A5]">Program Magang</p>
                <h1 class="m-0 text-2xl font-bold text-[#102B55]">{{ content.detail.notFoundTitle }}</h1>
                <p class="mb-0 mt-3 text-sm leading-relaxed text-[#53647A]">{{ content.detail.notFoundDescription }}</p>
                <Link :href="content.activeHref" class="mt-6 inline-flex min-h-11 items-center gap-2 border border-[#0759A5] px-4 text-sm font-semibold text-[#0759A5] hover:bg-[#E8F1FB]">
                    <span aria-hidden="true">←</span>
                    {{ content.detail.backToPortal }}
                </Link>
            </div>
        </main>

        <SiteFooter
            :brand="content.brand"
            :navigation="content.navigation"
            :utility-links="content.utilityLinks"
            :footer="content.footer"
            :labels="content.footerLabels"
            :social-links="content.socialLinks"
        />
    </div>
</template>
