<script setup>
import { Head, Link } from '@inertiajs/vue3';
import SiteHeader from '@/Components/Landing/SiteHeader.vue';
import LandingHero from '@/Components/Landing/LandingHero.vue';
import LatestNews from '@/Components/Landing/LatestNews.vue';
import BroadcastSections from '@/Components/Landing/BroadcastSections.vue';
import ScheduleAbout from '@/Components/Landing/ScheduleAbout.vue';
import PhotoGallery from '@/Components/Landing/PhotoGallery.vue';
import SiteFooter from '@/Components/Landing/SiteFooter.vue';

const props = defineProps({
    content: { type: Object, required: true },
});

const content = props.content;
</script>

<template>
    <Head :title="content.title" />
    <div id="beranda" class="min-h-screen bg-white font-sans text-[#14243B] antialiased">
        <SiteHeader :brand="content.logo" :navigation="content.navigation" :utility-links="content.utilityLinks" :labels="content.labels" :social-links="content.socialLinks" />
        <main>
            <LandingHero :slide="content.heroSlides[0]" />
            <LatestNews :section="content.news" :labels="content.labels" />
            <BroadcastSections :live="content.live" :programs="content.programs" />
            <ScheduleAbout :schedule="content.schedule" :profile="content.profile" />
            <PhotoGallery :gallery="content.gallery" :labels="content.labels" />
            <section id="program-magang" aria-labelledby="internship-title" class="border-t border-[#DCE3EC] bg-[#F4F8FD] py-6">
                <div class="mx-auto flex w-[calc(100%-2rem)] max-w-[1328px] flex-col justify-between gap-4 sm:flex-row sm:items-center">
                    <div><p class="mb-1 text-[11px] font-semibold uppercase tracking-widest text-[#0759A5]">{{ content.labels.serviceEyebrow }}</p><h2 id="internship-title" class="m-0 text-xl font-bold text-[#102B55]">{{ content.internship.title }}</h2><p class="mb-0 mt-1 text-sm text-[#53647A]">{{ content.internship.description }}</p></div>
                    <Link href="/magang" class="inline-flex min-h-11 shrink-0 items-center gap-2 self-start border border-[#CBD7E4] bg-white px-4 text-xs font-semibold text-[#0759A5] hover:border-[#0759A5] hover:bg-[#E8F1FB]">{{ content.internship.status }} <span aria-hidden="true">→</span></Link>
                </div>
            </section>
        </main>
        <SiteFooter :brand="content.logo" :navigation="content.navigation" :utility-links="content.utilityLinks" :footer="content.footer" :labels="content.labels" :social-links="content.socialLinks" />
    </div>
</template>
