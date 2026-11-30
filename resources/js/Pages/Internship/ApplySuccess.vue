<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    application: { type: Object, required: true },
});
</script>

<template>
    <Head title="Pengajuan Terkirim" />

    <div class="flex min-h-screen flex-col bg-[#F7F9FC] font-sans text-[#14243B] antialiased">
        <header class="border-b border-[#DCE3EC] bg-white">
            <div class="mx-auto flex min-h-[76px] w-[calc(100%-2rem)] max-w-[900px] items-center justify-between gap-4">
                <Link href="/" class="flex items-center gap-3 text-sm font-bold uppercase text-[#102B55]">
                    <img src="/images/TVRI.svg" alt="TVRI" class="block h-auto w-[72px]">
                    <span class="border-l border-[#DCE3EC] pl-3">Kalimantan Barat</span>
                </Link>
                <Link href="/magang" class="text-xs font-semibold text-[#0759A5] hover:underline">Portal Magang</Link>
            </div>
        </header>

        <main class="flex-1">
            <div class="mx-auto w-[calc(100%-2rem)] max-w-[720px] py-10 md:py-14">
                <div class="border border-[#DCE3EC] bg-white">
                    <div class="border-b border-[#DCE3EC] bg-[#F4F8FD] px-5 py-4">
                        <p class="mb-1 text-[11px] font-semibold uppercase tracking-[0.16em] text-[#0759A5]">Konfirmasi pendaftaran</p>
                        <h1 class="m-0 text-xl font-bold tracking-tight text-[#102B55] md:text-2xl">Pengajuan magang berhasil dikirim</h1>
                    </div>

                    <div class="px-5 py-6">
                        <div class="flex items-start gap-3 border-l-2 border-[#16834A] bg-[#F1F8F4] px-4 py-3">
                            <svg viewBox="0 0 24 24" class="mt-0.5 h-5 w-5 shrink-0 fill-none stroke-[#16834A]" aria-hidden="true">
                                <path d="m5 12 4 4L19 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                            </svg>
                            <div>
                                <p class="m-0 text-sm font-semibold text-[#116A3D]">Terima kasih, {{ application.name }}.</p>
                                <p class="m-0 mt-1 text-xs leading-5 text-[#465A72]">
                                    Pengajuan Anda telah kami terima dan berstatus <strong>menunggu peninjauan</strong>. Tim koordinator magang akan memverifikasi data dan dokumen Anda.
                                </p>
                            </div>
                        </div>

                        <dl class="mt-5 grid gap-x-6 gap-y-3 border-y border-[#DCE3EC] py-4 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Nomor pendaftaran</dt>
                                <dd class="m-0 mt-0.5 font-mono text-lg font-bold tracking-wide text-[#102B55]">{{ application.number }}</dd>
                            </div>
                            <div>
                                <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Divisi</dt>
                                <dd class="m-0 text-sm font-semibold text-[#102B55]">{{ application.division }}</dd>
                            </div>
                            <div>
                                <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Waktu pengajuan</dt>
                                <dd class="m-0 text-sm text-[#465A72]">{{ application.submittedAt }}</dd>
                            </div>
                            <div>
                                <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Email terdaftar</dt>
                                <dd class="m-0 text-sm text-[#465A72]">{{ application.email }}</dd>
                            </div>
                            <div>
                                <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Status</dt>
                                <dd class="m-0"><span class="inline-flex border border-[#B7791F]/35 bg-[#FCF7EC] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-[#8A5A12]">Menunggu</span></dd>
                            </div>
                        </dl>

                        <div class="mt-4">
                            <h2 class="m-0 text-sm font-bold text-[#102B55]">Langkah berikutnya</h2>
                            <ol class="mb-0 mt-2 grid list-none gap-2 p-0">
                                <li class="flex gap-2.5 text-xs leading-5 text-[#465A72]">
                                    <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#0759A5]" aria-hidden="true"></span>
                                    Simpan nomor pendaftaran Anda untuk keperluan komunikasi.
                                </li>
                                <li class="flex gap-2.5 text-xs leading-5 text-[#465A72]">
                                    <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#0759A5]" aria-hidden="true"></span>
                                    Anda cukup menunggu keputusan dari TVRI Kalimantan Barat. Informasi selanjutnya akan disampaikan melalui email atau WhatsApp, jadi mohon periksa email Anda secara berkala.
                                </li>
                                <li class="flex gap-2.5 text-xs leading-5 text-[#465A72]">
                                    <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#0759A5]" aria-hidden="true"></span>
                                    Pengajuan ini belum merupakan penerimaan resmi sampai ada persetujuan tertulis.
                                </li>
                            </ol>
                        </div>

                        <div v-if="application.trackingUrl" class="mt-4 border border-[#D5E3F1] bg-[#F4F8FD] px-4 py-3">
                            <p class="m-0 text-[11px] font-semibold uppercase tracking-widest text-[#0759A5]">Tautan pelacakan pribadi</p>
                            <p class="m-0 mt-1 break-all text-xs leading-5 text-[#465A72]">{{ application.trackingUrl }}</p>
                            <p class="m-0 mt-1 text-[11px] text-[#718096]">Simpan tautan ini. Tautan juga dikirim ke email Anda.</p>
                        </div>

                        <div class="mt-5 flex flex-wrap gap-2 border-t border-[#DCE3EC] pt-4">
                            <a v-if="application.trackingUrl" :href="application.trackingUrl" class="inline-flex min-h-11 items-center gap-2 bg-[#0759A5] px-4 text-sm font-semibold text-white hover:bg-[#102B55]">
                                Lacak status pengajuan
                            </a>
                            <Link href="/magang" class="inline-flex min-h-11 items-center gap-2 border border-[#CBD7E4] px-4 text-sm font-semibold text-[#0759A5] hover:bg-[#F4F8FD]">
                                Kembali ke portal magang
                            </Link>
                            <Link href="/" class="inline-flex min-h-11 items-center gap-2 border border-[#CBD7E4] px-4 text-sm font-semibold text-[#0759A5] hover:bg-[#F4F8FD]">
                                Situs utama
                            </Link>
                        </div>
                    </div>
                </div>

                <p class="m-0 mt-4 text-center text-[11px] text-[#718096]">
                    © {{ new Date().getFullYear() }} TVRI Kalimantan Barat · Pendaftaran magang daring
                </p>
            </div>
        </main>
    </div>
</template>
