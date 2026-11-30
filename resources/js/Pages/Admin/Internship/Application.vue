<script setup>
import { ref } from 'vue';
import { Link, router, useForm } from '@inertiajs/vue3';
import InternshipShell from '@/Components/Admin/Internship/InternshipShell.vue';
import AdminIcon from '@/Components/Admin/AdminIcon.vue';

const props = defineProps({
    application: { type: Object, required: true },
    documents: { type: Array, default: () => [] },
    capacity: { type: Object, default: null },
});

const notesForm = useForm({ admin_notes: props.application.adminNotes ?? '' });
const confirmAction = ref(null);

const statusTone = (value) => ({
    pending: 'border-[#B7791F]/35 bg-[#FCF7EC] text-[#8A5A12]',
    under_review: 'border-[#1769AA]/35 bg-[#EEF5FB] text-[#1769AA]',
    approved: 'border-[#16834A]/35 bg-[#F1F8F4] text-[#116A3D]',
    rejected: 'border-[#C43D3D]/35 bg-[#FCF3F3] text-[#A02E2E]',
}[value] ?? 'border-[#DCE3EC] bg-[#EEF2F6] text-[#53647A]');

const changeStatus = (status) => {
    router.patch(`/admin/internship/applications/${props.application.id}/status`, {
        status,
        admin_notes: notesForm.admin_notes || null,
    }, {
        preserveScroll: true,
        onFinish: () => { confirmAction.value = null; },
    });
};

const saveNotes = () => {
    notesForm.patch(`/admin/internship/applications/${props.application.id}/notes`, { preserveScroll: true });
};

const remove = () => {
    if (! confirm('Hapus pengajuan ini beserta dokumennya?')) return;

    router.delete(`/admin/internship/applications/${props.application.id}`, {
        onSuccess: () => router.visit('/admin/internship/applications'),
    });
};

const canApprove = () => props.capacity === null || props.capacity.available > 0 || props.application.status === 'approved';
</script>

<template>
    <InternshipShell
        :title="`Pengajuan ${application.number}`"
        :description="`Diajukan ${application.submittedAt} · ${application.institution}`"
        back-href="/admin/internship/applications"
        back-label="Daftar Pengajuan"
    >
        <div class="grid gap-6 xl:grid-cols-[1fr_360px]">
            <div class="space-y-5">
                <section class="border border-[#DCE3EC] bg-white">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#DCE3EC] bg-[#F7F9FC] px-4 py-3">
                        <div class="flex items-center gap-2">
                            <h3 class="m-0 text-sm font-bold text-[#102B55]">Data pelamar</h3>
                            <span class="inline-flex border px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide" :class="statusTone(application.status)">{{ application.statusLabel }}</span>
                        </div>
                        <p v-if="application.participantId" class="m-0 text-[11px] font-semibold text-[#116A3D]">Sudah menjadi peserta</p>
                    </div>

                    <dl class="grid gap-x-6 gap-y-3 p-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Nama lengkap</dt>
                            <dd class="m-0 text-base font-bold text-[#102B55]">{{ application.fullName }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Email</dt>
                            <dd class="m-0 text-sm text-[#465A72]">{{ application.email }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] uppercase tracking-widest text-[#718096]">WhatsApp</dt>
                            <dd class="m-0 text-sm text-[#465A72]">{{ application.phoneNumber }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Jenis kelamin</dt>
                            <dd class="m-0 text-sm text-[#465A72]">{{ application.gender || '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Tanggal lahir</dt>
                            <dd class="m-0 text-sm text-[#465A72]">{{ application.dateOfBirth || '—' }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Alamat</dt>
                            <dd class="m-0 text-sm leading-relaxed text-[#465A72]">{{ application.address }}</dd>
                        </div>
                    </dl>
                </section>

                <section class="border border-[#DCE3EC] bg-white">
                    <div class="border-b border-[#DCE3EC] bg-[#F7F9FC] px-4 py-3">
                        <h3 class="m-0 text-sm font-bold text-[#102B55]">Pendidikan & rencana magang</h3>
                    </div>
                    <dl class="grid gap-x-6 gap-y-3 p-4 sm:grid-cols-2">
                        <div>
                            <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Institusi</dt>
                            <dd class="m-0 text-sm font-semibold text-[#102B55]">{{ application.institution }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Jenjang</dt>
                            <dd class="m-0 text-sm text-[#465A72]">{{ application.educationLevel }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Jurusan</dt>
                            <dd class="m-0 text-sm text-[#465A72]">{{ application.major }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Semester / NIM</dt>
                            <dd class="m-0 text-sm text-[#465A72]">{{ application.semester || '—' }} · {{ application.studentIdNumber || '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Divisi</dt>
                            <dd class="m-0 text-sm font-semibold text-[#102B55]">{{ application.division?.name }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Periode</dt>
                            <dd class="m-0 text-sm text-[#465A72]">{{ application.startDate }} → {{ application.endDate }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Motivasi</dt>
                            <dd class="m-0 mt-1 whitespace-pre-line text-sm leading-relaxed text-[#465A72]">{{ application.motivation }}</dd>
                        </div>
                        <div v-if="application.skills" class="sm:col-span-2">
                            <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Keterampilan</dt>
                            <dd class="m-0 mt-1 whitespace-pre-line text-sm leading-relaxed text-[#465A72]">{{ application.skills }}</dd>
                        </div>
                    </dl>
                </section>

                <section class="border border-[#DCE3EC] bg-white">
                    <div class="border-b border-[#DCE3EC] bg-[#F7F9FC] px-4 py-3">
                        <h3 class="m-0 text-sm font-bold text-[#102B55]">Dokumen</h3>
                        <p class="m-0 mt-0.5 text-[11px] text-[#718096]">Dokumen bersifat privat dan hanya dapat diakses administrator.</p>
                    </div>
                    <ul class="m-0 list-none divide-y divide-[#EDF1F5] p-0">
                        <li v-for="document in documents" :key="document.id" class="flex flex-wrap items-center gap-3 px-4 py-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center bg-[#F4F8FD] text-[#0759A5]">
                                <AdminIcon :name="document.isPdf ? 'file' : 'image'" size="h-4 w-4" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="m-0 truncate text-sm font-semibold text-[#14243B]">{{ document.name }}</p>
                                <p class="m-0 text-[11px] text-[#718096]">{{ document.type }} · {{ document.size }}</p>
                            </div>
                            <div class="flex shrink-0 gap-2">
                                <a :href="`/admin/internship/documents/${document.id}/preview`" target="_blank" rel="noopener" class="min-h-8 border border-[#CBD7E4] px-2.5 text-[11px] font-semibold leading-8 text-[#0759A5] hover:bg-[#F4F8FD]">Pratinjau</a>
                                <a :href="`/admin/internship/documents/${document.id}`" class="min-h-8 bg-[#F4F8FD] px-2.5 text-[11px] font-semibold leading-8 text-[#0759A5] hover:bg-[#E8F1FB]">Unduh</a>
                            </div>
                        </li>
                        <li v-if="! documents.length" class="px-4 py-6 text-center text-xs text-[#718096]">Tidak ada dokumen yang diunggah.</li>
                    </ul>
                </section>
            </div>

            <aside class="space-y-4">
                <section class="border border-[#DCE3EC] bg-white">
                    <div class="border-b border-[#DCE3EC] bg-[#F7F9FC] px-4 py-3">
                        <h3 class="m-0 text-sm font-bold text-[#102B55]">Keputusan</h3>
                    </div>
                    <div class="space-y-3 p-4">
                        <div v-if="capacity" class="grid grid-cols-3 divide-x divide-[#EDF1F5] border border-[#DCE3EC] bg-[#FBFCFE] py-2 text-center">
                            <div>
                                <p class="m-0 text-[9px] uppercase tracking-widest text-[#718096]">Kuota</p>
                                <p class="m-0 text-base font-bold text-[#102B55]">{{ capacity.quota }}</p>
                            </div>
                            <div>
                                <p class="m-0 text-[9px] uppercase tracking-widest text-[#718096]">Terisi</p>
                                <p class="m-0 text-base font-bold text-[#102B55]">{{ capacity.occupied }}</p>
                            </div>
                            <div>
                                <p class="m-0 text-[9px] uppercase tracking-widest text-[#718096]">Tersedia</p>
                                <p class="m-0 text-base font-bold" :class="capacity.available > 0 ? 'text-[#16834A]' : 'text-[#C43D3D]'">{{ capacity.available }}</p>
                            </div>
                        </div>

                        <p v-if="! canApprove()" class="m-0 border-l-2 border-[#C43D3D] bg-[#FCF3F3] px-3 py-2 text-[11px] leading-4 text-[#A02E2E]">
                            Kuota divisi sudah penuh. Setujui setelah ada slot tersedia atau tambah kuota divisi.
                        </p>

                        <button
                            type="button"
                            class="inline-flex min-h-10 w-full items-center justify-center gap-2 border border-[#1769AA] bg-[#EEF5FB] px-3 text-xs font-semibold text-[#1769AA] hover:bg-[#E1EDF8] disabled:opacity-50"
                            :disabled="application.status === 'under_review' || application.status === 'approved'"
                            @click="changeStatus('under_review')"
                        >
                            Tandai sedang ditinjau
                        </button>

                        <button
                            type="button"
                            class="inline-flex min-h-11 w-full items-center justify-center gap-2 bg-[#16834A] px-3 text-sm font-semibold text-white hover:bg-[#116A3D] disabled:cursor-not-allowed disabled:opacity-50"
                            :disabled="! canApprove() || application.status === 'approved'"
                            @click="confirmAction = 'approved'"
                        >
                            Setujui & buat peserta
                        </button>

                        <button
                            type="button"
                            class="inline-flex min-h-10 w-full items-center justify-center gap-2 border border-[#EBC4C4] bg-[#FCF3F3] px-3 text-xs font-semibold text-[#A02E2E] hover:bg-[#F9E7E7] disabled:opacity-50"
                            :disabled="application.status === 'rejected'"
                            @click="confirmAction = 'rejected'"
                        >
                            Tolak pengajuan
                        </button>
                    </div>
                </section>

                <section class="border border-[#DCE3EC] bg-white">
                    <div class="border-b border-[#DCE3EC] bg-[#F7F9FC] px-4 py-3">
                        <h3 class="m-0 text-sm font-bold text-[#102B55]">Catatan internal</h3>
                    </div>
                    <form class="space-y-2 p-4" @submit.prevent="saveNotes">
                        <textarea v-model="notesForm.admin_notes" rows="4" class="w-full border border-[#DCE3EC] px-3 py-2 text-xs focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]" placeholder="Catatan hanya terlihat oleh administrator." />
                        <button type="submit" class="min-h-9 w-full bg-[#0759A5] px-3 text-xs font-semibold text-white hover:bg-[#102B55] disabled:opacity-60" :disabled="notesForm.processing">Simpan catatan</button>
                    </form>

                    <dl class="border-t border-[#EDF1F5] px-4 py-3 text-[11px]">
                        <div class="flex justify-between gap-2">
                            <dt class="text-[#718096]">Ditinjau oleh</dt>
                            <dd class="m-0 font-semibold text-[#465A72]">{{ application.reviewerName || '—' }}</dd>
                        </div>
                        <div class="mt-1 flex justify-between gap-2">
                            <dt class="text-[#718096]">Waktu tinjauan</dt>
                            <dd class="m-0 text-right text-[#465A72]">{{ application.reviewedAt || '—' }}</dd>
                        </div>
                    </dl>
                </section>

                <button type="button" class="w-full border border-[#EBC4C4] px-3 py-2 text-xs font-semibold text-[#A02E2E] hover:bg-[#FCF3F3]" @click="remove">Hapus pengajuan</button>
            </aside>
        </div>

        <div v-if="confirmAction" class="fixed inset-0 z-50 flex items-center justify-center bg-[#0C254B]/60 p-4">
            <div class="w-full max-w-md border border-[#DCE3EC] bg-white p-5">
                <h3 class="m-0 text-base font-bold text-[#102B55]">
                    {{ confirmAction === 'approved' ? 'Setujui pengajuan?' : 'Tolak pengajuan?' }}
                </h3>
                <p class="mb-0 mt-2 text-sm leading-relaxed text-[#53647A]">
                    {{ confirmAction === 'approved'
                        ? `${application.fullName} akan dibuat sebagai peserta magang resmi di divisi ${application.division?.name} dan kuota terpakai.`
                        : `${application.fullName} akan ditandai ditolak. Tidak ada peserta yang dibuat dan kuota tidak terpakai.` }}
                </p>
                <p class="mb-0 mt-2 border-l-2 border-[#0759A5] bg-[#F4F8FD] px-3 py-2 text-xs leading-5 text-[#465A72]">
                    Email pemberitahuan akan otomatis dikirim ke {{ application.email }} setelah keputusan disimpan.
                </p>
                <div class="mt-4 flex justify-end gap-2">
                    <button type="button" class="min-h-10 border border-[#CBD7E4] px-4 text-xs font-semibold text-[#53647A] hover:bg-[#F4F8FD]" @click="confirmAction = null">Batal</button>
                    <button
                        type="button"
                        class="min-h-10 px-4 text-xs font-semibold text-white"
                        :class="confirmAction === 'approved' ? 'bg-[#16834A] hover:bg-[#116A3D]' : 'bg-[#C43D3D] hover:bg-[#A02E2E]'"
                        @click="changeStatus(confirmAction)"
                    >
                        {{ confirmAction === 'approved' ? 'Ya, setujui' : 'Ya, tolak' }}
                    </button>
                </div>
            </div>
        </div>
    </InternshipShell>
</template>
