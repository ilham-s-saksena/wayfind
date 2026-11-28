<script setup>
import { ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import LandingPageShell from '@/Components/Admin/Landing/LandingPageShell.vue';
import ImageField from '@/Components/Admin/Landing/ImageField.vue';
import AdminIcon from '@/Components/Admin/AdminIcon.vue';

const props = defineProps({
    settings: { type: Object, required: true },
    navigation: { type: Array, default: () => [] },
    socialLinks: { type: Array, default: () => [] },
    labels: { type: Array, default: () => [] },
});

const tabs = [
    { key: 'identity', label: 'Identitas & Footer' },
    { key: 'labels', label: 'Label Teks' },
    { key: 'navigation', label: 'Menu Navigasi' },
    { key: 'social', label: 'Media Sosial' },
];

const activeTab = ref('identity');

const settingsForm = useForm({
    site_title: props.settings.site_title,
    footer_statement: props.settings.footer_statement ?? '',
    footer_service_description: props.settings.footer_service_description ?? '',
    footer_copyright_name: props.settings.footer_copyright_name ?? '',
    footer_information_label: props.settings.footer_information_label ?? '',
    footer_contact_href: props.settings.footer_contact_href ?? '',
    footer_privacy_href: props.settings.footer_privacy_href ?? '',
    footer_sitemap_href: props.settings.footer_sitemap_href ?? '',
    logo: null,
    labels: props.labels.map((label) => ({ id: label.id, label: label.label })),
});

const saveSettings = () => {
    settingsForm.put('/admin/landing/settings', { preserveScroll: true, forceFormData: true });
};

const newNav = useForm({ label: '', url: '', group: 'main', is_active: true });
const editingNav = ref(null);

const addNav = () => {
    newNav.post('/admin/landing/settings/navigation', { preserveScroll: true, onSuccess: () => newNav.reset() });
};

const saveNav = (item) => {
    router.put(`/admin/landing/settings/navigation/${item.id}`, { label: item.label, url: item.url, is_active: item.is_active }, { preserveScroll: true, onSuccess: () => { editingNav.value = null; } });
};

const removeNav = (item) => {
    if (! confirm(`Hapus menu "${item.label}"?`)) return;

    router.delete(`/admin/landing/settings/navigation/${item.id}`, { preserveScroll: true });
};

const newSocial = useForm({ platform: '', label: '', url: '', is_active: true });
const editingSocial = ref(null);

const addSocial = () => {
    newSocial.post('/admin/landing/settings/social', { preserveScroll: true, onSuccess: () => newSocial.reset() });
};

const saveSocial = (item) => {
    router.put(`/admin/landing/settings/social/${item.id}`, { label: item.label, url: item.url, is_active: item.is_active }, { preserveScroll: true, onSuccess: () => { editingSocial.value = null; } });
};

const removeSocial = (item) => {
    if (! confirm(`Hapus media sosial "${item.label}"?`)) return;

    router.delete(`/admin/landing/settings/social/${item.id}`, { preserveScroll: true });
};

const groupLabel = (group) => (group === 'main' ? 'Navigasi utama' : 'Tautan utilitas');
</script>

<template>
    <LandingPageShell title="Identitas & Navigasi" description="Logo, label antarmuka, menu navigasi, media sosial, dan informasi footer.">
        <div class="mb-4 flex flex-wrap gap-2 border-b border-[#DCE3EC]">
            <button
                v-for="tab in tabs"
                :key="tab.key"
                type="button"
                class="-mb-px min-h-11 border-b-2 px-3 text-sm font-semibold transition-colors"
                :class="activeTab === tab.key ? 'border-[#0759A5] text-[#0759A5]' : 'border-transparent text-[#53647A] hover:text-[#102B55]'"
                :aria-selected="activeTab === tab.key"
                role="tab"
                @click="activeTab = tab.key"
            >
                {{ tab.label }}
            </button>
        </div>

        <form v-if="activeTab === 'identity'" class="max-w-3xl space-y-4 border border-[#DCE3EC] bg-white p-4" @submit.prevent="saveSettings">
            <h3 class="m-0 text-sm font-bold text-[#102B55]">Identitas situs</h3>

            <label class="block">
                <span class="mb-1 block text-xs font-semibold text-[#102B55]">Judul situs</span>
                <input v-model="settingsForm.site_title" type="text" required class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                <span v-if="settingsForm.errors.site_title" class="mt-1 block text-xs text-[#C43D3D]">{{ settingsForm.errors.site_title }}</span>
            </label>

            <ImageField v-model="settingsForm.logo" :current-path="settings.logo_path ?? ''" label="Logo situs" hint="SVG, PNG, atau JPG. Maksimal 2 MB." accept="image/svg+xml,image/png,image/jpeg,image/webp" aspect="aspect-square" :error="settingsForm.errors.logo" />

            <div class="border-t border-[#EDF1F5] pt-4">
                <h4 class="m-0 mb-3 text-xs font-bold uppercase tracking-widest text-[#718096]">Footer</h4>
                <div class="space-y-3">
                    <label class="block">
                        <span class="mb-1 block text-xs font-semibold text-[#102B55]">Pernyataan singkat</span>
                        <input v-model="settingsForm.footer_statement" type="text" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                    </label>
                    <label class="block">
                        <span class="mb-1 block text-xs font-semibold text-[#102B55]">Deskripsi layanan</span>
                        <textarea v-model="settingsForm.footer_service_description" rows="2" class="w-full border border-[#DCE3EC] px-3 py-2 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]" />
                    </label>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="block">
                            <span class="mb-1 block text-xs font-semibold text-[#102B55]">Nama hak cipta</span>
                            <input v-model="settingsForm.footer_copyright_name" type="text" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                        </label>
                        <label class="block">
                            <span class="mb-1 block text-xs font-semibold text-[#102B55]">Label informasi</span>
                            <input v-model="settingsForm.footer_information_label" type="text" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                        </label>
                        <label class="block">
                            <span class="mb-1 block text-xs font-semibold text-[#102B55]">Tautan kontak</span>
                            <input v-model="settingsForm.footer_contact_href" type="text" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                        </label>
                        <label class="block">
                            <span class="mb-1 block text-xs font-semibold text-[#102B55]">Tautan privasi</span>
                            <input v-model="settingsForm.footer_privacy_href" type="text" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                        </label>
                        <label class="block">
                            <span class="mb-1 block text-xs font-semibold text-[#102B55]">Tautan peta situs</span>
                            <input v-model="settingsForm.footer_sitemap_href" type="text" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                        </label>
                    </div>
                </div>
            </div>

            <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center bg-[#0759A5] px-4 text-sm font-semibold text-white hover:bg-[#102B55] disabled:opacity-60" :disabled="settingsForm.processing">
                {{ settingsForm.processing ? 'Menyimpan…' : 'Simpan pengaturan' }}
            </button>
        </form>

        <form v-else-if="activeTab === 'labels'" class="max-w-3xl border border-[#DCE3EC] bg-white" @submit.prevent="saveSettings">
            <div class="border-b border-[#DCE3EC] px-4 py-3">
                <h3 class="m-0 text-sm font-bold text-[#102B55]">Label teks antarmuka</h3>
                <p class="m-0 mt-0.5 text-xs text-[#718096]">Teks tombol, judul kolom, dan pesan pada halaman publik.</p>
            </div>
            <div class="grid gap-3 p-4 sm:grid-cols-2">
                <label v-for="(label, index) in settingsForm.labels" :key="label.id" class="block">
                    <span class="mb-1 block text-[10px] font-semibold uppercase tracking-widest text-[#718096]">{{ labels[index]?.key }}</span>
                    <input v-model="label.label" type="text" class="min-h-9 w-full border border-[#DCE3EC] px-2 text-xs focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                </label>
            </div>
            <div class="border-t border-[#DCE3EC] p-4">
                <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center bg-[#0759A5] px-4 text-sm font-semibold text-white hover:bg-[#102B55] disabled:opacity-60" :disabled="settingsForm.processing">
                    {{ settingsForm.processing ? 'Menyimpan…' : 'Simpan label' }}
                </button>
            </div>
        </form>

        <div v-else-if="activeTab === 'navigation'" class="grid gap-6 xl:grid-cols-[1.2fr_.8fr]">
            <div class="space-y-4">
                <div v-for="group in ['main', 'utility']" :key="group" class="border border-[#DCE3EC] bg-white">
                    <div class="border-b border-[#DCE3EC] px-4 py-3">
                        <h3 class="m-0 text-sm font-bold text-[#102B55]">{{ groupLabel(group) }}</h3>
                    </div>
                    <ul class="m-0 list-none divide-y divide-[#EDF1F5] p-0">
                        <li v-for="item in navigation.filter((nav) => nav.group === group)" :key="item.id" class="flex items-center gap-2 px-4 py-2.5">
                            <template v-if="editingNav === item.id">
                                <input v-model="item.label" type="text" class="min-h-8 w-28 border border-[#DCE3EC] px-2 text-xs focus:border-[#0759A5] focus:outline-none">
                                <input v-model="item.url" type="text" class="min-h-8 flex-1 border border-[#DCE3EC] px-2 text-xs focus:border-[#0759A5] focus:outline-none">
                                <label class="flex items-center gap-1 text-[10px] text-[#53647A]">
                                    <input v-model="item.is_active" type="checkbox" class="rounded border-[#CBD7E4] text-[#0759A5] focus:ring-[#0759A5]">
                                    Aktif
                                </label>
                                <button type="button" class="text-[11px] font-semibold text-[#0759A5] hover:underline" @click="saveNav(item)">Simpan</button>
                                <button type="button" class="text-[11px] font-semibold text-[#53647A] hover:underline" @click="editingNav = null">Batal</button>
                            </template>
                            <template v-else>
                                <div class="min-w-0 flex-1">
                                    <p class="m-0 text-sm font-semibold text-[#102B55]">{{ item.label }} <span v-if="! item.is_active" class="ml-1 border border-[#DCE3EC] bg-[#EEF2F6] px-1 text-[9px] uppercase text-[#718096]">Nonaktif</span></p>
                                    <p class="m-0 truncate text-[11px] text-[#718096]">{{ item.url }}</p>
                                </div>
                                <button type="button" class="text-[11px] font-semibold text-[#0759A5] hover:underline" @click="editingNav = item.id">Ubah</button>
                                <button type="button" class="text-[11px] font-semibold text-[#A02E2E] hover:underline" @click="removeNav(item)">Hapus</button>
                            </template>
                        </li>
                    </ul>
                </div>
            </div>

            <form class="space-y-2 self-start border border-[#DCE3EC] bg-white p-4" @submit.prevent="addNav">
                <h3 class="m-0 text-sm font-bold text-[#102B55]">Tambah menu</h3>
                <input v-model="newNav.label" type="text" placeholder="Label" class="min-h-9 w-full border border-[#DCE3EC] px-2 text-xs focus:border-[#0759A5] focus:outline-none">
                <input v-model="newNav.url" type="text" placeholder="#berita" class="min-h-9 w-full border border-[#DCE3EC] px-2 text-xs focus:border-[#0759A5] focus:outline-none">
                <select v-model="newNav.group" class="min-h-9 w-full border border-[#DCE3EC] px-2 text-xs focus:border-[#0759A5] focus:outline-none">
                    <option value="main">Navigasi utama</option>
                    <option value="utility">Tautan utilitas</option>
                </select>
                <button type="submit" class="min-h-9 w-full bg-[#0759A5] px-3 text-xs font-semibold text-white hover:bg-[#102B55] disabled:opacity-60" :disabled="newNav.processing">Tambah</button>
            </form>
        </div>

        <div v-else class="grid gap-6 xl:grid-cols-[1.2fr_.8fr]">
            <div class="border border-[#DCE3EC] bg-white">
                <div class="border-b border-[#DCE3EC] px-4 py-3">
                    <h3 class="m-0 text-sm font-bold text-[#102B55]">Media sosial</h3>
                </div>
                <ul class="m-0 list-none divide-y divide-[#EDF1F5] p-0">
                    <li v-for="item in socialLinks" :key="item.id" class="flex items-center gap-2 px-4 py-2.5">
                        <template v-if="editingSocial === item.id">
                            <input v-model="item.label" type="text" class="min-h-8 w-24 border border-[#DCE3EC] px-2 text-xs focus:border-[#0759A5] focus:outline-none">
                            <input v-model="item.url" type="text" class="min-h-8 flex-1 border border-[#DCE3EC] px-2 text-xs focus:border-[#0759A5] focus:outline-none">
                            <label class="flex items-center gap-1 text-[10px] text-[#53647A]">
                                <input v-model="item.is_active" type="checkbox" class="rounded border-[#CBD7E4] text-[#0759A5] focus:ring-[#0759A5]">
                                Aktif
                            </label>
                            <button type="button" class="text-[11px] font-semibold text-[#0759A5] hover:underline" @click="saveSocial(item)">Simpan</button>
                            <button type="button" class="text-[11px] font-semibold text-[#53647A] hover:underline" @click="editingSocial = null">Batal</button>
                        </template>
                        <template v-else>
                            <div class="min-w-0 flex-1">
                                <p class="m-0 text-sm font-semibold text-[#102B55]">{{ item.label }} <span class="ml-1 text-[10px] uppercase text-[#718096]">{{ item.platform }}</span></p>
                                <p class="m-0 truncate text-[11px] text-[#718096]">{{ item.url }}</p>
                            </div>
                            <button type="button" class="text-[11px] font-semibold text-[#0759A5] hover:underline" @click="editingSocial = item.id">Ubah</button>
                            <button type="button" class="text-[11px] font-semibold text-[#A02E2E] hover:underline" @click="removeSocial(item)">Hapus</button>
                        </template>
                    </li>
                    <li v-if="! socialLinks.length" class="px-4 py-6 text-center text-xs text-[#718096]">Belum ada media sosial.</li>
                </ul>
            </div>

            <form class="space-y-2 self-start border border-[#DCE3EC] bg-white p-4" @submit.prevent="addSocial">
                <h3 class="m-0 text-sm font-bold text-[#102B55]">Tambah media sosial</h3>
                <select v-model="newSocial.platform" class="min-h-9 w-full border border-[#DCE3EC] px-2 text-xs focus:border-[#0759A5] focus:outline-none">
                    <option value="">Pilih platform</option>
                    <option value="youtube">YouTube</option>
                    <option value="instagram">Instagram</option>
                    <option value="tiktok">TikTok</option>
                    <option value="x">X</option>
                    <option value="facebook">Facebook</option>
                </select>
                <input v-model="newSocial.label" type="text" placeholder="Label" class="min-h-9 w-full border border-[#DCE3EC] px-2 text-xs focus:border-[#0759A5] focus:outline-none">
                <input v-model="newSocial.url" type="text" placeholder="https://" class="min-h-9 w-full border border-[#DCE3EC] px-2 text-xs focus:border-[#0759A5] focus:outline-none">
                <button type="submit" class="min-h-9 w-full bg-[#0759A5] px-3 text-xs font-semibold text-white hover:bg-[#102B55] disabled:opacity-60" :disabled="newSocial.processing">Tambah</button>
                <p class="m-0 text-[10px] leading-4 text-[#718096]">Ikon mengikuti platform yang dipilih.</p>
            </form>
        </div>
    </LandingPageShell>
</template>
