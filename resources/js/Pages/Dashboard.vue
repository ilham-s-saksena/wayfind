<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import AdminIcon from '@/Components/Admin/AdminIcon.vue';
import StatCard from '@/Components/Admin/StatCard.vue';
import { adminLabels } from '@/data/admin';

defineProps({
    summary: { type: Object, required: true },
    internship: { type: Object, required: true },
});

const quickActions = [
    { label: 'Kelola Peta', description: 'Perbarui gedung, lantai, dan destinasi.', href: '/admin/buildings', icon: 'map' },
    { label: 'Halaman Utama', description: 'Kelola berita, program, jadwal, dan galeri.', href: '/admin/landing', icon: 'dashboard' },
    { label: 'Manajemen Magang', description: 'Tinjau pengajuan dan kelola divisi.', href: '/admin/internship', icon: 'briefcase' },
    { label: 'Portal Magang', description: 'Periksa tampilan portal publik.', href: '/magang', icon: 'external' },
];

const today = new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });

const statusTone = (status) => ({
    available: 'border-[#16834A]/35 bg-[#F1F8F4] text-[#116A3D]',
    limited: 'border-[#B7791F]/35 bg-[#FCF7EC] text-[#8A5A12]',
    full: 'border-[#C43D3D]/35 bg-[#FCF3F3] text-[#A02E2E]',
    closed: 'border-[#DCE3EC] bg-[#EEF2F6] text-[#53647A]',
}[status] ?? 'border-[#DCE3EC] bg-[#EEF2F6] text-[#53647A]');
</script>

<template>
    <Head title="Dashboard Admin" />

    <AuthenticatedLayout>
        <div class="mx-auto max-w-[1328px] px-4 py-6 sm:px-6 lg:py-8">
            <div class="space-y-6">
                <section aria-labelledby="welcome-title" class="flex flex-col justify-between gap-4 border border-[#DCE3EC] bg-white px-5 py-5 md:flex-row md:items-center">
                    <div class="min-w-0">
                        <p class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.16em] text-[#0759A5]">Ringkasan redaksi</p>
                        <h2 id="welcome-title" class="m-0 text-xl font-bold tracking-tight text-[#102B55] md:text-2xl">Selamat datang di panel admin</h2>
                        <p class="mb-0 mt-1.5 max-w-[560px] text-sm leading-relaxed text-[#53647A]">
                            Kelola konten, jadwal siaran, dan program magang TVRI Kalimantan Barat dari satu tempat.
                        </p>
                    </div>
                    <div class="flex shrink-0 flex-col items-start gap-1 border-l-2 border-[#0759A5] pl-4 md:items-end md:border-l-0 md:border-r-2 md:pr-4 md:pl-0">
                        <span class="text-[10px] font-semibold uppercase tracking-widest text-[#718096]">Data per</span>
                        <span class="text-sm font-semibold text-[#102B55]">{{ today }}</span>
                    </div>
                </section>

                <section aria-labelledby="stats-title">
                    <h2 id="stats-title" class="m-0 mb-3 flex items-center gap-2.5 text-base font-bold text-[#102B55]">
                        <span class="h-4 w-1 rounded-sm bg-[#0759A5]" aria-hidden="true"></span>
                        Ringkasan
                    </h2>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
                        <StatCard v-for="stat in summary.stats" :key="stat.id" :stat="stat" />
                    </div>
                    <p class="m-0 mt-2 text-[11px] text-[#718096]">Angka dihitung langsung dari data situs dan program magang.</p>
                </section>

                <div class="grid gap-6 xl:grid-cols-[1.35fr_1fr]">
                    <div class="space-y-6">
                        <section aria-labelledby="activity-title" class="border border-[#DCE3EC] bg-white">
                            <div class="flex items-center justify-between gap-3 border-b border-[#DCE3EC] px-5 py-3.5">
                                <h2 id="activity-title" class="m-0 text-base font-bold text-[#102B55]">Aktivitas Konten</h2>
                                <span class="text-[10px] font-semibold uppercase tracking-wide text-[#718096]">Data langsung</span>
                            </div>
                            <ol class="m-0 list-none divide-y divide-[#EDF1F5] p-0">
                                <li v-for="item in summary.activity" :key="item.id" class="flex gap-3 px-5 py-3.5">
                                    <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full border-2 border-[#0759A5]" aria-hidden="true"></span>
                                    <div class="min-w-0 flex-1">
                                        <p class="m-0 text-sm font-semibold text-[#14243B]">{{ item.title }}</p>
                                        <p class="m-0 mt-0.5 text-xs leading-5 text-[#53647A]">{{ item.detail }} · {{ item.actor }}</p>
                                    </div>
                                    <time v-if="item.time" class="shrink-0 whitespace-nowrap text-[11px] text-[#718096]">{{ item.time }}</time>
                                </li>
                            </ol>
                            <p class="m-0 border-t border-[#EDF1F5] px-5 py-2.5 text-[11px] text-[#718096]">
                                Waktu menunjukkan pembaruan data terakhir pada masing-masing modul.
                            </p>
                        </section>

                        <section aria-labelledby="dash-news-title" class="border border-[#DCE3EC] bg-white">
                            <div class="flex items-center justify-between gap-3 border-b border-[#DCE3EC] px-5 py-3.5">
                                <h2 id="dash-news-title" class="m-0 text-base font-bold text-[#102B55]">Berita Terbaru</h2>
                                <Link href="/admin/landing/news" class="text-xs font-semibold text-[#0759A5] hover:underline">Kelola <span aria-hidden="true">→</span></Link>
                            </div>
                            <div v-if="summary.latestNews.length" class="overflow-x-auto">
                                <table class="w-full border-collapse text-left text-sm">
                                    <thead>
                                        <tr class="border-b border-[#DCE3EC] text-[10px] uppercase tracking-widest text-[#718096]">
                                            <th scope="col" class="px-5 py-2 font-semibold">Judul</th>
                                            <th scope="col" class="whitespace-nowrap px-3 py-2 font-semibold">Kategori</th>
                                            <th scope="col" class="whitespace-nowrap px-3 py-2 font-semibold">Tanggal</th>
                                            <th scope="col" class="whitespace-nowrap px-5 py-2 text-right font-semibold">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#EDF1F5]">
                                        <tr v-for="item in summary.latestNews" :key="item.id">
                                            <td class="max-w-[320px] px-5 py-3 font-medium text-[#14243B]">{{ item.title }}</td>
                                            <td class="whitespace-nowrap px-3 py-3 text-xs text-[#53647A]">{{ item.category }}</td>
                                            <td class="whitespace-nowrap px-3 py-3 text-xs text-[#53647A]">{{ item.publishedAt ?? '—' }}</td>
                                            <td class="whitespace-nowrap px-5 py-3 text-right">
                                                <span class="inline-flex border border-[#16834A]/35 bg-[#F1F8F4] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-[#116A3D]">{{ item.status }}</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <p v-else class="m-0 px-5 py-8 text-center text-xs text-[#718096]">Belum ada berita yang dipublikasikan.</p>
                        </section>
                    </div>

                    <div class="space-y-6">
                        <section aria-labelledby="dash-schedule-title" class="border border-[#DCE3EC] bg-white">
                            <div class="flex items-center justify-between gap-3 border-b border-[#DCE3EC] px-5 py-3.5">
                                <h2 id="dash-schedule-title" class="m-0 text-base font-bold text-[#102B55]">Jadwal Siaran</h2>
                                <span class="flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-wide text-[#0759A5]">
                                    <AdminIcon name="clock" size="h-3.5 w-3.5" />
                                    {{ summary.schedule.day ?? 'WIB' }}
                                </span>
                            </div>
                            <dl v-if="summary.schedule.items.length" class="m-0 divide-y divide-[#EDF1F5]">
                                <div v-for="item in summary.schedule.items" :key="item.id" class="flex items-center gap-3 px-5 py-3">
                                    <dt class="w-12 shrink-0 text-sm font-semibold tabular-nums text-[#0759A5]">{{ item.time }}</dt>
                                    <dd class="m-0 min-w-0 flex-1 text-sm text-[#14243B]">{{ item.title }}</dd>
                                </div>
                            </dl>
                            <p v-else class="m-0 px-5 py-8 text-center text-xs text-[#718096]">Jadwal siaran belum tersedia.</p>
                            <div class="border-t border-[#EDF1F5] px-5 py-2.5">
                                <Link href="/admin/landing/schedule" class="text-[11px] font-semibold text-[#0759A5] hover:underline">Kelola jadwal →</Link>
                            </div>
                        </section>

                        <section aria-labelledby="dash-internship-title" class="border border-[#DCE3EC] bg-white">
                            <div class="flex items-center justify-between gap-3 border-b border-[#DCE3EC] px-5 py-3.5">
                                <h2 id="dash-internship-title" class="m-0 text-base font-bold text-[#102B55]">Ketersediaan Magang</h2>
                                <Link href="/admin/internship" class="text-xs font-semibold text-[#0759A5] hover:underline">Kelola <span aria-hidden="true">→</span></Link>
                            </div>

                            <dl class="m-0 grid grid-cols-3 divide-x divide-[#EDF1F5] border-b border-[#EDF1F5]">
                                <div class="px-4 py-3">
                                    <dt class="text-[10px] font-semibold uppercase tracking-widest text-[#718096]">Kapasitas</dt>
                                    <dd class="m-0 mt-0.5 text-xl font-bold tabular-nums text-[#102B55]">{{ internship.totals.capacity }}</dd>
                                </div>
                                <div class="px-4 py-3">
                                    <dt class="text-[10px] font-semibold uppercase tracking-widest text-[#718096]">Tersedia</dt>
                                    <dd class="m-0 mt-0.5 text-xl font-bold tabular-nums text-[#102B55]">{{ internship.totals.available }}</dd>
                                </div>
                                <div class="px-4 py-3">
                                    <dt class="text-[10px] font-semibold uppercase tracking-widest text-[#718096]">Pengajuan</dt>
                                    <dd class="m-0 mt-0.5 text-xl font-bold tabular-nums text-[#102B55]">{{ internship.totals.pendingApplications }}</dd>
                                </div>
                            </dl>

                            <ul v-if="internship.items.length" class="m-0 list-none divide-y divide-[#EDF1F5] p-0">
                                <li v-for="division in internship.items" :key="division.id" class="flex items-center justify-between gap-3 px-5 py-2.5">
                                    <div class="min-w-0">
                                        <p class="m-0 truncate text-sm font-medium text-[#14243B]">{{ division.name }}</p>
                                        <p class="m-0 text-[11px] text-[#718096]">{{ division.occupied }} / {{ division.capacity }} slot terisi</p>
                                    </div>
                                    <span class="shrink-0 border px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide" :class="statusTone(division.status)">
                                        {{ division.statusLabel }}
                                    </span>
                                </li>
                            </ul>
                            <p v-else class="m-0 px-5 py-8 text-center text-xs text-[#718096]">Belum ada divisi magang.</p>
                        </section>

                        <section aria-labelledby="quick-actions-title" class="border border-[#DCE3EC] bg-white">
                            <h2 id="quick-actions-title" class="m-0 border-b border-[#DCE3EC] px-5 py-3.5 text-base font-bold text-[#102B55]">Aksi Cepat</h2>
                            <div class="divide-y divide-[#EDF1F5]">
                                <Link
                                    v-for="action in quickActions"
                                    :key="action.label"
                                    :href="action.href"
                                    class="group flex items-center gap-3 px-5 py-3 transition-colors hover:bg-[#F7F9FC] focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-[#1473C9]"
                                >
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center bg-[#F4F8FD] text-[#0759A5]">
                                        <AdminIcon :name="action.icon" size="h-4 w-4" />
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block text-sm font-semibold text-[#14243B]">{{ action.label }}</span>
                                        <span class="block text-[11px] text-[#718096]">{{ action.description }}</span>
                                    </span>
                                    <AdminIcon name="chevronRight" size="h-4 w-4 shrink-0 text-[#B9C7D8]" />
                                </Link>
                            </div>
                        </section>
                    </div>
                </div>

                <p class="m-0 border border-dashed border-[#CBD7E4] bg-[#FAFBFD] px-4 py-3 text-xs leading-5 text-[#53647A]">{{ adminLabels.prototypeNote }}</p>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
