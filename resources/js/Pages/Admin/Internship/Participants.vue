<script setup>
import { computed, reactive, ref, watch } from 'vue';
import { Link, router, useForm } from '@inertiajs/vue3';
import InternshipShell from '@/Components/Admin/Internship/InternshipShell.vue';
import ImageField from '@/Components/Admin/Landing/ImageField.vue';
import AdminIcon from '@/Components/Admin/AdminIcon.vue';

const props = defineProps({
    participants: { type: Object, required: true },
    filters: { type: Object, required: true },
    divisions: { type: Array, default: () => [] },
    statuses: { type: Array, default: () => [] },
    criteria: { type: Array, default: () => [] },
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

/* ---------- Certificate issuing ---------- */

const certificateTarget = ref(null);
const certificateAction = ref(null);
const certificateForm = useForm({
    issued_date: new Date().toISOString().slice(0, 10),
    evaluator_name: '',
    achievements: '',
    remarks: '',
    scores: [],
});

const openCertificate = (participant) => {
    certificateTarget.value = participant;
    certificateForm.clearErrors();
    certificateForm.issued_date = new Date().toISOString().slice(0, 10);
    certificateForm.evaluator_name = participant.certificate?.evaluatorName ?? '';
    certificateForm.achievements = '';
    certificateForm.remarks = '';

    const existing = participant.certificate?.scores ?? [];
    certificateForm.scores = existing.length
        ? existing.map((row) => ({ criteria: row.criteria, score: row.score }))
        : props.criteria.map((criteria) => ({ criteria, score: 85 }));
};

const addCriterion = () => certificateForm.scores.push({ criteria: '', score: 80 });
const removeCriterion = (index) => certificateForm.scores.splice(index, 1);

const averageScore = computed(() => {
    const valid = certificateForm.scores.filter((row) => Number(row.score) > 0);

    if (! valid.length) return '0,00';

    const average = valid.reduce((total, row) => total + Number(row.score), 0) / valid.length;

    return average.toFixed(2).replace('.', ',');
});

const predicateFor = (value) => {
    const score = Number(String(value).replace(',', '.'));

    if (score >= 90) return 'Sangat Baik';
    if (score >= 80) return 'Baik';
    if (score >= 70) return 'Cukup';

    return 'Kurang';
};

const submitCertificate = () => {
    certificateForm.post(`/admin/internship/participants/${certificateTarget.value.id}/certificate`, {
        preserveScroll: true,
        onSuccess: () => { certificateTarget.value = null; },
    });
};

const sendCertificate = (participant) => {
    certificateAction.value = participant.id;

    router.post(`/admin/internship/participants/${participant.id}/certificate/send`, {}, {
        preserveScroll: true,
        onFinish: () => { certificateAction.value = null; },
    });
};

const revokeCertificate = (participant) => {
    if (! confirm(`Hapus sertifikat ${participant.certificate?.number}? Sertifikat dapat diterbitkan kembali nanti.`)) return;

    router.delete(`/admin/internship/participants/${participant.id}/certificate`, { preserveScroll: true });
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
                                    <th scope="col" class="px-3 py-2.5 font-semibold">Sertifikat</th>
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
                                    <td class="px-3 py-3 align-top">
                                        <template v-if="item.certificate">
                                            <p class="m-0 font-mono text-[11px] font-semibold text-[#102B55]">{{ item.certificate.number }}</p>
                                            <p class="m-0 text-[11px] text-[#53647A]">{{ item.certificate.finalScore.toFixed(2).replace('.', ',') }} · {{ item.certificate.predicate }}</p>
                                            <p class="m-0 text-[10px] text-[#718096]">
                                                {{ item.certificate.sendCount > 0 ? `Terkirim ${item.certificate.sendCount}×` : 'Belum dikirim' }}
                                            </p>
                                        </template>
                                        <span v-else class="text-[11px] text-[#A0AEC0]">Belum diterbitkan</span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 text-right align-top">
                                        <div class="flex flex-col items-end gap-1">
                                            <div class="flex items-center gap-2">
                                                <button type="button" class="text-[11px] font-semibold text-[#0759A5] hover:underline" @click="startEdit(item)">Ubah</button>
                                                <button type="button" class="text-[11px] font-semibold text-[#A02E2E] hover:underline" @click="confirmDelete = item">Hapus</button>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <button
                                                    type="button"
                                                    class="text-[11px] font-semibold text-[#0759A5] hover:underline disabled:cursor-not-allowed disabled:text-[#A0AEC0] disabled:no-underline"
                                                    :disabled="item.status !== 'completed'"
                                                    :title="item.status !== 'completed' ? 'Sertifikat hanya dapat diterbitkan setelah status peserta Selesai.' : ''"
                                                    @click="openCertificate(item)"
                                                >
                                                    {{ item.certificate ? 'Ubah sertifikat' : 'Terbitkan sertifikat' }}
                                                </button>
                                                <button
                                                    v-if="item.certificate"
                                                    type="button"
                                                    class="text-[11px] font-semibold text-[#16834A] hover:underline disabled:opacity-50"
                                                    :disabled="certificateAction === item.id"
                                                    @click="sendCertificate(item)"
                                                >
                                                    {{ certificateAction === item.id ? 'Mengirim…' : 'Kirim sertifikat' }}
                                                </button>
                                                <a v-if="item.certificate" :href="item.certificate.previewUrl" target="_blank" rel="noopener" class="text-[11px] font-semibold text-[#0759A5] hover:underline">Pratinjau</a>
                                                <a v-if="item.certificate" :href="item.certificate.downloadUrl" class="text-[11px] font-semibold text-[#0759A5] hover:underline">Unduh PDF</a>
                                                <button v-if="item.certificate" type="button" class="text-[11px] text-[#718096] hover:underline" @click="revokeCertificate(item)">Hapus sertifikat</button>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="! participants.data.length">
                                    <td colspan="6" class="px-4 py-10 text-center text-sm text-[#718096]">Tidak ada peserta yang cocok.</td>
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
                <p class="m-0 mt-2 text-xs leading-5 text-[#718096]">Pilih "Ubah" untuk menyunting periode atau foto, dan "Terbitkan sertifikat" untuk mengisi evaluasi akhir magang.</p>
            </div>
        </div>

        <!-- Certificate evaluation form -->
        <div v-if="certificateTarget" class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-[#0C254B]/60 p-4 py-8">
            <form class="w-full max-w-2xl border border-[#DCE3EC] bg-white" @submit.prevent="submitCertificate">
                <div class="flex items-start justify-between gap-3 border-b border-[#DCE3EC] bg-[#F7F9FC] px-5 py-3.5">
                    <div>
                        <p class="m-0 text-[10px] font-semibold uppercase tracking-widest text-[#0759A5]">Sertifikat magang</p>
                        <h3 class="m-0 mt-0.5 text-base font-bold text-[#102B55]">
                            {{ certificateTarget.certificate ? 'Ubah sertifikat' : 'Terbitkan sertifikat' }}
                        </h3>
                        <p class="m-0 text-[11px] text-[#718096]">{{ certificateTarget.fullName || certificateTarget.displayName }} · {{ certificateTarget.division }}</p>
                    </div>
                    <button type="button" class="text-[11px] font-semibold text-[#0759A5] hover:underline" @click="certificateTarget = null">Tutup</button>
                </div>

                <div class="space-y-4 px-5 py-4">
                    <div v-if="certificateForm.errors.certificate" class="border-l-2 border-[#C43D3D] bg-[#FCF3F3] px-3 py-2 text-xs text-[#A02E2E]">
                        {{ certificateForm.errors.certificate }}
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="block">
                            <span class="mb-1 block text-xs font-semibold text-[#102B55]">Tanggal terbit *</span>
                            <input v-model="certificateForm.issued_date" type="date" required class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none">
                            <span v-if="certificateForm.errors.issued_date" class="mt-1 block text-xs text-[#C43D3D]">{{ certificateForm.errors.issued_date }}</span>
                        </label>
                        <label class="block">
                            <span class="mb-1 block text-xs font-semibold text-[#102B55]">Nama penilai *</span>
                            <input v-model="certificateForm.evaluator_name" type="text" required placeholder="Nama pembimbing divisi" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none">
                            <span v-if="certificateForm.errors.evaluator_name" class="mt-1 block text-xs text-[#C43D3D]">{{ certificateForm.errors.evaluator_name }}</span>
                        </label>
                    </div>

                    <div class="border border-[#DCE3EC]">
                        <div class="flex items-center justify-between gap-2 border-b border-[#DCE3EC] bg-[#F7F9FC] px-3 py-2">
                            <p class="m-0 text-xs font-bold text-[#102B55]">Kriteria penilaian</p>
                            <button type="button" class="text-[11px] font-semibold text-[#0759A5] hover:underline" @click="addCriterion">+ Tambah kriteria</button>
                        </div>
                        <ul class="m-0 list-none divide-y divide-[#EDF1F5] p-0">
                            <li v-for="(row, index) in certificateForm.scores" :key="index" class="flex items-center gap-2 px-3 py-2">
                                <input v-model="row.criteria" type="text" placeholder="Nama kriteria" class="min-h-9 min-w-0 flex-1 border border-[#DCE3EC] px-2 text-xs focus:border-[#0759A5] focus:outline-none">
                                <input v-model.number="row.score" type="number" min="1" max="100" class="min-h-9 w-20 border border-[#DCE3EC] px-2 text-xs text-right tabular-nums focus:border-[#0759A5] focus:outline-none">
                                <button type="button" class="shrink-0 px-1 text-[11px] font-semibold text-[#A02E2E] hover:underline" @click="removeCriterion(index)">Hapus</button>
                            </li>
                            <li v-if="!certificateForm.scores.length" class="px-3 py-4 text-center text-xs text-[#718096]">Belum ada kriteria.</li>
                        </ul>
                        <div class="flex items-center justify-between gap-2 border-t border-[#DCE3EC] px-3 py-2">
                            <span class="text-[11px] text-[#718096]">Nilai akhir (rata-rata)</span>
                            <span class="text-sm font-bold tabular-nums text-[#102B55]">{{ averageScore }} · {{ predicateFor(averageScore) }}</span>
                        </div>
                        <span v-if="certificateForm.errors.scores" class="block border-t border-[#EBC4C4] bg-[#FCF3F3] px-3 py-2 text-xs text-[#A02E2E]">{{ certificateForm.errors.scores }}</span>
                    </div>

                    <label class="block">
                        <span class="mb-1 block text-xs font-semibold text-[#102B55]">Capaian, proyek, atau hasil magang</span>
                        <textarea v-model="certificateForm.achievements" rows="3" placeholder="Contoh: Membantu produksi 12 program berita daerah dan mengelola arsip digital divisi." class="w-full border border-[#DCE3EC] px-3 py-2 text-sm focus:border-[#0759A5] focus:outline-none" />
                    </label>

                    <label class="block">
                        <span class="mb-1 block text-xs font-semibold text-[#102B55]">Catatan pembimbing</span>
                        <textarea v-model="certificateForm.remarks" rows="3" placeholder="Umpan balik, saran pengembangan, atau penghargaan khusus." class="w-full border border-[#DCE3EC] px-3 py-2 text-sm focus:border-[#0759A5] focus:outline-none" />
                    </label>

                    <p class="m-0 border-l-2 border-[#1769AA] bg-[#EEF5FB] px-3 py-2 text-[11px] leading-5 text-[#1769AA]">
                        Data penempatan dikunci pada saat penerbitan sehingga perubahan berikutnya tidak mengubah sertifikat. Sertifikat dapat diunduh sebagai PDF dan dikirim ulang ke email peserta kapan saja.
                    </p>
                </div>

                <div class="flex flex-wrap justify-end gap-2 border-t border-[#DCE3EC] px-5 py-3">
                    <button type="button" class="min-h-10 border border-[#CBD7E4] px-4 text-xs font-semibold text-[#53647A] hover:bg-[#F4F8FD]" @click="certificateTarget = null">Batal</button>
                    <button type="submit" class="min-h-10 bg-[#0759A5] px-4 text-xs font-semibold text-white hover:bg-[#102B55] disabled:opacity-60" :disabled="certificateForm.processing">
                        {{ certificateForm.processing ? 'Menyimpan…' : certificateTarget.certificate ? 'Simpan perubahan' : 'Terbitkan sertifikat' }}
                    </button>
                </div>
            </form>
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
