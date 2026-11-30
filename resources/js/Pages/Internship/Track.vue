<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import InternshipHeader from '@/Components/Internship/InternshipHeader.vue';
import SiteFooter from '@/Components/Landing/SiteFooter.vue';
import AvailabilityBadge from '@/Components/Internship/AvailabilityBadge.vue';

const props = defineProps({
    content: { type: Object, required: true },
    application: { type: Object, default: null },
});

const statusSteps = [
    { key: 'pending', label: 'Diterima' },
    { key: 'under_review', label: 'Ditinjau' },
    { key: 'approved', label: 'Disetujui' },
];

const progress = computed(() => {
    if (! props.application) return 0;

    return { pending: 0, under_review: 1, approved: 2, rejected: 1 }[props.application.status] ?? 0;
});

const isRejected = computed(() => props.application?.status === 'rejected');
</script>

<template>
    <Head :title="application ? `Status Pengajuan ${application.number} · TVRI Kalimantan Barat` : 'Lacak Pengajuan · TVRI Kalimantan Barat'" />

    <div class="min-h-screen bg-white font-sans text-[#14243B] antialiased">
        <InternshipHeader
            :brand="content.brand"
            :navigation="content.navigation"
            :utility-links="content.utilityLinks"
            :labels="content.headerLabels"
            active-href="/magang"
            :social-links="content.socialLinks"
        />

        <main>
            <section class="border-b border-[#DCE3EC] bg-[#F4F8FD]">
                <div class="mx-auto w-[calc(100%-2rem)] max-w-[900px] py-8 md:py-10">
                    <nav aria-label="Breadcrumb" class="mb-4 text-xs text-[#718096]">
                        <ol class="m-0 flex list-none flex-wrap items-center gap-2 p-0">
                            <li><Link href="/" class="hover:text-[#0759A5]">Beranda</Link></li>
                            <li aria-hidden="true">/</li>
                            <li><Link href="/magang" class="hover:text-[#0759A5]">Program Magang</Link></li>
                            <li aria-hidden="true">/</li>
                            <li><span class="font-semibold text-[#102B55]" aria-current="page">Lacak Pengajuan</span></li>
                        </ol>
                    </nav>

                    <p class="mb-2 text-[11px] font-semibold uppercase tracking-[0.18em] text-[#0759A5]">Status pengajuan</p>
                    <h1 class="m-0 text-[clamp(1.7rem,3.2vw,2.4rem)] font-bold leading-tight tracking-tight text-[#102B55]">
                        {{ application ? 'Status Pengajuan Magang' : 'Pengajuan tidak ditemukan' }}
                    </h1>
                    <p class="mb-0 mt-2 max-w-[640px] text-sm leading-relaxed text-[#53647A] md:text-base">
                        {{ application
                            ? 'Pantau perkembangan pengajuan magang Anda di TVRI Kalimantan Barat.'
                            : 'Tautan pelacakan yang Anda gunakan tidak valid atau sudah tidak berlaku.' }}
                    </p>
                </div>
            </section>

            <div class="mx-auto w-[calc(100%-2rem)] max-w-[900px] py-8 md:py-10">
                <template v-if="application">
                    <div class="border border-[#DCE3EC] bg-white">
                        <div class="flex flex-wrap items-start justify-between gap-3 border-b border-[#DCE3EC] bg-[#F7F9FC] px-5 py-4">
                            <div>
                                <p class="m-0 text-[10px] font-semibold uppercase tracking-widest text-[#718096]">Nomor pendaftaran</p>
                                <p class="m-0 mt-0.5 font-mono text-lg font-bold tracking-wide text-[#102B55]">{{ application.number }}</p>
                            </div>
                            <AvailabilityBadge
                                :status="{ pending: 'limited', under_review: 'limited', approved: 'available', rejected: 'full' }[application.status] || 'closed'"
                                :label="application.statusLabel"
                                show-icon
                            />
                        </div>

                        <div class="px-5 py-5">
                            <div class="border-l-2 px-4 py-3" :class="isRejected ? 'border-[#C43D3D] bg-[#FCF3F3]' : application.status === 'approved' ? 'border-[#16834A] bg-[#F1F8F4]' : 'border-[#0759A5] bg-[#F4F8FD]'">
                                <p class="m-0 text-sm font-bold" :class="isRejected ? 'text-[#A02E2E]' : application.status === 'approved' ? 'text-[#116A3D]' : 'text-[#102B55]'">
                                    {{ application.statusTitle }}
                                </p>
                                <p class="m-0 mt-1 text-sm leading-relaxed text-[#465A72]">{{ application.statusDescription }}</p>
                            </div>

                            <div class="mt-5" v-if="!isRejected">
                                <ol class="m-0 flex list-none gap-1 p-0" aria-label="Tahapan pengajuan">
                                    <li v-for="(step, index) in statusSteps" :key="step.key" class="flex-1">
                                        <div class="h-1.5 w-full" :class="index <= progress ? 'bg-[#0759A5]' : 'bg-[#EEF2F6]'" aria-hidden="true"></div>
                                        <p class="m-0 mt-1.5 text-[10px] font-semibold uppercase tracking-wide" :class="index <= progress ? 'text-[#0759A5]' : 'text-[#A0AEC0]'">{{ step.label }}</p>
                                    </li>
                                </ol>
                            </div>

                            <dl class="mb-0 mt-6 grid gap-x-6 gap-y-3 border-y border-[#DCE3EC] py-4 sm:grid-cols-2">
                                <div>
                                    <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Nama pelamar</dt>
                                    <dd class="m-0 text-sm font-semibold text-[#102B55]">{{ application.name }}</dd>
                                </div>
                                <div>
                                    <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Divisi tujuan</dt>
                                    <dd class="m-0 text-sm font-semibold text-[#102B55]">{{ application.division }}</dd>
                                </div>
                                <div>
                                    <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Institusi</dt>
                                    <dd class="m-0 text-sm text-[#465A72]">{{ application.institution }}</dd>
                                </div>
                                <div>
                                    <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Tanggal pengajuan</dt>
                                    <dd class="m-0 text-sm text-[#465A72]">{{ application.submittedAt }}</dd>
                                </div>
                                <div>
                                    <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Rencana periode</dt>
                                    <dd class="m-0 text-sm text-[#465A72]">{{ application.periodStart }} – {{ application.periodEnd }}</dd>
                                </div>
                                <div>
                                    <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Pembaruan status terakhir</dt>
                                    <dd class="m-0 text-sm text-[#465A72]">{{ application.lastUpdated }}</dd>
                                </div>
                            </dl>

                            <p class="m-0 mt-4 border-l-2 border-[#B7791F] bg-[#FCF7EC] px-4 py-3 text-xs leading-5 text-[#7A5310]">
                                Informasi lebih lanjut mengenai hasil seleksi akan disampaikan melalui email atau WhatsApp yang Anda daftarkan. Mohon periksa email secara berkala.
                            </p>
                        </div>
                    </div>

                    <div class="mt-5 flex flex-wrap gap-2">
                        <Link href="/magang" class="inline-flex min-h-11 items-center gap-2 border border-[#CBD7E4] bg-white px-4 text-sm font-semibold text-[#0759A5] hover:bg-[#F4F8FD]">
                            <span aria-hidden="true">←</span> Portal Magang
                        </Link>
                    </div>
                </template>

                <div v-else class="border border-[#DCE3EC] bg-white px-6 py-12 text-center">
                    <p class="m-0 text-sm leading-relaxed text-[#53647A]">
                        Pastikan Anda membuka tautan lengkap dari email konfirmasi. Jika masalah berlanjut, hubungi koordinator magang TVRI Kalimantan Barat.
                    </p>
                    <Link href="/magang" class="mt-5 inline-flex min-h-11 items-center gap-2 bg-[#0759A5] px-4 text-sm font-semibold text-white hover:bg-[#102B55]">
                        Kembali ke portal magang
                    </Link>
                </div>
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
