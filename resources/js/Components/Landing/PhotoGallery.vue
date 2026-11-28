<script setup>
defineProps({ gallery: { type: Object, required: true }, labels: { type: Object, required: true } });
</script>

<template>
    <section id="galeri" aria-labelledby="gallery-title" class="border-t border-[#EDF1F5] py-8">
        <div class="mx-auto w-[calc(100%-2rem)] max-w-[1328px]">
            <div class="mb-4 flex items-center justify-between gap-4">
                <h2 id="gallery-title" class="m-0 flex items-center gap-3 text-lg font-bold text-[#102B55] md:text-xl">
                    <span class="h-6 w-1 rounded-sm bg-[#0759A5]" aria-hidden="true"></span>
                    {{ gallery.title }}
                </h2>
                <a :href="gallery.moreHref" class="whitespace-nowrap text-xs font-semibold text-[#0759A5] hover:underline">{{ gallery.moreLabel }} <span aria-hidden="true">→</span></a>
            </div>

            <div v-if="gallery.items.length" class="grid grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-5">
                <figure v-for="image in gallery.items" :key="image.id" class="m-0">
                    <img
                        :src="image.image || image.fallbackImage"
                        :alt="image.alt"
                        class="aspect-[4/3] w-full object-cover"
                        @error="$event.target.src = image.fallbackImage"
                    />
                    <figcaption class="mt-2 text-xs leading-4 text-[#53647A]">{{ image.caption }}</figcaption>
                </figure>
            </div>

            <div v-else class="grid grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-5">
                <div v-for="slot in 5" :key="slot" class="flex aspect-[4/3] items-end bg-[#EEF2F6] p-3 text-xs text-[#718096]">{{ labels.galleryPlaceholder }}</div>
            </div>
        </div>
    </section>
</template>
