<script setup>
import { computed, ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import LandingPageShell from '@/Components/Admin/Landing/LandingPageShell.vue';
import ImageField from '@/Components/Admin/Landing/ImageField.vue';
import AdminIcon from '@/Components/Admin/AdminIcon.vue';

const props = defineProps({
    items: { type: Array, default: () => [] },
    section: { type: Object, default: null },
});

const editing = ref(null);
const confirmDelete = ref(null);
const sectionOpen = ref(false);

const blank = {
    title: '',
    category: 'Kegiatan',
    excerpt: '',
    image_alt: '',
    published_at: '',
    url: '#berita',
    is_lead: false,
    is_active: true,
    image: null,
    fallback_image: null,
    remove_image: false,
};

const form = useForm({ ...blank });

const isEditing = computed(() => Boolean(editing.value));

const sectionForm = useForm({
    title: props.section?.title ?? '',
    more_label: props.section?.more_label ?? '',
    more_href: props.section?.more_href ?? '',
    is_active: props.section?.is_active ?? true,
});

const startCreate = () => {
    editing.value = null;
    form.reset();
    form.clearErrors();
};

const startEdit = (item) => {
    editing.value = item;
    form.clearErrors();
    form.title = item.title;
    form.category = item.category;
    form.excerpt = item.excerpt ?? '';
    form.image_alt = item.image_alt ?? '';
    form.published_at = item.published_at ? String(item.published_at).slice(0, 10) : '';
    form.url = item.url ?? '';
    form.is_lead = Boolean(item.is_lead);
    form.is_active = Boolean(item.is_active);
    form.image = null;
    form.fallback_image = null;
    form.remove_image = false;
};

const submit = () => {
    const options = { preserveScroll: true, forceFormData: true };

    if (editing.value) {
        form.put(`/admin/landing/news/${editing.value.id}`, {
            ...options,
            onSuccess: () => { form.reset(); editing.value = null; },
        });

        return;
    }

    form.post('/admin/landing/news', {
        ...options,
        onSuccess: () => form.reset(),
    });
};

const toggle = (item) => router.post(`/admin/landing/news/${item.id}/toggle`, {}, { preserveScroll: true });

const destroy = () => {
    if (!confirmDelete.value) return;

    router.delete(`/admin/landing/news/${confirmDelete.value.id}`, {
        preserveScroll: true,
        onFinish: () => { confirmDelete.value = null; },
    });
};

const move = (index, direction) => {
    const next = [...props.items];
    const target = index + direction;

    if (target < 0 || target >= next.length) return;

    [next[index], next[target]] = [next[target], next[index]];

    router.post('/admin/landing/news/reorder', { ids: next.map((item) => item.id) }, { preserveScroll: true });
};

const saveSection = () => {
    sectionForm.put('/admin/landing/sections/news', { preserveScroll: true, onSuccess: () => { sectionOpen.value = false; } });
};

const formatDate = (value) => {
    if (! value) return '—';

    return new Date(value).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
};
</script>

<template>
    <LandingPageShell title="Berita" description="Kelola berita unggulan dan daftar berita terbaru pada beranda.">
        <div class="grid gap-6 xl:grid-cols-[1.1fr_.9fr]">
            <div class="space-y-4">
                <div class="border border-[#DCE3EC] bg-white">
                    <button
                        type="button"
                        class="flex min-h-12 w-full items-center justify-between gap-3 border-b border-[#DCE3EC] px-4 text-left"
                        :aria-expanded="sectionOpen"
                        @click="sectionOpen = !sectionOpen"
                    >
                        <span>
                            <span class="block text-sm font-bold text-[#102B55]">Judul bagian</span>
                            <span class="block text-xs text-[#718096]">{{ section?.title ?? 'Berita Terbaru' }}</span>
                        </span>
                        <AdminIcon name="chevronDown" size="h-4 w-4 text-[#718096]" :class="sectionOpen ? 'rotate-180' : ''" />
                    </button>

                    <form v-if="sectionOpen" class="grid gap-3 p-4 sm:grid-cols-2" @submit.prevent="saveSection">
                        <label class="block">
                            <span class="mb-1 block text-xs font-semibold text-[#102B55]">Judul</span>
                            <input v-model="sectionForm.title" type="text" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                        </label>
                        <label class="block">
                            <span class="mb-1 block text-xs font-semibold text-[#102B55]">Label tautan</span>
                            <input v-model="sectionForm.more_label" type="text" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                        </label>
                        <label class="block sm:col-span-2">
                            <span class="mb-1 block text-xs font-semibold text-[#102B55]">Tautan</span>
                            <input v-model="sectionForm.more_href" type="text" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                        </label>
                        <div class="flex items-center justify-between sm:col-span-2">
                            <label class="flex items-center gap-2 text-xs text-[#53647A]">
                                <input v-model="sectionForm.is_active" type="checkbox" class="rounded border-[#CBD7E4] text-[#0759A5] focus:ring-[#0759A5]">
                                Tampilkan bagian ini
                            </label>
                            <button type="submit" class="inline-flex min-h-9 items-center gap-2 bg-[#0759A5] px-3 text-xs font-semibold text-white hover:bg-[#102B55]" :disabled="sectionForm.processing">
                                Simpan judul
                            </button>
                        </div>
                    </form>
                </div>

                <div class="border border-[#DCE3EC] bg-white">
                    <div class="flex items-center justify-between gap-3 border-b border-[#DCE3EC] px-4 py-3">
                        <h3 class="m-0 text-sm font-bold text-[#102B55]">Daftar Berita ({{ items.length }})</h3>
                        <button type="button" class="inline-flex min-h-9 items-center gap-1.5 border border-[#0759A5] px-3 text-xs font-semibold text-[#0759A5] hover:bg-[#E8F1FB]" @click="startCreate">
                            <AdminIcon name="plus" size="h-3.5 w-3.5" />
                            Baru
                        </button>
                    </div>

                    <ul class="m-0 list-none divide-y divide-[#EDF1F5] p-0">
                        <li v-for="(item, index) in items" :key="item.id" class="flex gap-3 px-4 py-3">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span v-if="item.is_lead" class="bg-[#0759A5] px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wide text-white">Utama</span>
                                    <span class="bg-[#F4F8FD] px-1.5 py-0.5 text-[9px] font-semibold uppercase tracking-wide text-[#53647A]">{{ item.category }}</span>
                                    <span v-if="! item.is_active" class="border border-[#DCE3EC] bg-[#EEF2F6] px-1.5 py-0.5 text-[9px] font-semibold uppercase text-[#718096]">Nonaktif</span>
                                </div>
                                <p class="m-0 mt-1 text-sm font-semibold leading-snug text-[#14243B]">{{ item.title }}</p>
                                <p class="m-0 mt-0.5 text-[11px] text-[#718096]">{{ formatDate(item.published_at) }}</p>
                            </div>

                            <div class="flex shrink-0 flex-col items-end gap-1">
                                <div class="flex items-center gap-1">
                                    <button type="button" class="flex h-8 w-8 items-center justify-center text-[#53647A] hover:bg-[#F4F8FD] hover:text-[#102B55]" aria-label="Naikkan" @click="move(index, -1)">
                                        <AdminIcon name="chevronDown" size="h-3.5 w-3.5 rotate-180" />
                                    </button>
                                    <button type="button" class="flex h-8 w-8 items-center justify-center text-[#53647A] hover:bg-[#F4F8FD] hover:text-[#102B55]" aria-label="Turunkan" @click="move(index, 1)">
                                        <AdminIcon name="chevronDown" size="h-3.5 w-3.5" />
                                    </button>
                                </div>
                                <div class="flex items-center gap-1">
                                    <button type="button" class="min-h-8 px-2 text-[11px] font-semibold text-[#0759A5] hover:underline" @click="startEdit(item)">Ubah</button>
                                    <button type="button" class="min-h-8 px-2 text-[11px] font-semibold text-[#53647A] hover:underline" @click="toggle(item)">{{ item.is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                    <button type="button" class="min-h-8 px-2 text-[11px] font-semibold text-[#A02E2E] hover:underline" @click="confirmDelete = item">Hapus</button>
                                </div>
                            </div>
                        </li>
                        <li v-if="! items.length" class="px-4 py-8 text-center text-sm text-[#718096]">Belum ada berita.</li>
                    </ul>
                </div>
            </div>

            <form class="space-y-4 border border-[#DCE3EC] bg-white p-4" @submit.prevent="submit">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="m-0 text-sm font-bold text-[#102B55]">{{ isEditing ? 'Ubah berita' : 'Berita baru' }}</h3>
                    <button v-if="isEditing" type="button" class="text-[11px] font-semibold text-[#0759A5] hover:underline" @click="startCreate">Batalkan</button>
                </div>

                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Judul</span>
                    <input v-model="form.title" type="text" required class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                    <span v-if="form.errors.title" class="mt-1 block text-xs text-[#C43D3D]">{{ form.errors.title }}</span>
                </label>

                <div class="grid gap-3 sm:grid-cols-2">
                    <label class="block">
                        <span class="mb-1 block text-xs font-semibold text-[#102B55]">Kategori</span>
                        <input v-model="form.category" type="text" required class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                        <span v-if="form.errors.category" class="mt-1 block text-xs text-[#C43D3D]">{{ form.errors.category }}</span>
                    </label>
                    <label class="block">
                        <span class="mb-1 block text-xs font-semibold text-[#102B55]">Tanggal terbit</span>
                        <input v-model="form.published_at" type="date" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                        <span v-if="form.errors.published_at" class="mt-1 block text-xs text-[#C43D3D]">{{ form.errors.published_at }}</span>
                    </label>
                </div>

                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Ringkasan</span>
                    <textarea v-model="form.excerpt" rows="3" class="w-full border border-[#DCE3EC] px-3 py-2 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]" />
                </label>

                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Tautan</span>
                    <input v-model="form.url" type="text" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                </label>

                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Alt teks gambar</span>
                    <input v-model="form.image_alt" type="text" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                </label>

                <ImageField v-model="form.image" :current-path="editing?.image_path ?? ''" label="Gambar berita" :error="form.errors.image" />
                <ImageField v-model="form.fallback_image" :current-path="editing?.fallback_image_path ?? ''" label="Gambar cadangan" :error="form.errors.fallback_image" />

                <div class="flex flex-wrap gap-4 border-t border-[#EDF1F5] pt-3">
                    <label class="flex items-center gap-2 text-xs text-[#53647A]">
                        <input v-model="form.is_lead" type="checkbox" class="rounded border-[#CBD7E4] text-[#0759A5] focus:ring-[#0759A5]">
                        Jadikan berita utama
                    </label>
                    <label class="flex items-center gap-2 text-xs text-[#53647A]">
                        <input v-model="form.is_active" type="checkbox" class="rounded border-[#CBD7E4] text-[#0759A5] focus:ring-[#0759A5]">
                        Aktif
                    </label>
                </div>

                <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center gap-2 bg-[#0759A5] px-4 text-sm font-semibold text-white transition-colors hover:bg-[#102B55] disabled:opacity-60" :disabled="form.processing">
                    {{ form.processing ? 'Menyimpan…' : isEditing ? 'Simpan perubahan' : 'Tambah berita' }}
                </button>
            </form>
        </div>

        <div v-if="confirmDelete" class="fixed inset-0 z-50 flex items-center justify-center bg-[#0C254B]/60 p-4">
            <div class="w-full max-w-md border border-[#DCE3EC] bg-white p-5">
                <h3 class="m-0 text-base font-bold text-[#102B55]">Hapus berita?</h3>
                <p class="mb-0 mt-2 text-sm leading-relaxed text-[#53647A]">"{{ confirmDelete.title }}" akan dihapus permanen beserta gambarnya.</p>
                <div class="mt-4 flex justify-end gap-2">
                    <button type="button" class="min-h-10 border border-[#CBD7E4] px-4 text-xs font-semibold text-[#53647A] hover:bg-[#F4F8FD]" @click="confirmDelete = null">Batal</button>
                    <button type="button" class="min-h-10 bg-[#C43D3D] px-4 text-xs font-semibold text-white hover:bg-[#A02E2E]" @click="destroy">Hapus</button>
                </div>
            </div>
        </div>
    </LandingPageShell>
</template>
