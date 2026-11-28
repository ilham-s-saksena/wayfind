<script setup>
import { computed, ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import InternshipShell from '@/Components/Admin/Internship/InternshipShell.vue';
import AdminIcon from '@/Components/Admin/AdminIcon.vue';

const props = defineProps({
    divisions: { type: Array, default: () => [] },
});

const editing = ref(null);
const showForm = ref(false);

const blank = () => ({
    name: '',
    slug: '',
    category: '',
    icon: 'briefcase',
    summary: '',
    description: '',
    duration: '',
    quota: 3,
    is_accepting: true,
    is_active: true,
    closed_note: '',
    activities: [],
    requirements: [],
    documents: [],
});

const form = useForm(blank());
const activityInput = ref('');
const requirementInput = ref('');

const isEditing = computed(() => Boolean(editing.value));

const startCreate = () => {
    editing.value = null;
    form.defaults(blank());
    form.reset();
    form.clearErrors();
    showForm.value = true;
};

const startEdit = (division) => {
    editing.value = division;
    form.clearErrors();
    form.name = division.name;
    form.slug = division.slug;
    form.category = division.category;
    form.icon = division.icon;
    form.summary = division.summary;
    form.description = division.description;
    form.duration = division.duration ?? '';
    form.quota = division.quota;
    form.is_accepting = division.isAccepting;
    form.is_active = division.isActive;
    form.closed_note = division.closedNote ?? '';
    form.activities = [...(division.activities ?? [])];
    form.requirements = [...(division.requirements ?? [])];
    form.documents = (division.documents ?? []).map((document) => ({ ...document }));
    showForm.value = true;
};

const addActivity = () => {
    if (! activityInput.value.trim()) return;
    form.activities.push(activityInput.value.trim());
    activityInput.value = '';
};

const addRequirement = () => {
    if (! requirementInput.value.trim()) return;
    form.requirements.push(requirementInput.value.trim());
    requirementInput.value = '';
};

const addDocument = () => {
    form.documents.push({ key: '', label: '', description: '', required: true });
};

const removeDocument = (index) => form.documents.splice(index, 1);

const submit = () => {
    if (editing.value) {
        form.put(`/admin/internship/divisions/${editing.value.id}`, {
            preserveScroll: true,
            onSuccess: () => { showForm.value = false; editing.value = null; },
        });

        return;
    }

    form.post('/admin/internship/divisions', {
        preserveScroll: true,
        onSuccess: () => { showForm.value = false; form.reset(); },
    });
};

const toggleField = (division, field) => {
    router.patch(`/admin/internship/divisions/${division.id}/toggle`, { field }, { preserveScroll: true });
};

const move = (index, direction) => {
    const next = [...props.divisions];
    const target = index + direction;

    if (target < 0 || target >= next.length) return;

    [next[index], next[target]] = [next[target], next[index]];

    router.post('/admin/internship/divisions/reorder', { ids: next.map((item) => item.id) }, { preserveScroll: true });
};

const remove = (division) => {
    if (! confirm(`Hapus divisi ${division.name}?`)) return;

    router.delete(`/admin/internship/divisions/${division.id}`, { preserveScroll: true });
};
</script>

<template>
    <InternshipShell title="Data Divisi" description="Kelola divisi magang, kuota, persyaratan, dan dokumen pendaftaran.">
        <template #actions>
            <button type="button" class="inline-flex min-h-10 items-center gap-1.5 bg-[#0759A5] px-3 text-xs font-semibold text-white hover:bg-[#102B55]" @click="startCreate">
                <AdminIcon name="plus" size="h-3.5 w-3.5" />
                Divisi baru
            </button>
        </template>

        <div class="grid gap-6" :class="showForm ? 'xl:grid-cols-[1fr_420px]' : ''">
            <div class="border border-[#DCE3EC] bg-white">
                <ul class="m-0 list-none divide-y divide-[#EDF1F5] p-0">
                    <li v-for="(division, index) in divisions" :key="division.id" class="flex flex-wrap items-start gap-3 px-4 py-3">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="m-0 text-sm font-bold text-[#102B55]">{{ division.name }}</p>
                                <span class="bg-[#F4F8FD] px-1.5 py-0.5 text-[9px] font-semibold uppercase tracking-wide text-[#53647A]">{{ division.category }}</span>
                                <span v-if="! division.isActive" class="border border-[#DCE3EC] bg-[#EEF2F6] px-1.5 py-0.5 text-[9px] font-semibold uppercase text-[#718096]">Nonaktif</span>
                                <span v-if="! division.isAccepting" class="border border-[#C43D3D]/35 bg-[#FCF3F3] px-1.5 py-0.5 text-[9px] font-semibold uppercase text-[#A02E2E]">Ditutup</span>
                            </div>
                            <p class="m-0 mt-0.5 text-xs leading-4 text-[#718096]">{{ division.summary }}</p>
                            <p class="m-0 mt-1 flex flex-wrap gap-x-4 gap-y-0.5 text-[11px] text-[#53647A]">
                                <span>Kuota <strong class="text-[#102B55]">{{ division.quota }}</strong></span>
                                <span>Terisi <strong class="text-[#102B55]">{{ division.occupied }}</strong></span>
                                <span>Tersedia <strong :class="division.available > 0 ? 'text-[#16834A]' : 'text-[#C43D3D]'">{{ division.available }}</strong></span>
                                <span v-if="division.pendingApplications">Pengajuan aktif <strong class="text-[#8A5A12]">{{ division.pendingApplications }}</strong></span>
                            </p>
                        </div>

                        <div class="flex shrink-0 flex-col items-end gap-1">
                            <div class="flex items-center gap-1">
                                <button type="button" class="flex h-8 w-8 items-center justify-center text-[#53647A] hover:bg-[#F4F8FD]" aria-label="Naikkan" @click="move(index, -1)">
                                    <AdminIcon name="chevronDown" size="h-3.5 w-3.5 rotate-180" />
                                </button>
                                <button type="button" class="flex h-8 w-8 items-center justify-center text-[#53647A] hover:bg-[#F4F8FD]" aria-label="Turunkan" @click="move(index, 1)">
                                    <AdminIcon name="chevronDown" size="h-3.5 w-3.5" />
                                </button>
                            </div>
                            <div class="flex flex-wrap items-center justify-end gap-1">
                                <button type="button" class="min-h-8 px-2 text-[11px] font-semibold text-[#0759A5] hover:underline" @click="startEdit(division)">Ubah</button>
                                <button type="button" class="min-h-8 px-2 text-[11px] font-semibold text-[#53647A] hover:underline" @click="toggleField(division, 'is_accepting')">{{ division.isAccepting ? 'Tutup' : 'Buka' }}</button>
                                <button type="button" class="min-h-8 px-2 text-[11px] font-semibold text-[#53647A] hover:underline" @click="toggleField(division, 'is_active')">{{ division.isActive ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                <button type="button" class="min-h-8 px-2 text-[11px] font-semibold text-[#A02E2E] hover:underline" @click="remove(division)">Hapus</button>
                            </div>
                        </div>
                    </li>
                    <li v-if="! divisions.length" class="px-4 py-10 text-center text-sm text-[#718096]">Belum ada divisi.</li>
                </ul>
            </div>

            <form v-if="showForm" class="space-y-3 border border-[#DCE3EC] bg-white p-4" @submit.prevent="submit">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="m-0 text-sm font-bold text-[#102B55]">{{ isEditing ? 'Ubah divisi' : 'Divisi baru' }}</h3>
                    <button type="button" class="text-[11px] font-semibold text-[#0759A5] hover:underline" @click="showForm = false">Tutup</button>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <label class="block sm:col-span-2">
                        <span class="mb-1 block text-xs font-semibold text-[#102B55]">Nama divisi *</span>
                        <input v-model="form.name" type="text" required class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none">
                        <span v-if="form.errors.name" class="mt-1 block text-xs text-[#C43D3D]">{{ form.errors.name }}</span>
                    </label>
                    <label class="block">
                        <span class="mb-1 block text-xs font-semibold text-[#102B55]">Kategori *</span>
                        <input v-model="form.category" type="text" required class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none">
                    </label>
                    <label class="block">
                        <span class="mb-1 block text-xs font-semibold text-[#102B55]">Slug</span>
                        <input v-model="form.slug" type="text" placeholder="otomatis" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none">
                    </label>
                    <label class="block">
                        <span class="mb-1 block text-xs font-semibold text-[#102B55]">Kuota *</span>
                        <input v-model.number="form.quota" type="number" min="0" max="100" required class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none">
                        <span v-if="form.errors.quota" class="mt-1 block text-xs text-[#C43D3D]">{{ form.errors.quota }}</span>
                    </label>
                    <label class="block">
                        <span class="mb-1 block text-xs font-semibold text-[#102B55]">Durasi</span>
                        <input v-model="form.duration" type="text" placeholder="3 bulan" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none">
                    </label>
                    <label class="block sm:col-span-2">
                        <span class="mb-1 block text-xs font-semibold text-[#102B55]">Ringkasan *</span>
                        <input v-model="form.summary" type="text" required class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none">
                        <span v-if="form.errors.summary" class="mt-1 block text-xs text-[#C43D3D]">{{ form.errors.summary }}</span>
                    </label>
                    <label class="block sm:col-span-2">
                        <span class="mb-1 block text-xs font-semibold text-[#102B55]">Deskripsi *</span>
                        <textarea v-model="form.description" rows="3" required class="w-full border border-[#DCE3EC] px-3 py-2 text-sm focus:border-[#0759A5] focus:outline-none" />
                        <span v-if="form.errors.description" class="mt-1 block text-xs text-[#C43D3D]">{{ form.errors.description }}</span>
                    </label>
                    <label class="block sm:col-span-2">
                        <span class="mb-1 block text-xs font-semibold text-[#102B55]">Catatan penutupan</span>
                        <textarea v-model="form.closed_note" rows="2" class="w-full border border-[#DCE3EC] px-3 py-2 text-xs focus:border-[#0759A5] focus:outline-none" />
                    </label>
                </div>

                <div class="flex flex-wrap gap-4 border-t border-[#EDF1F5] pt-3">
                    <label class="flex items-center gap-2 text-xs text-[#53647A]">
                        <input v-model="form.is_active" type="checkbox" class="rounded border-[#CBD7E4] text-[#0759A5] focus:ring-[#0759A5]">
                        Tampil di portal
                    </label>
                    <label class="flex items-center gap-2 text-xs text-[#53647A]">
                        <input v-model="form.is_accepting" type="checkbox" class="rounded border-[#CBD7E4] text-[#0759A5] focus:ring-[#0759A5]">
                        Menerima pendaftaran
                    </label>
                </div>

                <div class="border-t border-[#EDF1F5] pt-3">
                    <p class="m-0 mb-2 text-xs font-semibold text-[#102B55]">Aktivitas</p>
                    <ul class="m-0 list-none space-y-1 p-0">
                        <li v-for="(activity, index) in form.activities" :key="index" class="flex items-start gap-2 text-xs text-[#465A72]">
                            <span class="mt-1.5 h-1 w-1 shrink-0 rounded-full bg-[#0759A5]" aria-hidden="true"></span>
                            <span class="flex-1">{{ activity }}</span>
                            <button type="button" class="text-[10px] font-semibold text-[#A02E2E]" @click="form.activities.splice(index, 1)">Hapus</button>
                        </li>
                    </ul>
                    <div class="mt-2 flex gap-2">
                        <input v-model="activityInput" type="text" placeholder="Tambah aktivitas" class="min-h-9 flex-1 border border-[#DCE3EC] px-2 text-xs focus:border-[#0759A5] focus:outline-none" @keyup.enter.prevent="addActivity">
                        <button type="button" class="min-h-9 border border-[#0759A5] px-2 text-xs font-semibold text-[#0759A5]" @click="addActivity">Tambah</button>
                    </div>
                </div>

                <div class="border-t border-[#EDF1F5] pt-3">
                    <p class="m-0 mb-2 text-xs font-semibold text-[#102B55]">Persyaratan</p>
                    <ul class="m-0 list-none space-y-1 p-0">
                        <li v-for="(requirement, index) in form.requirements" :key="index" class="flex items-start gap-2 text-xs text-[#465A72]">
                            <span class="mt-1.5 h-1 w-1 shrink-0 rounded-full bg-[#0759A5]" aria-hidden="true"></span>
                            <span class="flex-1">{{ requirement }}</span>
                            <button type="button" class="text-[10px] font-semibold text-[#A02E2E]" @click="form.requirements.splice(index, 1)">Hapus</button>
                        </li>
                    </ul>
                    <div class="mt-2 flex gap-2">
                        <input v-model="requirementInput" type="text" placeholder="Tambah persyaratan" class="min-h-9 flex-1 border border-[#DCE3EC] px-2 text-xs focus:border-[#0759A5] focus:outline-none" @keyup.enter.prevent="addRequirement">
                        <button type="button" class="min-h-9 border border-[#0759A5] px-2 text-xs font-semibold text-[#0759A5]" @click="addRequirement">Tambah</button>
                    </div>
                </div>

                <div class="border-t border-[#EDF1F5] pt-3">
                    <div class="mb-2 flex items-center justify-between">
                        <p class="m-0 text-xs font-semibold text-[#102B55]">Dokumen wajib</p>
                        <button type="button" class="text-[11px] font-semibold text-[#0759A5] hover:underline" @click="addDocument">+ Dokumen</button>
                    </div>
                    <div v-for="(document, index) in form.documents" :key="index" class="mb-2 space-y-1.5 border border-[#DCE3EC] bg-[#FBFCFE] p-2">
                        <div class="flex gap-1.5">
                            <input v-model="document.key" type="text" placeholder="kunci" class="min-h-8 w-24 border border-[#DCE3EC] px-2 text-[11px] focus:border-[#0759A5] focus:outline-none">
                            <input v-model="document.label" type="text" placeholder="Label dokumen" class="min-h-8 flex-1 border border-[#DCE3EC] px-2 text-[11px] focus:border-[#0759A5] focus:outline-none">
                        </div>
                        <input v-model="document.description" type="text" placeholder="Keterangan" class="min-h-8 w-full border border-[#DCE3EC] px-2 text-[11px] focus:border-[#0759A5] focus:outline-none">
                        <div class="flex items-center justify-between">
                            <label class="flex items-center gap-1.5 text-[11px] text-[#53647A]">
                                <input v-model="document.required" type="checkbox" class="rounded border-[#CBD7E4] text-[#0759A5] focus:ring-[#0759A5]">
                                Wajib
                            </label>
                            <button type="button" class="text-[10px] font-semibold text-[#A02E2E]" @click="removeDocument(index)">Hapus</button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="min-h-11 w-full bg-[#0759A5] px-4 text-sm font-semibold text-white hover:bg-[#102B55] disabled:opacity-60" :disabled="form.processing">
                    {{ form.processing ? 'Menyimpan…' : isEditing ? 'Simpan perubahan' : 'Tambah divisi' }}
                </button>
            </form>
        </div>
    </InternshipShell>
</template>
