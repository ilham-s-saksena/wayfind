<script setup>
import { computed, ref, watch } from 'vue';
import { Link, router, useForm } from '@inertiajs/vue3';
import InternshipShell from '@/Components/Admin/Internship/InternshipShell.vue';
import ImageField from '@/Components/Admin/Landing/ImageField.vue';
import AdminIcon from '@/Components/Admin/AdminIcon.vue';

const props = defineProps({
    participants: { type: Object, required: true },
    filters: { type: Object, required: true },
    divisions: { type: Array, default: () => [] },
    statuses: { type: Array, default: () => [] },
});

const search = ref(props.filters.search ?? '');
const division = ref(props.filters.division ?? '');
const status = ref(props.filters.status ?? '');
const editing = ref(null);
const confirmDelete = ref(null);

let timer = null;

const applyFilters = () => {
    router.get('/admin/internship/participants', {
        search: search.value || undefined,
        division: division.value || undefined,
        status: status.value || undefined,
    }, { preserveState: true, preserveScroll: true, replace: true });
};

watch(search, () => {
    clearTimeout(timer);
    timer = setTimeout(applyFilters, 350);
});

watch([division, status], applyFilters);

const form = useForm({
    display_name: '',
    full_name: '',
    institution: '',
    major: '',
    start_date: '',
    end_date: '',
    status: 'active',
    photo: null,
    remove_photo: false,
});

const isEditing = computed(() => Boolean(editing.value));

const startEdit = (participant) => {
    editing.value = participant;
    form.clearErrors();
    form.display_name = participant.displayName;
    form.full_name = participant.fullName ?? '';
    form.institution = participant.institution;
    form.major = participant.major ?? '';
    form.start_date = participant.startDateRaw ?? '';
    form.end_date = participant.endDateRaw ?? '';
    form.status = participant.status;
    form.photo = null;
    form.remove_photo = false;
};

const submit = () => {
    form.put(`/admin/internship/participants/${editing.value.id}`, {
        preserveScroll: true,
        forceFormData: true,
        onSuccess: () => { editing.value = null; form.reset(); },
    });
};

const destroy = () => {
    if (! confirmDelete.value) return;

    router.delete(`/admin/internship/participants/${confirmDelete.value.id}`, {
        preserveScroll: true,
        onFinish: () => { confirmDelete.value = null; },
    });
};

const statusTone = (value) => ({
    active: 'border-[#16834A]/35 bg-[#F1F8F4] text-[#116A3D]',
    completed: 'border-[#DCE3EC] bg-[#EEF2F6] text-[#53647A]',
    withdrawn: 'border-[#C43D3D]/35 bg-[#FCF3F3] text-[#A02E2E]',
}[value] ?? 'border-[#DCE3EC] bg-[#EEF2F6] text-[#53647A]');
</script>

<template>
    <InternshipShell title="Peserta Magang" description="Kelola peserta resmi, periode penempatan, dan status magang.">
        <div class="grid gap-6" :class="isEditing ? 'xl:grid-cols-[1fr_380px]' : ''">
            <div class="space-y-4">
                <div class="grid gap-3 border border-[#DCE3EC] bg-white p-4 md:grid-cols-3">
                    <label class="block">
                        <span class="mb-1 block text-[10px] font-semibold uppercase tracking-widest text-[#718096]">Cari</span>
                        <input v-model="search" type="search" placeholder="Nama atau institusi" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none">
                    </label>
                    <label class="block">
                        <span class="mb-1 block text-[10px] font-semibold uppercase tracking-widest text-[#718096]">Divisi</span>
                        <select v-model="division" class="min-h-10 w-full border border-[#DCE3EC] px-2 text-sm focus:border-[#0759A5] focus:outline-none">
                            <option value="">Semua</option>
                            <option v-for="item in divisions" :key="item.id" :value="String(item.id)">{{ item.name }}</option>
                        </select>
                    </label>
                    <label class="block">
                        <span class="mb-1 block text-[10px] font-semibold uppercase tracking-widest text-[#718096]">Status</span>
                        <select v-model="status" class="min-h-10 w-full border border-[#DCE3EC] px-2 text-sm focus:border-[#0759A5] focus:outline-none">
                            <option value="">Semua</option>
                            <option v-for="item in statuses" :key="item.value" :value="item.value">{{ item.label }}</option>
                        </select>
                    </label>
                </div>

                <div class="overflow-hidden border border-[#DCE3EC] bg-white">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[820px] border-collapse text-left text-sm">
                            <thead>
                                <tr class="border-b border-[#DCE3EC] text-[10px] uppercase tracking-widest text-[#718096]">
                                    <th scope="col" class="px-4 py-2.5 font-semibold">Peserta</th>
                                    <th scope="col" class="px-3 py-2.5 font-semibold">Divisi</th>
                                    <th scope="col" class="px-3 py-2.5 font-semibold">Periode</th>
                                    <th scope="col" class="px-3 py-2.5 font-semibold">Status</th>
                                    <th scope="col" class="px-4 py-2.5 text-right font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#EDF1F5]">
                                <tr v-for="item in participants.data" :key="item.id">
                                    <td class="px-4 py-3">
                                        <p class="m-0 font-semibold text-[#14243B]">{{ item.displayName }}</p>
                                        <p class="m-0 text-[11px] text-[#718096]">{{ item.institution }}</p>
                                    </td>
                                    <td class="px-3 py-3 text-[#465A72]">{{ item.division }}</td>
                                    <td class="whitespace-nowrap px-3 py-3 text-xs text-[#53647A]">{{ item.startDate }} → {{ item.endDate }}</td>
                                    <td class="whitespace-nowrap px-3 py-3">
                                        <span class="inline-flex border px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide" :class="statusTone(item.status)">{{ item.statusLabel }}</span>
                                        <span v-if="item.isActive" class="ml-1 text-[10px] font-semibold text-[#16834A]">• kuota terpakai</span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 text-right">
                                        <button type="button" class="text-[11px] font-semibold text-[#0759A5] hover:underline" @click="startEdit(item)">Ubah</button>
                                        <button type="button" class="ml-2 text-[11px] font-semibold text-[#A02E2E] hover:underline" @click="confirmDelete = item">Hapus</button>
                                    </td>
                                </tr>
                                <tr v-if="! participants.data.length">
                                    <td colspan="5" class="px-4 py-10 text-center text-sm text-[#718096]">Tidak ada peserta yang cocok.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div v-if="participants.links?.length > 3" class="flex flex-wrap items-center justify-between gap-2 border-t border-[#DCE3EC] px-4 py-2.5">
                        <p class="m-0 text-[11px] text-[#718096]">Menampilkan {{ participants.from }}–{{ participants.to }} dari {{ participants.total }} peserta</p>
                        <div class="flex flex-wrap gap-1">
                            <template v-for="link in participants.links" :key="link.label">
                                <Link v-if="link.url" :href="link.url" preserve-scroll class="inline-flex min-h-8 min-w-8 items-center justify-center border px-2 text-[11px] font-semibold" :class="link.active ? 'border-[#0759A5] bg-[#0759A5] text-white' : 'border-[#DCE3EC] text-[#53647A] hover:bg-[#F4F8FD]'" v-html="link.label" />
                                <span v-else class="inline-flex min-h-8 min-w-8 items-center justify-center border border-[#EDF1F5] px-2 text-[11px] text-[#B9C7D8]" v-html="link.label" />
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <form v-if="isEditing" class="space-y-3 self-start border border-[#DCE3EC] bg-white p-4" @submit.prevent="submit">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="m-0 text-sm font-bold text-[#102B55]">Ubah peserta</h3>
                    <button type="button" class="text-[11px] font-semibold text-[#0759A5] hover:underline" @click="editing = null">Tutup</button>
                </div>

                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Nama tampilan *</span>
                    <input v-model="form.display_name" type="text" required class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none">
                    <span class="mt-1 block text-[10px] text-[#718096]">Nama ini tampil di halaman publik.</span>
                    <span v-if="form.errors.display_name" class="mt-1 block text-xs text-[#C43D3D]">{{ form.errors.display_name }}</span>
                </label>

                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Nama lengkap</span>
                    <input v-model="form.full_name" type="text" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none">
                </label>

                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Institusi *</span>
                    <input v-model="form.institution" type="text" required class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none">
                </label>

                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Jurusan</span>
                    <input v-model="form.major" type="text" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none">
                </label>

                <div class="grid grid-cols-2 gap-2">
                    <label class="block">
                        <span class="mb-1 block text-xs font-semibold text-[#102B55]">Mulai *</span>
                        <input v-model="form.start_date" type="date" required class="min-h-10 w-full border border-[#DCE3EC] px-2 text-sm focus:border-[#0759A5] focus:outline-none">
                    </label>
                    <label class="block">
                        <span class="mb-1 block text-xs font-semibold text-[#102B55]">Selesai *</span>
                        <input v-model="form.end_date" type="date" required class="min-h-10 w-full border border-[#DCE3EC] px-2 text-sm focus:border-[#0759A5] focus:outline-none">
                    </label>
                </div>
                <span v-if="form.errors.end_date" class="block text-xs text-[#C43D3D]">{{ form.errors.end_date }}</span>

                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Status</span>
                    <select v-model="form.status" class="min-h-10 w-full border border-[#DCE3EC] px-2 text-sm focus:border-[#0759A5] focus:outline-none">
                        <option v-for="item in statuses" :key="item.value" :value="item.value">{{ item.label }}</option>
                    </select>
                </label>

                <ImageField v-model="form.photo" :current-path="editing.photoPath ?? ''" label="Foto peserta" hint="JPG, PNG, atau WebP. Maksimal 2 MB." aspect="aspect-square" :error="form.errors.photo" />

                <button type="submit" class="min-h-11 w-full bg-[#0759A5] px-4 text-sm font-semibold text-white hover:bg-[#102B55] disabled:opacity-60" :disabled="form.processing">
                    {{ form.processing ? 'Menyimpan…' : 'Simpan perubahan' }}
                </button>
            </form>

            <div v-else class="self-start border border-dashed border-[#CBD7E4] bg-[#FAFBFD] p-6 text-center">
                <AdminIcon name="users" size="mx-auto h-6 w-6 text-[#A0AEC0]" />
                <p class="m-0 mt-2 text-xs leading-5 text-[#718096]">Pilih "Ubah" pada peserta untuk menyunting periode, status, atau foto.</p>
            </div>
        </div>

        <div v-if="confirmDelete" class="fixed inset-0 z-50 flex items-center justify-center bg-[#0C254B]/60 p-4">
            <div class="w-full max-w-md border border-[#DCE3EC] bg-white p-5">
                <h3 class="m-0 text-base font-bold text-[#102B55]">Hapus peserta?</h3>
                <p class="mb-0 mt-2 text-sm leading-relaxed text-[#53647A]">{{ confirmDelete.displayName }} akan dihapus dan tidak lagi menempati kuota divisi.</p>
                <div class="mt-4 flex justify-end gap-2">
                    <button type="button" class="min-h-10 border border-[#CBD7E4] px-4 text-xs font-semibold text-[#53647A] hover:bg-[#F4F8FD]" @click="confirmDelete = null">Batal</button>
                    <button type="button" class="min-h-10 bg-[#C43D3D] px-4 text-xs font-semibold text-white hover:bg-[#A02E2E]" @click="destroy">Hapus</button>
                </div>
            </div>
        </div>
    </InternshipShell>
</template>
