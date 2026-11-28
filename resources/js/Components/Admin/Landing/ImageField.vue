<script setup>
import { computed, ref, watch } from 'vue';
import AdminIcon from '@/Components/Admin/AdminIcon.vue';

const props = defineProps({
    modelValue: { type: [File, Object, null], default: null },
    currentPath: { type: String, default: '' },
    label: { type: String, required: true },
    hint: { type: String, default: 'JPG, PNG, atau WebP. Maksimal 4 MB.' },
    accept: { type: String, default: 'image/png,image/jpeg,image/webp' },
    error: { type: String, default: '' },
    aspect: { type: String, default: 'aspect-[16/9]' },
});

const emit = defineEmits(['update:modelValue', 'remove']);

const input = ref(null);
const preview = ref('');
const removeRequested = ref(false);

const hasPreview = computed(() => Boolean(preview.value || (props.currentPath && !removeRequested.value)));

const displayPath = computed(() => preview.value || props.currentPath);

const onSelect = (event) => {
    const file = event.target.files?.[0] ?? null;
    removeRequested.value = false;

    if (preview.value) {
        URL.revokeObjectURL(preview.value);
        preview.value = '';
    }

    if (file) {
        preview.value = URL.createObjectURL(file);
    }

    emit('update:modelValue', file);
};

const clear = () => {
    if (preview.value) {
        URL.revokeObjectURL(preview.value);
        preview.value = '';
    }

    removeRequested.value = true;
    emit('update:modelValue', null);

    if (input.value) {
        input.value.value = '';
    }
};

watch(
    () => props.currentPath,
    () => {
        removeRequested.value = false;
    },
);
</script>

<template>
    <div>
        <p class="mb-1.5 block text-xs font-semibold text-[#102B55]">{{ label }}</p>

        <div class="flex flex-col gap-3 sm:flex-row">
            <div
                class="flex w-full shrink-0 items-center justify-center overflow-hidden border border-[#DCE3EC] bg-[#F7F9FC] sm:w-40"
                :class="aspect"
            >
                <img v-if="hasPreview" :src="displayPath" alt="" class="h-full w-full" :class="aspect === 'aspect-square' ? 'object-contain p-2' : 'object-cover'" />
                <span v-else class="flex flex-col items-center gap-1 px-2 text-[10px] text-[#A0AEC0]">
                    <AdminIcon name="image" size="h-5 w-5" />
                    Belum ada gambar
                </span>
            </div>

            <div class="min-w-0 flex-1">
                <input
                    ref="input"
                    type="file"
                    :accept="accept"
                    class="block w-full cursor-pointer border border-[#DCE3EC] bg-white px-3 py-2 text-xs text-[#53647A] file:mr-3 file:cursor-pointer file:border-0 file:bg-[#E8F1FB] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#0759A5] hover:file:bg-[#DCE9F7] focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]"
                    @change="onSelect"
                />
                <p class="mb-0 mt-1.5 text-[11px] leading-4 text-[#718096]">{{ hint }}</p>

                <button
                    v-if="currentPath || preview"
                    type="button"
                    class="mt-2 inline-flex min-h-8 items-center gap-1.5 border border-[#EBC4C4] bg-[#FCF3F3] px-2.5 text-[11px] font-semibold text-[#A02E2E] transition-colors hover:bg-[#F9E7E7] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#C43D3D]"
                    @click="clear"
                >
                    <AdminIcon name="close" size="h-3 w-3" />
                    Hapus gambar
                </button>
            </div>
        </div>

        <p v-if="error" class="mb-0 mt-1.5 text-xs font-medium text-[#C43D3D]">{{ error }}</p>
    </div>
</template>
