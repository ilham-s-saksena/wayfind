<script setup>
import { ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import LandingPageShell from '@/Components/Admin/Landing/LandingPageShell.vue';
import ImageField from '@/Components/Admin/Landing/ImageField.vue';
import AdminIcon from '@/Components/Admin/AdminIcon.vue';

const props = defineProps({
    section: { type: Object, default: null },
    facts: { type: Array, default: () => [] },
});

const form = useForm({
    title: props.section?.title ?? '',
    description: props.section?.description ?? '',
    more_label: props.section?.more_label ?? '',
    more_href: props.section?.more_href ?? '',
    image_alt: props.section?.meta?.image_alt ?? '',
    image: null,
    is_active: props.section?.is_active ?? true,
});

const newFact = useForm({ label: '', value: '' });
const editingFact = ref(null);

const submit = () => {
    form
        .transform((data) => ({
            title: data.title,
            description: data.description,
            more_label: data.more_label,
            more_href: data.more_href,
            is_active: data.is_active,
            image_alt: data.image_alt,
            image: data.image,
        }))
        .put('/admin/landing/sections/profile', { preserveScroll: true, forceFormData: true });
};

const addFact = () => {
    newFact.post('/admin/landing/profile/facts', {
        preserveScroll: true,
        onSuccess: () => newFact.reset(),
    });
};

const saveFact = (fact) => {
    router.put(`/admin/landing/profile/facts/${fact.id}`, { label: fact.label, value: fact.value }, { preserveScroll: true, onSuccess: () => { editingFact.value = null; } });
};

const removeFact = (fact) => {
    if (! confirm(`Hapus fakta "${fact.label}"?`)) return;

    router.delete(`/admin/landing/profile/facts/${fact.id}`, { preserveScroll: true });
};
</script>

<template>
    <LandingPageShell title="Halaman Profil" description="Kelola profil singkat institusi dan fakta ringkas pada beranda.">
        <div class="grid gap-6 xl:grid-cols-[1fr_1fr]">
            <form class="space-y-4 border border-[#DCE3EC] bg-white p-4" @submit.prevent="submit">
                <h3 class="m-0 text-sm font-bold text-[#102B55]">Profil institusi</h3>

                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Judul</span>
                    <input v-model="form.title" type="text" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                    <span v-if="form.errors.title" class="mt-1 block text-xs text-[#C43D3D]">{{ form.errors.title }}</span>
                </label>

                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Deskripsi</span>
                    <textarea v-model="form.description" rows="5" class="w-full border border-[#DCE3EC] px-3 py-2 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]" />
                    <span v-if="form.errors.description" class="mt-1 block text-xs text-[#C43D3D]">{{ form.errors.description }}</span>
                </label>

                <div class="grid gap-3 sm:grid-cols-2">
                    <label class="block">
                        <span class="mb-1 block text-xs font-semibold text-[#102B55]">Label tombol</span>
                        <input v-model="form.more_label" type="text" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                    </label>
                    <label class="block">
                        <span class="mb-1 block text-xs font-semibold text-[#102B55]">Tautan tombol</span>
                        <input v-model="form.more_href" type="text" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                    </label>
                </div>

                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Alt teks gambar</span>
                    <input v-model="form.image_alt" type="text" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                </label>

                <ImageField v-model="form.image" :current-path="section?.meta?.image_path ?? ''" label="Gambar profil" :error="form.errors.image" />

                <label class="flex items-center gap-2 text-xs text-[#53647A]">
                    <input v-model="form.is_active" type="checkbox" class="rounded border-[#CBD7E4] text-[#0759A5] focus:ring-[#0759A5]">
                    Tampilkan bagian ini
                </label>

                <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center bg-[#0759A5] px-4 text-sm font-semibold text-white hover:bg-[#102B55] disabled:opacity-60" :disabled="form.processing">
                    {{ form.processing ? 'Menyimpan…' : 'Simpan profil' }}
                </button>
            </form>

            <div class="border border-[#DCE3EC] bg-white">
                <div class="border-b border-[#DCE3EC] px-4 py-3">
                    <h3 class="m-0 text-sm font-bold text-[#102B55]">Fakta singkat</h3>
                    <p class="m-0 mt-0.5 text-xs text-[#718096]">Ditampilkan di bawah deskripsi profil.</p>
                </div>

                <ul class="m-0 list-none divide-y divide-[#EDF1F5] p-0">
                    <li v-for="fact in facts" :key="fact.id" class="flex items-center gap-2 px-4 py-2.5">
                        <template v-if="editingFact === fact.id">
                            <input v-model="fact.label" type="text" class="min-h-8 w-32 border border-[#DCE3EC] px-2 text-xs focus:border-[#0759A5] focus:outline-none">
                            <input v-model="fact.value" type="text" class="min-h-8 flex-1 border border-[#DCE3EC] px-2 text-xs focus:border-[#0759A5] focus:outline-none">
                            <button type="button" class="text-[11px] font-semibold text-[#0759A5] hover:underline" @click="saveFact(fact)">Simpan</button>
                            <button type="button" class="text-[11px] font-semibold text-[#53647A] hover:underline" @click="editingFact = null">Batal</button>
                        </template>
                        <template v-else>
                            <div class="min-w-0 flex-1">
                                <p class="m-0 text-[10px] uppercase tracking-widest text-[#718096]">{{ fact.label }}</p>
                                <p class="m-0 truncate text-sm font-semibold text-[#102B55]">{{ fact.value }}</p>
                            </div>
                            <button type="button" class="text-[11px] font-semibold text-[#0759A5] hover:underline" @click="editingFact = fact.id">Ubah</button>
                            <button type="button" class="text-[11px] font-semibold text-[#A02E2E] hover:underline" @click="removeFact(fact)">Hapus</button>
                        </template>
                    </li>
                    <li v-if="! facts.length" class="px-4 py-6 text-center text-xs text-[#718096]">Belum ada fakta.</li>
                </ul>

                <form class="space-y-2 border-t border-[#DCE3EC] p-4" @submit.prevent="addFact">
                    <p class="m-0 flex items-center gap-1.5 text-xs font-semibold text-[#102B55]">
                        <AdminIcon name="plus" size="h-3.5 w-3.5" />
                        Tambah fakta
                    </p>
                    <input v-model="newFact.label" type="text" placeholder="Label (contoh: Status)" class="min-h-9 w-full border border-[#DCE3EC] px-2 text-xs focus:border-[#0759A5] focus:outline-none">
                    <input v-model="newFact.value" type="text" placeholder="Nilai" class="min-h-9 w-full border border-[#DCE3EC] px-2 text-xs focus:border-[#0759A5] focus:outline-none">
                    <button type="submit" class="min-h-9 w-full bg-[#0759A5] px-3 text-xs font-semibold text-white hover:bg-[#102B55] disabled:opacity-60" :disabled="newFact.processing">Tambah fakta</button>
                </form>
            </div>
        </div>
    </LandingPageShell>
</template>
