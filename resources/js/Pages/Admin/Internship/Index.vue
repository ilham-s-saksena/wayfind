<script setup>
import { Link } from '@inertiajs/vue3';
import InternshipShell from '@/Components/Admin/Internship/InternshipShell.vue';
import AdminIcon from '@/Components/Admin/AdminIcon.vue';

defineProps({
    counts: { type: Object, required: true },
    recent: { type: Array, default: () => [] },
});

const modules = [
    { label: 'Pengajuan Magang', description: 'Tinjau, setujui, atau tolak pengajuan masuk.', href: '/admin/internship/applications', icon: 'file', countKey: 'pending', unit: 'menunggu' },
    { label: 'Data Divisi', description: 'Kelola divisi, kuota, dan persyaratan dokumen.', href: '/admin/internship/divisions', icon: 'briefcase', countKey: 'divisions', unit: 'divisi' },
    { label: 'Peserta Magang', description: 'Kelola peserta resmi dan periode penempatan.', href: '/admin/internship/participants', icon: 'users', countKey: 'participants', unit: 'peserta' },
    { label: 'Pengaturan Halaman', description: 'Atur teks bagian magang pada halaman utama.', href: '/admin/internship/settings', icon: 'settings' },
];

const statusTone = (status) => ({
    pending: 'border-[#B7791F]/35 bg-[#FCF7EC] text-[#8A5A12]',
    under_review: 'border-[#1769AA]/35 bg-[#EEF5FB] text-[#1769AA]',
    approved: 'border-[#16834A]/35 bg-[#F1F8F4] text-[#116A3D]',
    rejected: 'border-[#C43D3D]/35 bg-[#FCF3F3] text-[#A02E2E]',
}[status] ?? 'border-[#DCE3EC] bg-[#EEF2F6] text-[#53647A]');
</script>

<template>
    <InternshipShell title="Manajemen Magang" description="Kelola divisi, pengajuan, peserta, dan kapasitas program magang TVRI Kalimantan Barat." back-href="/dashboard" back-label="Dashboard">
        <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
            <div v-for="item in [
                { label: 'Divisi', value: counts.divisions },
                { label: 'Pengajuan Aktif', value: counts.pending },
                { label: 'Peserta', value: counts.participants },
                { label: 'Total Kuota', value: counts.quota },
            ]" :key="item.label" class="border border-[#DCE3EC] border-l-2 border-l-[#0759A5] bg-white px-4 py-3">
                <p class="m-0 text-[11px] font-semibold uppercase tracking-widest text-[#718096]">{{ item.label }}</p>
                <p class="m-0 mt-1 text-2xl font-bold tabular-nums text-[#102B55]">{{ item.value }}</p>
            </div>
        </div>

        <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <Link
                v-for="module in modules"
                :key="module.label"
                :href="module.href"
                class="group flex items-start gap-3 border border-[#DCE3EC] bg-white p-4 transition-colors hover:border-[#A9C8E8] hover:bg-[#FBFDFF]"
            >
                <span class="flex h-10 w-10 shrink-0 items-center justify-center bg-[#E8F1FB] text-[#0759A5]">
                    <AdminIcon :name="module.icon" size="h-5 w-5" />
                </span>
                <span class="min-w-0 flex-1">
                    <span class="text-sm font-bold text-[#102B55]">{{ module.label }}</span>
                    <span class="mt-0.5 block text-xs leading-5 text-[#53647A]">{{ module.description }}</span>
                    <span v-if="module.countKey" class="mt-1 block text-[11px] font-semibold text-[#0759A5]">{{ counts[module.countKey] }} {{ module.unit }}</span>
                </span>
                <AdminIcon name="chevronRight" size="h-4 w-4 shrink-0 text-[#B9C7D8]" />
            </Link>
        </div>

        <div class="mt-6 border border-[#DCE3EC] bg-white">
            <div class="flex items-center justify-between gap-3 border-b border-[#DCE3EC] px-4 py-3">
                <h3 class="m-0 text-sm font-bold text-[#102B55]">Pengajuan terbaru</h3>
                <Link href="/admin/internship/applications" class="text-xs font-semibold text-[#0759A5] hover:underline">Lihat semua →</Link>
            </div>
            <ul class="m-0 list-none divide-y divide-[#EDF1F5] p-0">
                <li v-for="item in recent" :key="item.id" class="flex flex-wrap items-center gap-3 px-4 py-3">
                    <div class="min-w-0 flex-1">
                        <p class="m-0 text-sm font-semibold text-[#14243B]">{{ item.name }}</p>
                        <p class="m-0 text-[11px] text-[#718096]">{{ item.number }} · {{ item.division }} · {{ item.createdAt }}</p>
                    </div>
                    <span class="shrink-0 border px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide" :class="statusTone(item.status)">{{ item.statusLabel }}</span>
                    <Link :href="`/admin/internship/applications/${item.id}`" class="shrink-0 text-[11px] font-semibold text-[#0759A5] hover:underline">Detail</Link>
                </li>
                <li v-if="! recent.length" class="px-4 py-8 text-center text-sm text-[#718096]">Belum ada pengajuan masuk.</li>
            </ul>
        </div>
    </InternshipShell>
</template>
