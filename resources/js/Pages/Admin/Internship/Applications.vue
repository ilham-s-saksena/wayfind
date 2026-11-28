<script setup>
import { ref, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import InternshipShell from '@/Components/Admin/Internship/InternshipShell.vue';

const props = defineProps({
    applications: { type: Object, required: true },
    filters: { type: Object, required: true },
    statuses: { type: Array, default: () => [] },
    divisions: { type: Array, default: () => [] },
});

const search = ref(props.filters.search ?? '');
const status = ref(props.filters.status ?? '');
const division = ref(props.filters.division ?? '');
const from = ref(props.filters.from ?? '');
const to = ref(props.filters.to ?? '');

let timer = null;

const applyFilters = () => {
    router.get('/admin/internship/applications', {
        search: search.value || undefined,
        status: status.value || undefined,
        division: division.value || undefined,
        from: from.value || undefined,
        to: to.value || undefined,
    }, { preserveState: true, preserveScroll: true, replace: true });
};

watch(search, () => {
    clearTimeout(timer);
    timer = setTimeout(applyFilters, 350);
});

watch([status, division, from, to], applyFilters);

const reset = () => {
    search.value = '';
    status.value = '';
    division.value = '';
    from.value = '';
    to.value = '';
};

const statusTone = (value) => ({
    pending: 'border-[#B7791F]/35 bg-[#FCF7EC] text-[#8A5A12]',
    under_review: 'border-[#1769AA]/35 bg-[#EEF5FB] text-[#1769AA]',
    approved: 'border-[#16834A]/35 bg-[#F1F8F4] text-[#116A3D]',
    rejected: 'border-[#C43D3D]/35 bg-[#FCF3F3] text-[#A02E2E]',
}[value] ?? 'border-[#DCE3EC] bg-[#EEF2F6] text-[#53647A]');
</script>

<template>
    <InternshipShell title="Pengajuan Magang" description="Tinjau pengajuan yang masuk. Persetujuan otomatis membuat data peserta sesuai kuota divisi.">
        <div class="mb-4 grid gap-3 border border-[#DCE3EC] bg-white p-4 md:grid-cols-2 xl:grid-cols-[1.4fr_1fr_1fr_1fr_1fr_auto]">
            <label class="block">
                <span class="mb-1 block text-[10px] font-semibold uppercase tracking-widest text-[#718096]">Cari</span>
                <input v-model="search" type="search" placeholder="Nama, nomor, institusi, email" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
            </label>
            <label class="block">
                <span class="mb-1 block text-[10px] font-semibold uppercase tracking-widest text-[#718096]">Status</span>
                <select v-model="status" class="min-h-10 w-full border border-[#DCE3EC] px-2 text-sm focus:border-[#0759A5] focus:outline-none">
                    <option value="">Semua</option>
                    <option v-for="item in statuses" :key="item.value" :value="item.value">{{ item.label }}</option>
                </select>
            </label>
            <label class="block">
                <span class="mb-1 block text-[10px] font-semibold uppercase tracking-widest text-[#718096]">Divisi</span>
                <select v-model="division" class="min-h-10 w-full border border-[#DCE3EC] px-2 text-sm focus:border-[#0759A5] focus:outline-none">
                    <option value="">Semua</option>
                    <option v-for="item in divisions" :key="item.id" :value="String(item.id)">{{ item.name }}</option>
                </select>
            </label>
            <label class="block">
                <span class="mb-1 block text-[10px] font-semibold uppercase tracking-widest text-[#718096]">Dari</span>
                <input v-model="from" type="date" class="min-h-10 w-full border border-[#DCE3EC] px-2 text-sm focus:border-[#0759A5] focus:outline-none">
            </label>
            <label class="block">
                <span class="mb-1 block text-[10px] font-semibold uppercase tracking-widest text-[#718096]">Sampai</span>
                <input v-model="to" type="date" class="min-h-10 w-full border border-[#DCE3EC] px-2 text-sm focus:border-[#0759A5] focus:outline-none">
            </label>
            <button type="button" class="self-end min-h-10 border border-[#CBD7E4] px-3 text-xs font-semibold text-[#53647A] hover:bg-[#F4F8FD]" @click="reset">Reset</button>
        </div>

        <div class="overflow-hidden border border-[#DCE3EC] bg-white">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[860px] border-collapse text-left text-sm">
                    <thead>
                        <tr class="border-b border-[#DCE3EC] text-[10px] uppercase tracking-widest text-[#718096]">
                            <th scope="col" class="px-4 py-2.5 font-semibold">Nomor</th>
                            <th scope="col" class="px-3 py-2.5 font-semibold">Pelamar</th>
                            <th scope="col" class="px-3 py-2.5 font-semibold">Institusi</th>
                            <th scope="col" class="px-3 py-2.5 font-semibold">Divisi</th>
                            <th scope="col" class="px-3 py-2.5 font-semibold">Diajukan</th>
                            <th scope="col" class="px-3 py-2.5 font-semibold">Status</th>
                            <th scope="col" class="px-4 py-2.5 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EDF1F5]">
                        <tr v-for="item in applications.data" :key="item.id" class="hover:bg-[#FBFDFF]">
                            <td class="whitespace-nowrap px-4 py-3 font-mono text-xs font-semibold text-[#0759A5]">{{ item.number }}</td>
                            <td class="px-3 py-3">
                                <p class="m-0 font-semibold text-[#14243B]">{{ item.name }}</p>
                                <p class="m-0 text-[11px] text-[#718096]">{{ item.email }}</p>
                            </td>
                            <td class="px-3 py-3">
                                <p class="m-0 text-[#465A72]">{{ item.institution }}</p>
                                <p class="m-0 text-[11px] text-[#718096]">{{ item.major }}</p>
                            </td>
                            <td class="px-3 py-3 text-[#465A72]">{{ item.division }}</td>
                            <td class="whitespace-nowrap px-3 py-3 text-xs text-[#53647A]">{{ item.createdAt }}</td>
                            <td class="whitespace-nowrap px-3 py-3">
                                <span class="inline-flex border px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide" :class="statusTone(item.status)">{{ item.statusLabel }}</span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-right">
                                <Link :href="`/admin/internship/applications/${item.id}`" class="text-xs font-semibold text-[#0759A5] hover:underline">Detail</Link>
                            </td>
                        </tr>
                        <tr v-if="! applications.data.length">
                            <td colspan="7" class="px-4 py-10 text-center text-sm text-[#718096]">Tidak ada pengajuan yang cocok dengan filter.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="applications.links?.length > 3" class="flex flex-wrap items-center justify-between gap-2 border-t border-[#DCE3EC] px-4 py-2.5">
                <p class="m-0 text-[11px] text-[#718096]">Menampilkan {{ applications.from }}–{{ applications.to }} dari {{ applications.total }} pengajuan</p>
                <div class="flex flex-wrap gap-1">
                    <template v-for="link in applications.links" :key="link.label">
                        <Link
                            v-if="link.url"
                            :href="link.url"
                            preserve-scroll
                            class="inline-flex min-h-8 min-w-8 items-center justify-center border px-2 text-[11px] font-semibold"
                            :class="link.active ? 'border-[#0759A5] bg-[#0759A5] text-white' : 'border-[#DCE3EC] text-[#53647A] hover:bg-[#F4F8FD]'"
                            v-html="link.label"
                        />
                        <span v-else class="inline-flex min-h-8 min-w-8 items-center justify-center border border-[#EDF1F5] px-2 text-[11px] text-[#B9C7D8]" v-html="link.label" />
                    </template>
                </div>
            </div>
        </div>
    </InternshipShell>
</template>
