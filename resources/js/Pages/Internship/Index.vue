<script setup>
import { Head } from '@inertiajs/vue3';
import InternshipHeader from '@/Components/Internship/InternshipHeader.vue';
import InternshipHero from '@/Components/Internship/InternshipHero.vue';
import InternshipOverview from '@/Components/Internship/InternshipOverview.vue';
import DivisionGrid from '@/Components/Internship/DivisionGrid.vue';
import SiteFooter from '@/Components/Landing/SiteFooter.vue';

const props = defineProps({
    content: { type: Object, required: true },
});

const content = props.content;
const portal = {
    totals: content.totals,
    divisions: content.divisions.items,
};
</script>

<template>
    <Head :title="content.title" />
    <div class="min-h-screen bg-white font-sans text-[#14243B] antialiased">
        <InternshipHeader
            :brand="content.brand"
            :navigation="content.navigation"
            :utility-links="content.utilityLinks"
            :labels="content.headerLabels"
            :active-href="content.activeHref"
            :social-links="content.socialLinks"
        />

        <main>
            <InternshipHero :hero="content.hero" />

            <InternshipOverview
                :totals="portal.totals"
                :labels="content.stats"
                :heading="content.overviewHeading"
                :note="content.statsNote"
            />

            <section id="divisi" aria-labelledby="division-section-title" class="scroll-mt-6">
                <div class="mx-auto w-[calc(100%-2rem)] max-w-[1328px] py-9 md:py-12">
                    <div class="mb-6 flex flex-wrap items-end justify-between gap-3 border-b border-[#DCE3EC] pb-4">
                        <div>
                            <p class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.18em] text-[#0759A5]">{{ content.divisions.eyebrow }}</p>
                            <h2 id="division-section-title" class="m-0 text-2xl font-bold tracking-tight text-[#102B55] md:text-3xl">{{ content.divisions.title }}</h2>
                        </div>
                        <p class="m-0 max-w-[460px] text-sm leading-relaxed text-[#53647A]">{{ content.divisions.description }}</p>
                    </div>

                    <DivisionGrid :divisions="portal.divisions" :labels="content.divisionCard" :empty="content.divisions.empty" />
                </div>
            </section>

            <section aria-labelledby="queue-note-title" class="border-y border-[#DCE3EC] bg-[#F4F8FD]">
                <div class="mx-auto flex w-[calc(100%-2rem)] max-w-[1328px] flex-col gap-4 py-7 md:flex-row md:items-start md:justify-between md:gap-10">
                    <div class="max-w-[720px]">
                        <h2 id="queue-note-title" class="m-0 flex items-center gap-2.5 text-base font-bold text-[#102B55]">
                            <span class="h-4 w-1 rounded-sm bg-[#0759A5]" aria-hidden="true"></span>
                            {{ content.queueNote.title }}
                        </h2>
                        <p class="mb-0 mt-2 text-sm leading-relaxed text-[#465A72]">{{ content.queueNote.description }}</p>
                    </div>
                    <a
                        :href="content.queueNote.href"
                        class="inline-flex min-h-11 shrink-0 items-center gap-2 self-start border border-[#CBD7E4] bg-white px-4 text-sm font-semibold text-[#0759A5] transition-colors hover:border-[#0759A5] hover:bg-[#E8F1FB] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1473C9]"
                    >
                        {{ content.queueNote.action }}
                        <span aria-hidden="true">→</span>
                    </a>
                </div>
            </section>

            <section aria-labelledby="application-title" class="border-b border-[#DCE3EC] bg-white">
                <div class="mx-auto w-[calc(100%-2rem)] max-w-[1328px] py-9">
                    <h2 id="application-title" class="m-0 flex items-center gap-2.5 text-xl font-bold text-[#102B55]">
                        <span class="h-5 w-1 rounded-sm bg-[#0759A5]" aria-hidden="true"></span>
                        {{ content.detail.applicationTitle }}
                    </h2>
                    <ol class="mb-0 mt-5 grid list-none gap-4 p-0 md:grid-cols-4">
                        <li v-for="(step, index) in content.application.steps" :key="step" class="border-t-2 border-[#DCE3EC] pt-3">
                            <p class="m-0 text-[11px] font-semibold uppercase tracking-widest text-[#0759A5]">Langkah {{ index + 1 }}</p>
                            <p class="m-0 mt-1.5 text-sm leading-relaxed text-[#465A72]">{{ step }}</p>
                        </li>
                    </ol>
                    <p class="mb-0 mt-5 max-w-[820px] border-l-2 border-[#B7791F] bg-[#FCF7EC] px-4 py-3 text-xs leading-5 text-[#7A5310]">{{ content.application.note }}</p>
                </div>
            </section>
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
