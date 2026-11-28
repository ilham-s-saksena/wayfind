<script setup>
import { computed, reactive, ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import InternshipHeader from '@/Components/Internship/InternshipHeader.vue';
import SiteFooter from '@/Components/Landing/SiteFooter.vue';
import InternshipIcon from '@/Components/Internship/InternshipIcon.vue';

const props = defineProps({
    content: { type: Object, required: true },
    division: { type: Object, required: true },
    documents: { type: Array, default: () => [] },
});

const steps = [
    { key: 'personal', label: 'Data Diri' },
    { key: 'education', label: 'Pendidikan' },
    { key: 'internship', label: 'Rencana Magang' },
    { key: 'documents', label: 'Dokumen' },
    { key: 'review', label: 'Tinjau & Kirim' },
];

const currentStep = ref(0);

const form = useForm({
    full_name: '',
    email: '',
    phone_number: '',
    gender: '',
    date_of_birth: '',
    address: '',
    institution: '',
    education_level: '',
    major: '',
    semester: '',
    student_id_number: '',
    start_date: '',
    end_date: '',
    motivation: '',
    skills: '',
    photo: null,
    documents: {},
    consent: false,
});

const fileMeta = reactive({});
const photoMeta = reactive({ preview: '', name: '', error: '' });

const requiredDocs = computed(() => props.documents.filter((document) => document.required));
const optionalDocs = computed(() => props.documents.filter((document) => !document.required));

const canSubmit = computed(() => !form.processing);

const setFile = (key, event) => {
    const file = event.target.files?.[0] ?? null;
    form.documents = { ...form.documents, [key]: file };
    fileMeta[key] = file ? `${file.name} · ${(file.size / 1024 / 1024).toFixed(2)} MB` : '';
};

const setPhoto = (event) => {
    const file = event.target.files?.[0] ?? null;
    form.photo = file;

    if (photoMeta.preview) URL.revokeObjectURL(photoMeta.preview);

    photoMeta.preview = file ? URL.createObjectURL(file) : '';
    photoMeta.name = file ? `${file.name} · ${(file.size / 1024 / 1024).toFixed(2)} MB` : '';
};

const goTo = (index) => {
    currentStep.value = Math.max(0, Math.min(steps.length - 1, index));
};

const submit = () => {
    form.post(`/magang/${props.division.slug}/daftar`, {
        forceFormData: true,
        preserveScroll: true,
        onError: () => {
            // Jump to the earliest section containing an error.
            const keys = Object.keys(form.errors);
            const stepIndex = keys.some((key) => key.startsWith('documents') || key === 'photo') ? 3
                : keys.some((key) => ['start_date', 'end_date', 'motivation', 'skills'].includes(key)) ? 2
                    : keys.some((key) => key.startsWith('institution') || ['education_level', 'major', 'semester', 'student_id_number'].includes(key)) ? 1
                        : 0;
            goTo(stepIndex);
        },
    });
};

</script>

<template>
    <Head :title="`Daftar Magang · ${division.name}`" />

    <div class="min-h-screen bg-white font-sans text-[#14243B] antialiased">
        <InternshipHeader
            :brand="content.brand"
            :navigation="content.navigation"
            :utility-links="content.utilityLinks"
            :labels="content.headerLabels"
            active-href="/magang"
            :social-links="content.socialLinks"
        />

        <main>
            <section class="border-b border-[#DCE3EC] bg-[#F4F8FD]">
                <div class="mx-auto w-[calc(100%-2rem)] max-w-[1328px] py-6 md:py-8">
                    <nav aria-label="Breadcrumb" class="mb-4 text-xs text-[#718096]">
                        <ol class="m-0 flex list-none flex-wrap items-center gap-2 p-0">
                            <li><Link href="/" class="hover:text-[#0759A5]">Beranda</Link></li>
                            <li aria-hidden="true">/</li>
                            <li><Link href="/magang" class="hover:text-[#0759A5]">Program Magang</Link></li>
                            <li aria-hidden="true">/</li>
                            <li><span class="font-semibold text-[#102B55]" aria-current="page">Pendaftaran</span></li>
                        </ol>
                    </nav>

                    <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
                        <div class="max-w-[720px]">
                            <p class="mb-2 text-[11px] font-semibold uppercase tracking-[0.18em] text-[#0759A5]">{{ division.category }}</p>
                            <h1 class="m-0 text-[clamp(1.7rem,3.2vw,2.4rem)] font-bold leading-tight tracking-tight text-[#102B55]">Pendaftaran Magang — {{ division.name }}</h1>
                            <p class="mb-0 mt-3 max-w-[640px] text-sm leading-relaxed text-[#53647A] md:text-base">{{ division.summary }}</p>
                        </div>
                        <dl class="grid shrink-0 grid-cols-3 gap-x-5 gap-y-2 border-l-2 border-[#0759A5] pl-4 text-xs">
                            <div>
                                <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Kapasitas</dt>
                                <dd class="m-0 font-bold text-[#102B55]">{{ division.capacity }}</dd>
                            </div>
                            <div>
                                <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Terisi</dt>
                                <dd class="m-0 font-bold text-[#102B55]">{{ division.occupied }}</dd>
                            </div>
                            <div>
                                <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Tersedia</dt>
                                <dd class="m-0 font-bold" :class="division.available > 0 ? 'text-[#16834A]' : 'text-[#C43D3D]'">{{ division.available }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <div
                    class="mt-5 flex flex-col gap-3 border-l-2 px-4 py-3 sm:flex-row sm:items-start sm:justify-between"
                    :class="division.availability === 'full'
                        ? 'border-[#C43D3D] bg-[#FCF3F3]'
                        : division.availability === 'limited'
                            ? 'border-[#B7791F] bg-[#FCF7EC]'
                            : 'border-[#16834A] bg-[#F1F8F4]'"
                    role="status"
                >
                    <div class="min-w-0">
                        <p
                            class="m-0 text-xs font-bold uppercase tracking-wide"
                            :class="division.availability === 'full'
                                ? 'text-[#A02E2E]'
                                : division.availability === 'limited'
                                    ? 'text-[#8A5A12]'
                                    : 'text-[#116A3D]'"
                        >
                            Status kuota: {{ division.statusLabel }}
                        </p>
                        <p class="m-0 mt-1 text-xs leading-5 text-[#465A72]">
                            <template v-if="division.availability === 'full'">
                                Seluruh slot divisi ini sedang terisi. Anda tetap dapat mengirim pengajuan dan memilih tanggal mulai setelah slot diperkirakan tersedia.
                            </template>
                            <template v-else-if="division.availability === 'limited'">
                                Tersisa satu slot yang dapat diajukan saat ini.
                            </template>
                            <template v-else>
                                Tersedia {{ division.available }} slot yang dapat diajukan saat ini.
                            </template>
                        </p>
                    </div>

                    <p
                        v-if="division.nextAvailability"
                        class="m-0 shrink-0 text-xs font-semibold sm:text-right"
                        :class="division.availability === 'full' ? 'text-[#A02E2E]' : 'text-[#53647A]'"
                    >
                        Perkiraan slot berikutnya
                        <span class="block font-normal">{{ division.nextAvailability.label }} · {{ division.nextAvailability.slots }} slot</span>
                    </p>
                    <p v-else-if="division.availability === 'full'" class="m-0 shrink-0 text-xs text-[#718096] sm:text-right">
                        Belum ada jadwal lowongan mendatang
                    </p>
                </div>
            </section>

            <div class="mx-auto grid w-[calc(100%-2rem)] max-w-[1328px] gap-8 py-8 lg:grid-cols-[1fr_320px] lg:gap-10">
                <div class="min-w-0">
                    <ol class="m-0 mb-5 flex list-none flex-wrap gap-2 p-0" aria-label="Langkah pendaftaran">
                        <li v-for="(step, index) in steps" :key="step.key" class="flex-1">
                            <button
                                type="button"
                                class="flex w-full items-center gap-2 border-b-2 px-1 pb-2 text-left text-xs font-semibold transition-colors"
                                :class="index === currentStep ? 'border-[#0759A5] text-[#0759A5]' : index < currentStep ? 'border-[#16834A] text-[#116A3D]' : 'border-[#DCE3EC] text-[#718096]'"
                                :aria-current="index === currentStep ? 'step' : undefined"
                                @click="goTo(index)"
                            >
                                <span
                                    class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full text-[10px] font-bold"
                                    :class="index === currentStep ? 'bg-[#0759A5] text-white' : index < currentStep ? 'bg-[#16834A] text-white' : 'bg-[#EEF2F6] text-[#718096]'"
                                >{{ index + 1 }}</span>
                                <span class="hidden sm:inline">{{ step.label }}</span>
                            </button>
                        </li>
                    </ol>

                    <form class="space-y-6" novalidate @submit.prevent="submit">
                        <div v-if="form.errors.division" class="border-l-2 border-[#C43D3D] bg-[#FCF3F3] px-3 py-2 text-xs font-medium text-[#A02E2E]">
                            {{ form.errors.division }}
                        </div>

                        <section v-show="currentStep === 0" aria-labelledby="step-personal">
                            <h2 id="step-personal" class="m-0 flex items-center gap-2.5 text-lg font-bold text-[#102B55]">
                                <span class="h-5 w-1 rounded-sm bg-[#0759A5]" aria-hidden="true"></span>
                                Data Diri
                            </h2>
                            <p class="mb-0 mt-1 text-xs text-[#718096]">Isi sesuai dokumen resmi. Kolom bertanda * wajib diisi.</p>

                            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                                <label class="block sm:col-span-2">
                                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Nama lengkap *</span>
                                    <input v-model="form.full_name" type="text" required class="min-h-11 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]" autocomplete="name">
                                    <span v-if="form.errors.full_name" class="mt-1 block text-xs text-[#C43D3D]">{{ form.errors.full_name }}</span>
                                </label>

                                <label class="block">
                                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Email *</span>
                                    <input v-model="form.email" type="email" required class="min-h-11 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]" autocomplete="email">
                                    <span v-if="form.errors.email" class="mt-1 block text-xs text-[#C43D3D]">{{ form.errors.email }}</span>
                                </label>

                                <label class="block">
                                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Nomor WhatsApp *</span>
                                    <input v-model="form.phone_number" type="tel" required placeholder="08xxxxxxxxxx" class="min-h-11 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]" autocomplete="tel">
                                    <span v-if="form.errors.phone_number" class="mt-1 block text-xs text-[#C43D3D]">{{ form.errors.phone_number }}</span>
                                </label>

                                <label class="block">
                                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Jenis kelamin</span>
                                    <select v-model="form.gender" class="min-h-11 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                                        <option value="">Tidak disebutkan</option>
                                        <option value="laki-laki">Laki-laki</option>
                                        <option value="perempuan">Perempuan</option>
                                    </select>
                                </label>

                                <label class="block">
                                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Tanggal lahir</span>
                                    <input v-model="form.date_of_birth" type="date" class="min-h-11 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                                    <span v-if="form.errors.date_of_birth" class="mt-1 block text-xs text-[#C43D3D]">{{ form.errors.date_of_birth }}</span>
                                </label>

                                <label class="block sm:col-span-2">
                                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Alamat domisili *</span>
                                    <textarea v-model="form.address" rows="2" required class="w-full border border-[#DCE3EC] px-3 py-2 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]" />
                                    <span v-if="form.errors.address" class="mt-1 block text-xs text-[#C43D3D]">{{ form.errors.address }}</span>
                                </label>

                                <div class="sm:col-span-2">
                                    <p class="mb-1.5 block text-xs font-semibold text-[#102B55]">Foto profil (opsional)</p>
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden border border-[#DCE3EC] bg-[#F7F9FC]">
                                            <img v-if="photoMeta.preview" :src="photoMeta.preview" alt="" class="h-full w-full object-cover">
                                            <InternshipIcon v-else name="user" size="h-5 w-5 text-[#A0AEC0]" />
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <input type="file" accept="image/jpeg,image/png" class="block w-full text-xs text-[#53647A] file:mr-3 file:cursor-pointer file:border-0 file:bg-[#E8F1FB] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#0759A5]" @change="setPhoto">
                                            <p class="m-0 mt-1 text-[11px] text-[#718096]">JPG atau PNG, maksimal 2 MB. {{ photoMeta.name }}</p>
                                            <span v-if="form.errors.photo" class="mt-1 block text-xs text-[#C43D3D]">{{ form.errors.photo }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <section v-show="currentStep === 1" aria-labelledby="step-education">
                            <h2 id="step-education" class="m-0 flex items-center gap-2.5 text-lg font-bold text-[#102B55]">
                                <span class="h-5 w-1 rounded-sm bg-[#0759A5]" aria-hidden="true"></span>
                                Pendidikan
                            </h2>

                            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                                <label class="block sm:col-span-2">
                                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Institusi / kampus / sekolah *</span>
                                    <input v-model="form.institution" type="text" required class="min-h-11 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                                    <span v-if="form.errors.institution" class="mt-1 block text-xs text-[#C43D3D]">{{ form.errors.institution }}</span>
                                </label>

                                <label class="block">
                                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Jenjang *</span>
                                    <select v-model="form.education_level" required class="min-h-11 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                                        <option value="">Pilih jenjang</option>
                                        <option value="SMA/SMK">SMA/SMK</option>
                                        <option value="D3">D3</option>
                                        <option value="D4/S1">D4/S1</option>
                                        <option value="S2">S2</option>
                                    </select>
                                    <span v-if="form.errors.education_level" class="mt-1 block text-xs text-[#C43D3D]">{{ form.errors.education_level }}</span>
                                </label>

                                <label class="block">
                                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Jurusan / program studi *</span>
                                    <input v-model="form.major" type="text" required class="min-h-11 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                                    <span v-if="form.errors.major" class="mt-1 block text-xs text-[#C43D3D]">{{ form.errors.major }}</span>
                                </label>

                                <label class="block">
                                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Semester / kelas</span>
                                    <input v-model="form.semester" type="text" placeholder="Contoh: 6" class="min-h-11 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                                </label>

                                <label class="block">
                                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">NIM / NISN</span>
                                    <input v-model="form.student_id_number" type="text" class="min-h-11 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                                </label>
                            </div>
                        </section>

                        <section v-show="currentStep === 2" aria-labelledby="step-internship">
                            <h2 id="step-internship" class="m-0 flex items-center gap-2.5 text-lg font-bold text-[#102B55]">
                                <span class="h-5 w-1 rounded-sm bg-[#0759A5]" aria-hidden="true"></span>
                                Rencana Magang
                            </h2>
                            <p class="mb-0 mt-1 text-xs text-[#718096]">Durasi divisi ini: {{ division.duration }}.</p>

                            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                                <label class="block">
                                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Tanggal mulai *</span>
                                    <input v-model="form.start_date" type="date" required class="min-h-11 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                                    <span v-if="form.errors.start_date" class="mt-1 block text-xs text-[#C43D3D]">{{ form.errors.start_date }}</span>
                                </label>

                                <label class="block">
                                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Tanggal selesai *</span>
                                    <input v-model="form.end_date" type="date" required class="min-h-11 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                                    <span v-if="form.errors.end_date" class="mt-1 block text-xs text-[#C43D3D]">{{ form.errors.end_date }}</span>
                                </label>

                                <label class="block sm:col-span-2">
                                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Motivasi *</span>
                                    <textarea v-model="form.motivation" rows="5" required class="w-full border border-[#DCE3EC] px-3 py-2 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]" placeholder="Jelaskan alasan dan tujuan Anda mengajukan magang di divisi ini." />
                                    <span class="mt-1 flex items-center justify-between text-[11px] text-[#718096]">
                                        <span>Minimal 40 karakter.</span>
                                        <span>{{ form.motivation.length }} karakter</span>
                                    </span>
                                    <span v-if="form.errors.motivation" class="mt-1 block text-xs text-[#C43D3D]">{{ form.errors.motivation }}</span>
                                </label>

                                <label class="block sm:col-span-2">
                                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Keterampilan relevan</span>
                                    <textarea v-model="form.skills" rows="3" class="w-full border border-[#DCE3EC] px-3 py-2 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]" placeholder="Contoh: pengoperasian kamera, desain grafis, penulisan berita." />
                                </label>
                            </div>
                        </section>

                        <section v-show="currentStep === 3" aria-labelledby="step-documents">
                            <h2 id="step-documents" class="m-0 flex items-center gap-2.5 text-lg font-bold text-[#102B55]">
                                <span class="h-5 w-1 rounded-sm bg-[#0759A5]" aria-hidden="true"></span>
                                Dokumen Pendukung
                            </h2>
                            <p class="mb-0 mt-1 text-xs text-[#718096]">Format PDF, JPG, atau PNG. Maksimal 5 MB per dokumen. Dokumen bertanda * wajib diunggah.</p>

                            <span v-if="form.errors.documents" class="mt-2 block border-l-2 border-[#C43D3D] bg-[#FCF3F3] px-3 py-2 text-xs font-medium text-[#A02E2E]">{{ form.errors.documents }}</span>

                            <div class="mt-4 space-y-3">
                                <div v-for="document in requiredDocs" :key="document.key" class="border border-[#DCE3EC] bg-white p-3">
                                    <div class="flex flex-wrap items-baseline justify-between gap-2">
                                        <p class="m-0 text-sm font-semibold text-[#102B55]">{{ document.label }} <span class="text-[#C43D3D]">*</span></p>
                                        <span class="border border-[#B7791F]/35 bg-[#FCF7EC] px-1.5 py-0.5 text-[9px] font-semibold uppercase tracking-wide text-[#8A5A12]">Wajib</span>
                                    </div>
                                    <p v-if="document.description" class="m-0 mt-0.5 text-[11px] leading-4 text-[#718096]">{{ document.description }}</p>
                                    <input type="file" accept="application/pdf,image/jpeg,image/png" class="mt-2 block w-full text-xs text-[#53647A] file:mr-3 file:cursor-pointer file:border-0 file:bg-[#E8F1FB] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#0759A5]" @change="setFile(document.key, $event)">
                                    <p v-if="fileMeta[document.key]" class="m-0 mt-1 text-[11px] text-[#16834A]">{{ fileMeta[document.key] }}</p>
                                    <span v-if="form.errors[`documents.${document.key}`]" class="mt-1 block text-xs text-[#C43D3D]">{{ form.errors[`documents.${document.key}`] }}</span>
                                </div>

                                <div v-for="document in optionalDocs" :key="document.key" class="border border-[#DCE3EC] bg-[#FBFCFE] p-3">
                                    <div class="flex flex-wrap items-baseline justify-between gap-2">
                                        <p class="m-0 text-sm font-semibold text-[#102B55]">{{ document.label }}</p>
                                        <span class="border border-[#DCE3EC] bg-white px-1.5 py-0.5 text-[9px] font-semibold uppercase tracking-wide text-[#718096]">Opsional</span>
                                    </div>
                                    <p v-if="document.description" class="m-0 mt-0.5 text-[11px] leading-4 text-[#718096]">{{ document.description }}</p>
                                    <input type="file" accept="application/pdf,image/jpeg,image/png" class="mt-2 block w-full text-xs text-[#53647A] file:mr-3 file:cursor-pointer file:border-0 file:bg-[#E8F1FB] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#0759A5]" @change="setFile(document.key, $event)">
                                    <p v-if="fileMeta[document.key]" class="m-0 mt-1 text-[11px] text-[#16834A]">{{ fileMeta[document.key] }}</p>
                                </div>
                            </div>
                        </section>

                        <section v-show="currentStep === 4" aria-labelledby="step-review">
                            <h2 id="step-review" class="m-0 flex items-center gap-2.5 text-lg font-bold text-[#102B55]">
                                <span class="h-5 w-1 rounded-sm bg-[#0759A5]" aria-hidden="true"></span>
                                Tinjau & Kirim
                            </h2>

                            <dl class="mt-4 grid gap-x-6 gap-y-3 border border-[#DCE3EC] bg-[#FBFCFE] p-4 sm:grid-cols-2">
                                <div>
                                    <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Divisi</dt>
                                    <dd class="m-0 text-sm font-semibold text-[#102B55]">{{ division.name }}</dd>
                                </div>
                                <div>
                                    <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Nama</dt>
                                    <dd class="m-0 text-sm font-semibold text-[#102B55]">{{ form.full_name || '—' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Email</dt>
                                    <dd class="m-0 text-sm text-[#465A72]">{{ form.email || '—' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-[10px] uppercase tracking-widest text-[#718096]">WhatsApp</dt>
                                    <dd class="m-0 text-sm text-[#465A72]">{{ form.phone_number || '—' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Institusi</dt>
                                    <dd class="m-0 text-sm text-[#465A72]">{{ form.institution || '—' }} · {{ form.education_level }}</dd>
                                </div>
                                <div>
                                    <dt class="text-[10px] uppercase tracking-widest text-[#718096]">Periode</dt>
                                    <dd class="m-0 text-sm text-[#465A72]">{{ form.start_date || '—' }} → {{ form.end_date || '—' }}</dd>
                                </div>
                            </dl>

                            <label class="mt-4 flex items-start gap-2.5 border border-[#DCE3EC] bg-white p-3">
                                <input v-model="form.consent" type="checkbox" class="mt-0.5 rounded border-[#CBD7E4] text-[#0759A5] focus:ring-[#0759A5]">
                                <span class="text-xs leading-5 text-[#465A72]">
                                    Saya menyatakan seluruh data dan dokumen yang saya kirimkan benar dan dapat dipertanggungjawabkan. Saya memahami bahwa pengajuan ini belum otomatis diterima dan akan ditinjau oleh koordinator magang.
                                </span>
                            </label>
                            <span v-if="form.errors.consent" class="mt-1 block text-xs text-[#C43D3D]">{{ form.errors.consent }}</span>

                            <p class="m-0 mt-4 border-l-2 border-[#1769AA] bg-[#EEF5FB] px-3 py-2.5 text-xs leading-5 text-[#1769AA]">
                                Setelah pengajuan dikirim, Anda cukup menunggu keputusan dari TVRI Kalimantan Barat. Informasi selanjutnya akan disampaikan melalui email atau WhatsApp, jadi mohon periksa email Anda secara berkala.
                            </p>
                        </section>

                        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#DCE3EC] pt-4">
                            <button
                                v-if="currentStep > 0"
                                type="button"
                                class="inline-flex min-h-11 items-center gap-2 border border-[#CBD7E4] bg-white px-4 text-sm font-semibold text-[#0759A5] hover:bg-[#F4F8FD]"
                                @click="goTo(currentStep - 1)"
                            >
                                <span aria-hidden="true">←</span> Sebelumnya
                            </button>
                            <span v-else></span>

                            <div class="flex items-center gap-2">
                                <button
                                    v-if="currentStep < steps.length - 1"
                                    type="button"
                                    class="inline-flex min-h-11 items-center gap-2 bg-[#0759A5] px-5 text-sm font-semibold text-white hover:bg-[#102B55]"
                                    @click="goTo(currentStep + 1)"
                                >
                                    Lanjut <span aria-hidden="true">→</span>
                                </button>
                                <button
                                    v-else
                                    type="submit"
                                    class="inline-flex min-h-12 items-center gap-2 bg-[#0759A5] px-5 text-sm font-semibold text-white hover:bg-[#102B55] disabled:cursor-not-allowed disabled:opacity-60"
                                    :disabled="!canSubmit || !form.consent"
                                >
                                    <span v-if="form.processing" class="h-4 w-4 animate-spin rounded-full border-2 border-white/40 border-r-white motion-reduce:animate-none" aria-hidden="true"></span>
                                    {{ form.processing ? 'Mengirim…' : 'Kirim pengajuan' }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <aside class="min-w-0">
                    <div class="border border-[#DCE3EC] bg-white">
                        <div class="border-b border-[#DCE3EC] bg-[#F7F9FC] px-4 py-3">
                            <h2 class="m-0 text-sm font-bold uppercase tracking-wide text-[#102B55]">Tentang divisi</h2>
                        </div>
                        <div class="p-4">
                            <p class="m-0 text-sm leading-relaxed text-[#53647A]">{{ division.description }}</p>
                            <dl class="mb-0 mt-3 grid gap-2 border-t border-[#EDF1F5] pt-3 text-xs">
                                <div class="flex justify-between gap-3">
                                    <dt class="text-[#718096]">Durasi</dt>
                                    <dd class="m-0 font-semibold text-[#102B55]">{{ division.duration }}</dd>
                                </div>
                                <div class="flex justify-between gap-3">
                                    <dt class="text-[#718096]">Status</dt>
                                    <dd class="m-0 font-semibold text-[#102B55]">{{ division.statusLabel }}</dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <div class="mt-4 border border-[#DCE3EC] bg-[#F7F9FC] p-4">
                        <h2 class="m-0 text-sm font-bold text-[#102B55]">Persyaratan divisi</h2>
                        <ul class="mb-0 mt-3 grid list-none gap-2 p-0">
                            <li v-for="requirement in division.requirements" :key="requirement" class="flex gap-2 text-xs leading-5 text-[#465A72]">
                                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-[#0759A5]" aria-hidden="true"></span>
                                <span>{{ requirement }}</span>
                            </li>
                        </ul>
                    </div>

                    <p class="m-0 mt-4 border-l-2 border-[#B7791F] bg-[#FCF7EC] px-4 py-3 text-[11px] leading-5 text-[#7A5310]">
                        Data pribadi dan dokumen Anda hanya digunakan untuk proses seleksi magang dan tidak dipublikasikan.
                    </p>
                </aside>
            </div>
        </main>

        <SiteFooter
            :brand="content.brand"
            :navigation="content.navigation"
            :utility-links="content.utilityLinks"
            :footer="content.footer"
            :labels="content.footerLabels"
            :social-links="content.socialLinks"
        />
    </div>
</template>
