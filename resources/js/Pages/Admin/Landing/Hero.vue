<script setup>
import { computed, ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import LandingPageShell from '@/Components/Admin/Landing/LandingPageShell.vue';
import ImageField from '@/Components/Admin/Landing/ImageField.vue';
import AdminIcon from '@/Components/Admin/AdminIcon.vue';

const props = defineProps({
    slides: { type: Array, default: () => [] },
});

const activeSlide = computed(() => props.slides[0] ?? null);
const editing = ref(false);

const blankAction = () => ({ label: '', url: '', variant: 'secondary', icon: 'map' });

const form = useForm({
    eyebrow: '',
    title: '',
    description: '',
    image_alt: '',
    is_active: true,
    image: null,
    actions: [],
});

const startEdit = () => {
    const slide = activeSlide.value;

    if (! slide) return;

    form.clearErrors();
    form.eyebrow = slide.eyebrow ?? '';
    form.title = slide.title;
    form.description = slide.description ?? '';
    form.image_alt = slide.image_alt ?? '';
    form.is_active = Boolean(slide.is_active);
    form.image = null;
    form.actions = slide.actions.map((action) => ({
        label: action.label,
        url: action.url,
        variant: action.variant,
        icon: action.icon,
    }));
    editing.value = true;
};

const addAction = () => form.actions.push(blankAction());
const removeAction = (index) => form.actions.splice(index, 1);

const submit = () => {
    form.put(`/admin/landing/hero/${activeSlide.value.id}`, {
        preserveScroll: true,
        forceFormData: true,
        onSuccess: () => { editing.value = false; form.image = null; },
    });
};
</script>

<template>
    <LandingPageShell title="Hero Beranda" description="Atur judul utama, deskripsi, gambar latar, dan tombol aksi pada bagian hero.">
        <div class="grid gap-6 xl:grid-cols-[1fr_1fr]">
            <div class="border border-[#DCE3EC] bg-white">
                <div class="flex items-center justify-between gap-3 border-b border-[#DCE3EC] px-4 py-3">
                    <h3 class="m-0 text-sm font-bold text-[#102B55]">Pratinjau saat ini</h3>
                    <button type="button" class="inline-flex min-h-9 items-center gap-1.5 border border-[#0759A5] px-3 text-xs font-semibold text-[#0759A5] hover:bg-[#E8F1FB]" @click="startEdit">
                        <AdminIcon name="newspaper" size="h-3.5 w-3.5" />
                        Ubah hero
                    </button>
                </div>

                <div v-if="activeSlide" class="space-y-3 p-4">
                    <img v-if="activeSlide.image_path" :src="activeSlide.image_path" alt="" class="aspect-[16/9] w-full border border-[#DCE3EC] object-cover">
                    <div>
                        <p class="m-0 text-[10px] font-semibold uppercase tracking-widest text-[#0759A5]">{{ activeSlide.eyebrow }}</p>
                        <p class="m-0 mt-1 text-lg font-bold leading-snug text-[#102B55]">{{ activeSlide.title }}</p>
                        <p class="m-0 mt-1 text-sm leading-relaxed text-[#53647A]">{{ activeSlide.description }}</p>
                    </div>
                    <div class="flex flex-wrap gap-2 border-t border-[#EDF1F5] pt-3">
                        <span v-for="action in activeSlide.actions" :key="action.id" class="border border-[#DCE3EC] bg-[#F7F9FC] px-2 py-1 text-[11px] font-semibold text-[#465A72]">
                            {{ action.label }} · {{ action.url }}
                        </span>
                    </div>
                    <p class="m-0 text-[11px] text-[#718096]">Status: {{ activeSlide.is_active ? 'Aktif' : 'Nonaktif' }}</p>
                </div>
                <p v-else class="m-0 px-4 py-8 text-center text-sm text-[#718096]">Belum ada hero.</p>
            </div>

            <form v-if="editing && activeSlide" class="space-y-4 border border-[#DCE3EC] bg-white p-4" @submit.prevent="submit">
                <h3 class="m-0 text-sm font-bold text-[#102B55]">Ubah hero</h3>

                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Eyebrow</span>
                    <input v-model="form.eyebrow" type="text" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                </label>

                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Judul</span>
                    <input v-model="form.title" type="text" required class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                    <span v-if="form.errors.title" class="mt-1 block text-xs text-[#C43D3D]">{{ form.errors.title }}</span>
                </label>

                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Deskripsi</span>
                    <textarea v-model="form.description" rows="3" class="w-full border border-[#DCE3EC] px-3 py-2 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]" />
                </label>

                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Alt teks gambar</span>
                    <input v-model="form.image_alt" type="text" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                </label>

                <ImageField v-model="form.image" :current-path="activeSlide.image_path ?? ''" label="Gambar hero" :error="form.errors.image" />

                <div class="border-t border-[#EDF1F5] pt-3">
                    <div class="mb-2 flex items-center justify-between">
                        <p class="m-0 text-xs font-semibold text-[#102B55]">Tombol aksi</p>
                        <button type="button" class="text-[11px] font-semibold text-[#0759A5] hover:underline" @click="addAction">+ Tambah</button>
                    </div>

                    <div v-for="(action, index) in form.actions" :key="index" class="mb-3 space-y-2 border border-[#DCE3EC] bg-[#FBFCFE] p-3">
                        <div class="grid gap-2 sm:grid-cols-2">
                            <input v-model="action.label" type="text" placeholder="Label" class="min-h-9 w-full border border-[#DCE3EC] px-2 text-xs focus:border-[#0759A5] focus:outline-none">
                            <input v-model="action.url" type="text" placeholder="/map" class="min-h-9 w-full border border-[#DCE3EC] px-2 text-xs focus:border-[#0759A5] focus:outline-none">
                            <select v-model="action.variant" class="min-h-9 w-full border border-[#DCE3EC] px-2 text-xs focus:border-[#0759A5] focus:outline-none">
                                <option value="primary">Utama</option>
                                <option value="secondary">Sekunder</option>
                            </select>
                            <select v-model="action.icon" class="min-h-9 w-full border border-[#DCE3EC] px-2 text-xs focus:border-[#0759A5] focus:outline-none">
                                <option value="map">Ikon peta</option>
                                <option value="education">Ikon pendidikan</option>
                            </select>
                        </div>
                        <button type="button" class="text-[11px] font-semibold text-[#A02E2E] hover:underline" @click="removeAction(index)">Hapus tombol</button>
                    </div>
                </div>

                <label class="flex items-center gap-2 text-xs text-[#53647A]">
                    <input v-model="form.is_active" type="checkbox" class="rounded border-[#CBD7E4] text-[#0759A5] focus:ring-[#0759A5]">
                    Aktif
                </label>

                <div class="flex gap-2">
                    <button type="button" class="min-h-11 flex-1 border border-[#CBD7E4] px-4 text-sm font-semibold text-[#53647A] hover:bg-[#F4F8FD]" @click="editing = false">Batal</button>
                    <button type="submit" class="min-h-11 flex-[2] bg-[#0759A5] px-4 text-sm font-semibold text-white hover:bg-[#102B55] disabled:opacity-60" :disabled="form.processing">
                        {{ form.processing ? 'Menyimpan…' : 'Simpan perubahan' }}
                    </button>
                </div>
            </form>

            <div v-else class="flex items-center justify-center border border-dashed border-[#CBD7E4] bg-[#FAFBFD] p-8">
                <p class="m-0 text-sm text-[#718096]">Pilih "Ubah hero" untuk menyunting konten bagian utama.</p>
            </div>
        </div>
    </LandingPageShell>
</template>
