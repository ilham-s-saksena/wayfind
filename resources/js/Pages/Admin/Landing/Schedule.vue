<script setup>
import { reactive, ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import LandingPageShell from '@/Components/Admin/Landing/LandingPageShell.vue';
import AdminIcon from '@/Components/Admin/AdminIcon.vue';

const props = defineProps({
    days: { type: Array, default: () => [] },
    section: { type: Object, default: null },
});

const expanded = ref(props.days[0]?.id ?? null);
const newDay = ref('');
const itemForms = reactive({});
const editingItem = ref(null);
const editingDay = ref(null);
const sectionOpen = ref(false);

const sectionForm = useForm({
    title: props.section?.title ?? '',
    more_label: props.section?.more_label ?? '',
    more_href: props.section?.more_href ?? '',
    timezone: props.section?.meta?.timezone ?? '',
    note: props.section?.meta?.note ?? '',
    is_active: props.section?.is_active ?? true,
});

const itemFormFor = (dayId) => {
    if (! itemForms[dayId]) {
        itemForms[dayId] = useForm({ time: '06:00', title: '' });
    }

    return itemForms[dayId];
};

const addDay = () => {
    if (! newDay.value.trim()) return;

    router.post('/admin/landing/schedule/days', { label: newDay.value, is_active: true }, {
        preserveScroll: true,
        onSuccess: () => { newDay.value = ''; },
    });
};

const saveDayLabel = (day) => {
    router.put(`/admin/landing/schedule/days/${day.id}`, { label: day.label, is_active: day.is_active }, { preserveScroll: true, onSuccess: () => { editingDay.value = null; } });
};

const removeDay = (day) => {
    if (! confirm(`Hapus hari "${day.label}" beserta acaranya?`)) return;

    router.delete(`/admin/landing/schedule/days/${day.id}`, { preserveScroll: true });
};

const addItem = (day) => {
    itemFormFor(day.id).post(`/admin/landing/schedule/days/${day.id}/items`, {
        preserveScroll: true,
        onSuccess: () => itemForms[day.id].reset('title'),
    });
};

const startEditItem = (item) => {
    editingItem.value = item;
};

const saveItem = (item) => {
    router.put(`/admin/landing/schedule/items/${item.id}`, { time: item.time, title: item.title }, { preserveScroll: true, onSuccess: () => { editingItem.value = null; } });
};

const removeItem = (item) => {
    router.delete(`/admin/landing/schedule/items/${item.id}`, { preserveScroll: true });
};

const saveSection = () => {
    sectionForm.put('/admin/landing/sections/schedule', {
        preserveScroll: true,
        onSuccess: () => { sectionOpen.value = false; },
    });
};

const toggleDay = (id) => {
    expanded.value = expanded.value === id ? null : id;
};
</script>

<template>
    <LandingPageShell title="Jadwal Siaran" description="Kelola hari dan daftar acara pada bagian jadwal siaran beranda.">
        <div class="space-y-4">
            <div class="border border-[#DCE3EC] bg-white">
                <button
                    type="button"
                    class="flex min-h-12 w-full items-center justify-between gap-3 px-4 text-left"
                    :aria-expanded="sectionOpen"
                    @click="sectionOpen = !sectionOpen"
                >
                    <span>
                        <span class="block text-sm font-bold text-[#102B55]">Pengaturan bagian</span>
                        <span class="block text-xs text-[#718096]">{{ section?.title ?? 'Jadwal Siaran' }}</span>
                    </span>
                    <AdminIcon name="chevronDown" size="h-4 w-4 text-[#718096]" :class="sectionOpen ? 'rotate-180' : ''" />
                </button>

                <form v-if="sectionOpen" class="grid gap-3 border-t border-[#DCE3EC] p-4 sm:grid-cols-2" @submit.prevent="saveSection">
                    <label class="block">
                        <span class="mb-1 block text-xs font-semibold text-[#102B55]">Judul</span>
                        <input v-model="sectionForm.title" type="text" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                    </label>
                    <label class="block">
                        <span class="mb-1 block text-xs font-semibold text-[#102B55]">Label tautan</span>
                        <input v-model="sectionForm.more_label" type="text" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                    </label>
                    <label class="block">
                        <span class="mb-1 block text-xs font-semibold text-[#102B55]">Zona waktu</span>
                        <input v-model="sectionForm.timezone" type="text" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                    </label>
                    <label class="block">
                        <span class="mb-1 block text-xs font-semibold text-[#102B55]">Catatan</span>
                        <input v-model="sectionForm.note" type="text" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                    </label>
                    <div class="flex items-center justify-between gap-2 sm:col-span-2">
                        <label class="flex items-center gap-2 text-xs text-[#53647A]">
                            <input v-model="sectionForm.is_active" type="checkbox" class="rounded border-[#CBD7E4] text-[#0759A5] focus:ring-[#0759A5]">
                            Tampilkan bagian ini
                        </label>
                        <button type="submit" class="min-h-9 bg-[#0759A5] px-3 text-xs font-semibold text-white hover:bg-[#102B55]" :disabled="sectionForm.processing">Simpan</button>
                    </div>
                </form>
            </div>

            <div class="flex flex-wrap items-end gap-2 border border-[#DCE3EC] bg-white p-4">
                <label class="block min-w-[200px] flex-1">
                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Tambah hari</span>
                    <input v-model="newDay" type="text" placeholder="Contoh: H+2" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]" @keyup.enter="addDay">
                </label>
                <button type="button" class="min-h-10 bg-[#0759A5] px-4 text-sm font-semibold text-white hover:bg-[#102B55]" @click="addDay">Tambah hari</button>
            </div>

            <div v-for="day in days" :key="day.id" class="border border-[#DCE3EC] bg-white">
                <div class="flex items-center justify-between gap-3 px-4 py-3">
                    <button type="button" class="flex min-w-0 flex-1 items-center gap-2 text-left" :aria-expanded="expanded === day.id" @click="toggleDay(day.id)">
                        <AdminIcon name="chevronDown" size="h-4 w-4 shrink-0 text-[#718096]" :class="expanded === day.id ? 'rotate-180' : ''" />
                        <span class="truncate text-sm font-bold text-[#102B55]">{{ day.label }}</span>
                        <span class="shrink-0 text-[11px] text-[#718096]">{{ day.items.length }} acara</span>
                        <span v-if="! day.is_active" class="shrink-0 border border-[#DCE3EC] bg-[#EEF2F6] px-1.5 py-0.5 text-[9px] font-semibold uppercase text-[#718096]">Nonaktif</span>
                    </button>
                    <div class="flex shrink-0 items-center gap-1">
                        <button type="button" class="min-h-8 px-2 text-[11px] font-semibold text-[#0759A5] hover:underline" @click="editingDay = editingDay === day.id ? null : day.id">Ubah</button>
                        <button type="button" class="min-h-8 px-2 text-[11px] font-semibold text-[#A02E2E] hover:underline" @click="removeDay(day)">Hapus</button>
                    </div>
                </div>

                <div v-if="editingDay === day.id" class="border-t border-[#EDF1F5] bg-[#FBFCFE] px-4 py-3">
                    <div class="flex flex-wrap items-end gap-2">
                        <label class="block min-w-[160px] flex-1">
                            <span class="mb-1 block text-[11px] font-semibold text-[#102B55]">Label hari</span>
                            <input v-model="day.label" type="text" class="min-h-9 w-full border border-[#DCE3EC] px-2 text-sm focus:border-[#0759A5] focus:outline-none">
                        </label>
                        <label class="flex items-center gap-2 pb-2 text-xs text-[#53647A]">
                            <input v-model="day.is_active" type="checkbox" class="rounded border-[#CBD7E4] text-[#0759A5] focus:ring-[#0759A5]">
                            Aktif
                        </label>
                        <button type="button" class="mb-0.5 min-h-9 bg-[#0759A5] px-3 text-xs font-semibold text-white hover:bg-[#102B55]" @click="saveDayLabel(day)">Simpan</button>
                    </div>
                </div>

                <div v-if="expanded === day.id" class="border-t border-[#EDF1F5] px-4 py-3">
                    <ul class="m-0 list-none divide-y divide-[#EDF1F5] p-0">
                        <li v-for="item in day.items" :key="item.id" class="flex items-center gap-3 py-2">
                            <template v-if="editingItem === item.id">
                                <input v-model="item.time" type="time" class="min-h-8 w-28 border border-[#DCE3EC] px-2 text-xs focus:border-[#0759A5] focus:outline-none">
                                <input v-model="item.title" type="text" class="min-h-8 flex-1 border border-[#DCE3EC] px-2 text-xs focus:border-[#0759A5] focus:outline-none">
                                <button type="button" class="text-[11px] font-semibold text-[#0759A5] hover:underline" @click="saveItem(item)">Simpan</button>
                                <button type="button" class="text-[11px] font-semibold text-[#53647A] hover:underline" @click="editingItem = null">Batal</button>
                            </template>
                            <template v-else>
                                <span class="w-14 shrink-0 text-xs font-bold tabular-nums text-[#0759A5]">{{ item.time }}</span>
                                <span class="min-w-0 flex-1 truncate text-sm text-[#31445D]">{{ item.title }}</span>
                                <button type="button" class="shrink-0 text-[11px] font-semibold text-[#0759A5] hover:underline" @click="startEditItem(item.id)">Ubah</button>
                                <button type="button" class="shrink-0 text-[11px] font-semibold text-[#A02E2E] hover:underline" @click="removeItem(item)">Hapus</button>
                            </template>
                        </li>
                        <li v-if="! day.items.length" class="py-3 text-xs text-[#718096]">Belum ada acara.</li>
                    </ul>

                    <form class="mt-3 flex flex-wrap items-end gap-2 border-t border-[#EDF1F5] pt-3" @submit.prevent="addItem(day)">
                        <label class="block w-28">
                            <span class="mb-1 block text-[11px] font-semibold text-[#102B55]">Jam</span>
                            <input v-model="itemFormFor(day.id).time" type="time" class="min-h-9 w-full border border-[#DCE3EC] px-2 text-xs focus:border-[#0759A5] focus:outline-none">
                        </label>
                        <label class="block min-w-[160px] flex-1">
                            <span class="mb-1 block text-[11px] font-semibold text-[#102B55]">Acara</span>
                            <input v-model="itemFormFor(day.id).title" type="text" class="min-h-9 w-full border border-[#DCE3EC] px-2 text-xs focus:border-[#0759A5] focus:outline-none">
                        </label>
                        <button type="submit" class="min-h-9 bg-[#0759A5] px-3 text-xs font-semibold text-white hover:bg-[#102B55]">Tambah acara</button>
                    </form>
                </div>
            </div>

            <p v-if="! days.length" class="m-0 border border-dashed border-[#CBD7E4] bg-[#FAFBFD] px-4 py-8 text-center text-sm text-[#718096]">
                Belum ada hari jadwal. Tambahkan hari terlebih dahulu.
            </p>
        </div>
    </LandingPageShell>
</template>
