<script setup>
import { Link } from '@inertiajs/vue3';
import SocialLinks from '@/Components/Landing/SocialLinks.vue';

defineProps({ brand: { type: String, required: true }, navigation: { type: Array, default: () => [] }, utilityLinks: { type: Array, default: () => [] }, footer: { type: Object, required: true }, labels: { type: Object, required: true }, socialLinks: { type: Array, default: () => [] } });
</script>

<template>
    <footer id="kontak" class="relative overflow-hidden bg-[#102B55] text-[#EDF4FC]">

        <!-- Background Image -->
        <img
            src="/images/footer-background.png"
            alt=""
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 h-full w-full object-cover z-30"
        />

        <!-- Background Overlay -->
        <div
            class="absolute inset-0 bg-gradient-to-b from-[#102B55]/90 via-[#102B55]/95 to-[#102B55]"
            aria-hidden="true"
        ></div>

        <!-- Footer Content -->
        <div class="relative z-40">
            <div class="mx-auto grid w-[calc(100%-2rem)] max-w-[1328px] grid-cols-2 gap-x-5 gap-y-7 py-8 md:grid-cols-4 md:gap-8">
                <div class="flex flex-col items-start md:border-r md:border-[#547097]">
                    <img :src="brand" alt="TVRI" class="mb-2 w-20"/>
                    <strong class="text-sm uppercase">Kalimantan Barat</strong>
                    <p class="mt-3 text-xs leading-relaxed text-[#D1DCED]">{{ footer.statement }}</p>
                </div>

                <nav aria-label="Navigasi footer" class="flex flex-col items-start gap-2 text-xs">
                    <h2 class="mb-1 text-sm font-bold text-white">{{ labels.footerNavigation }}</h2>
                    <a v-for="item in navigation" :key="item.href" :href="item.href" class="hover:underline">{{ item.label }}</a>
                    <Link href="/map" class="hover:underline">{{ labels.mapLink }}</Link>
                </nav>

                <nav aria-label="Informasi footer" class="flex flex-col items-start gap-2 text-xs">
                    <h2 class="mb-1 text-sm font-bold text-white">{{ labels.footerInformation }}</h2>
                    <a v-for="item in utilityLinks" :key="item.href" :href="item.href" class="hover:underline">{{ item.label }}</a>
                    <span class="leading-relaxed text-[#C2D0E1]">{{ footer.informationLabel }}</span>
                </nav>

                <div class="flex flex-col items-start gap-3 text-xs">
                    <h2 class="text-sm font-bold text-white">{{ labels.footerService }}</h2>
                    <p class="m-0 leading-relaxed text-[#C2D0E1]">{{ footer.serviceDescription }}</p>
                    <Link href="/map" class="inline-flex min-h-10 items-center gap-2 border border-[#8AA0BC] px-3 text-white hover:bg-white/10">{{ labels.footerMap }} →</Link>
                    <div v-if="socialLinks.length" class="mt-1">
                        <h3 class="mb-2 text-[11px] font-semibold uppercase tracking-widest text-[#8FA9C6]">{{ labels.footerFollow }}</h3>
                        <SocialLinks :links="socialLinks" variant="buttons" />
                    </div>
                </div>
            </div>

            <!-- Copyright -->
            <div class="border-t border-[#405C82] bg-[#0C254B]/90 py-3 text-[11px] text-[#D0DCEB]">
                <div class="mx-auto flex w-[calc(100%-2rem)] max-w-[1328px] flex-col justify-between gap-3 sm:flex-row">
                    <span>© {{ new Date().getFullYear() }} {{ footer.copyrightName }}. {{ labels.copyright }}</span>
                    <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
                        <span class="text-[10px] text-[#8FA9C6]">{{ labels.demoNote }}</span>
                        <a :href="footer.privacyHref" class="hover:text-white">{{ labels.privacy }}</a>
                        <a :href="footer.sitemapHref" class="hover:text-white">{{ labels.sitemap }}</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</template>
