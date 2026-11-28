<script setup>
import { ref } from 'vue';
import Checkbox from '@/Components/Checkbox.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { loginContent } from '@/data/admin';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const content = loginContent;

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const showPassword = ref(false);

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Masuk · Panel Admin" />

    <div class="min-h-screen bg-[#F7F9FC] font-sans text-[#14243B] antialiased">
        <div class="mx-auto grid min-h-screen w-full max-w-[1328px] grid-cols-1 lg:grid-cols-[1.05fr_1fr]">
            <section class="relative hidden flex-col justify-between overflow-hidden bg-[#102B55] p-8 text-white lg:flex lg:p-12" aria-label="Identitas TVRI Kalimantan Barat">
                <img :src="content.visual.image" :alt="content.visual.imageAlt" class="absolute inset-0 h-full w-full object-cover opacity-30" />
                <img src="/images/hero-overlay.png" alt="" aria-hidden="true" class="pointer-events-none absolute inset-0 h-full w-full object-cover" />

                <div class="relative z-10">
                    <Link href="/" class="inline-flex items-center gap-3 bg-white px-3 py-2" aria-label="Kembali ke beranda TVRI Kalimantan Barat">
                        <img src="/images/TVRI.svg" alt="TVRI" class="block h-8 w-auto" />
                        <span class="border-l border-[#DCE3EC] pl-3 text-[11px] font-bold uppercase leading-tight text-[#102B55]">Kalimantan Barat</span>
                    </Link>

                    <p class="mb-2 mt-8 text-[11px] font-semibold uppercase tracking-[0.18em] text-[#9CC4EA]">{{ content.brandTagline }}</p>
                    <h2 class="m-0 max-w-[380px] text-[clamp(1.7rem,2.6vw,2.4rem)] font-bold leading-[1.15] tracking-tight">{{ content.brandName }}</h2>
                    <p class="mb-0 mt-3 max-w-[360px] text-sm leading-relaxed text-[#DCE9F7]">{{ content.eyebrow }} untuk pengelolaan konten, jadwal, dan layanan publik.</p>

                    <ul class="m-0 mt-8 max-w-[380px] list-none space-y-3 border-t border-white/20 p-0 pt-6">
                        <li v-for="highlight in content.highlights" :key="highlight.title" class="flex gap-3">
                            <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-[#12BCEB]" aria-hidden="true"></span>
                            <div>
                                <p class="m-0 text-sm font-semibold">{{ highlight.title }}</p>
                                <p class="m-0 mt-0.5 text-xs leading-5 text-[#C6D8EA]">{{ highlight.description }}</p>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="relative z-10 mt-10 flex items-center justify-between gap-4 border-t border-white/20 pt-4 text-[11px] text-[#B7CCE3]">
                    <span>{{ content.visual.caption }}</span>
                    <span class="uppercase tracking-wide">{{ content.brandTagline }}</span>
                </div>
            </section>

            <main class="flex flex-col justify-start px-5 py-8 sm:px-8 sm:py-10 lg:justify-center lg:px-12">
                <div class="mx-auto w-full max-w-[420px]">
                    <div class="mb-8 flex items-center justify-between gap-3 lg:hidden">
                        <Link href="/" class="flex items-center gap-2.5 text-[#102B55]" aria-label="Kembali ke beranda TVRI Kalimantan Barat">
                            <img src="/images/TVRI.svg" alt="TVRI" class="block h-7 w-auto" />
                            <span class="border-l border-[#DCE3EC] pl-2.5 text-[11px] font-bold uppercase leading-tight">Kalimantan Barat</span>
                        </Link>
                        <span class="border border-[#DCE3EC] px-2 py-1 text-[9px] font-semibold uppercase tracking-[0.14em] text-[#718096]">{{ content.eyebrow }}</span>
                    </div>

                    <p class="mb-2 text-[11px] font-semibold uppercase tracking-[0.16em] text-[#0759A5]">{{ content.eyebrow }}</p>
                    <h1 class="m-0 text-[clamp(1.7rem,3vw,2.1rem)] font-bold leading-tight tracking-tight text-[#102B55]">{{ content.heading }}</h1>
                    <p class="mb-0 mt-2 text-sm leading-relaxed text-[#53647A]">{{ content.description }}</p>

                    <div v-if="status" class="mt-5 border-l-2 border-[#16834A] bg-[#F1F8F4] px-3 py-2 text-xs font-medium text-[#116A3D]" role="status">
                        {{ status }}
                    </div>

                    <form class="mt-6 space-y-5" @submit.prevent="submit">
                        <div>
                            <label for="email" class="mb-1.5 block text-xs font-semibold text-[#102B55]">{{ content.emailLabel }}</label>
                            <input
                                id="email"
                                v-model="form.email"
                                type="email"
                                name="email"
                                required
                                autofocus
                                autocomplete="username"
                                :placeholder="content.emailPlaceholder"
                                class="block min-h-11 w-full rounded-md border border-[#DCE3EC] bg-white px-3 text-sm text-[#14243B] shadow-none transition-colors placeholder:text-[#A0AEC0] focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]"
                                :aria-invalid="!!form.errors.email"
                                :aria-describedby="form.errors.email ? 'email-error' : undefined"
                            />
                            <InputError id="email-error" class="mt-1.5" :message="form.errors.email" />
                        </div>

                        <div>
                            <label for="password" class="mb-1.5 block text-xs font-semibold text-[#102B55]">{{ content.passwordLabel }}</label>
                            <div class="relative">
                                <input
                                    id="password"
                                    v-model="form.password"
                                    :type="showPassword ? 'text' : 'password'"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    :placeholder="content.passwordPlaceholder"
                                    class="block min-h-11 w-full rounded-md border border-[#DCE3EC] bg-white px-3 pr-11 text-sm text-[#14243B] shadow-none transition-colors placeholder:text-[#A0AEC0] focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]"
                                    :aria-invalid="!!form.errors.password"
                                    :aria-describedby="form.errors.password ? 'password-error' : undefined"
                                />
                                <button
                                    type="button"
                                    class="absolute inset-y-0 right-0 flex w-11 items-center justify-center text-[#718096] transition-colors hover:text-[#102B55] focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-[#1473C9]"
                                    :aria-label="showPassword ? content.hidePassword : content.showPassword"
                                    :aria-pressed="showPassword"
                                    @click="showPassword = !showPassword"
                                >
                                    <svg v-if="!showPassword" viewBox="0 0 24 24" class="h-[18px] w-[18px] fill-none stroke-current" aria-hidden="true">
                                        <path d="M2.1 12.3a1 1 0 0 1 0-.7 10.8 10.8 0 0 1 19.8 0 1 1 0 0 1 0 .7 10.8 10.8 0 0 1-19.8 0" stroke-width="1.7" />
                                        <path d="M12 9a3 3 0 1 1 0 6 3 3 0 0 1 0-6z" stroke-width="1.7" />
                                    </svg>
                                    <svg v-else viewBox="0 0 24 24" class="h-[18px] w-[18px] fill-none stroke-current" aria-hidden="true">
                                        <path d="m15 18-.7-3.3M2 8a10.6 10.6 0 0 0 20 0M20 15l-1.7-2.1M4 15l1.7-2.1M9.9 9.9a3 3 0 1 0 4.2 4.2" stroke-linecap="round" stroke-width="1.7" />
                                    </svg>
                                </button>
                            </div>
                            <InputError id="password-error" class="mt-1.5" :message="form.errors.password" />
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <label class="flex min-h-11 cursor-pointer items-center gap-2.5">
                                <Checkbox name="remember" v-model:checked="form.remember" class="rounded border-[#CBD7E4] text-[#0759A5] shadow-none focus:ring-[#0759A5]" />
                                <span class="text-xs text-[#53647A]">{{ content.rememberLabel }}</span>
                            </label>

                            <Link
                                v-if="canResetPassword"
                                :href="route('password.request')"
                                class="text-xs font-semibold text-[#0759A5] hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1473C9]"
                            >
                                {{ content.forgotLabel }}
                            </Link>
                        </div>

                        <button
                            type="submit"
                            class="inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-md bg-[#0759A5] px-4 text-sm font-semibold text-white transition-colors hover:bg-[#102B55] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1473C9] disabled:cursor-not-allowed disabled:opacity-60"
                            :disabled="form.processing"
                        >
                            <span v-if="form.processing" class="h-4 w-4 animate-spin rounded-full border-2 border-white/40 border-r-white motion-reduce:animate-none" aria-hidden="true"></span>
                            {{ form.processing ? content.processingLabel : content.submitLabel }}
                            <span v-if="!form.processing" aria-hidden="true">→</span>
                        </button>
                    </form>

                    <p class="mb-0 mt-5 flex items-start gap-2 text-[11px] leading-5 text-[#718096]">
                        <svg viewBox="0 0 24 24" class="mt-0.5 h-4 w-4 shrink-0 fill-none stroke-current" aria-hidden="true">
                            <path d="M12 22a10 10 0 1 1 0-20 10 10 0 0 1 0 20zM12 16v-4M12 8h.01" stroke-linecap="round" stroke-width="1.7" />
                        </svg>
                        {{ content.supportNote }}
                    </p>

                    <div class="mt-7 flex items-center justify-between gap-3 border-t border-[#DCE3EC] pt-4">
                        <Link href="/" class="inline-flex min-h-10 items-center gap-1.5 text-xs font-semibold text-[#0759A5] hover:underline">
                            <span aria-hidden="true">←</span>
                            {{ content.backToSite }}
                        </Link>
                        <span class="text-[10px] text-[#A0AEC0]">{{ content.footerNote }}</span>
                    </div>
                </div>
            </main>
        </div>
    </div>
</template>
