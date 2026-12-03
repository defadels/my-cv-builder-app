<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, ref, toRaw, watch } from 'vue';
import { update } from '@/actions/App/Http/Controllers/ResumeController';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import ResumePreview from '@/components/resume/ResumePreview.vue';
import { dashboard } from '@/routes';
import type {
    ResumeData,
    ResumeEducation,
    ResumeExperience,
    ResumeFormData,
    ResumeListItem,
    ResumeOrganization,
} from '@/types/resume';

const props = defineProps<{
    resume: ResumeData;
    photoUrl: string | null;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Editor CV',
                href: dashboard(),
            },
        ],
    },
});

const form = useForm<ResumeFormData>({
    resume: structuredClone(toRaw(props.resume)),
    photo: null,
    remove_photo: false,
});
const templateForm = computed(() => form);

const activeView = ref<'editor' | 'preview'>('editor');
const localPhotoUrl = ref<string | null>(null);
const photoPreviewUrl = computed(
    () => localPhotoUrl.value ?? (form.remove_photo ? null : props.photoUrl),
);
const errorMessages = computed(() =>
    Object.values(form.errors).filter((message): message is string =>
        Boolean(message),
    ),
);

watch(
    () => form.photo,
    (photo) => {
        if (localPhotoUrl.value) {
            URL.revokeObjectURL(localPhotoUrl.value);
        }

        localPhotoUrl.value = photo ? URL.createObjectURL(photo) : null;
    },
);

onBeforeUnmount(() => {
    if (localPhotoUrl.value) {
        URL.revokeObjectURL(localPhotoUrl.value);
    }
});

function errorFor(field: string): string | undefined {
    return (form.errors as Record<string, string | undefined>)[field];
}

function selectPhoto(event: Event): void {
    const input = event.target as HTMLInputElement;

    form.photo = input.files?.[0] ?? null;
    form.remove_photo = false;
}

function removePhoto(): void {
    form.photo = null;
    form.remove_photo = props.photoUrl !== null;
}

function addExperience(): void {
    const experience: ResumeExperience = {
        company: '',
        location: '',
        start: '',
        end: '',
        position: '',
        description: '',
        bullets: '',
    };

    form.resume.experiences.push(experience);
}

function addEducation(): void {
    const education: ResumeEducation = {
        institution: '',
        location: '',
        start: '',
        end: '',
        degree: '',
        score: '',
        activities: '',
    };

    form.resume.education.push(education);
}

function addOrganization(): void {
    const organization: ResumeOrganization = {
        name: '',
        location: '',
        start: '',
        end: '',
        position: '',
        description: '',
        bullets: '',
    };

    form.resume.organizations.push(organization);
}

function addListItem(target: 'skills' | 'additional'): void {
    const item: ResumeListItem = {
        category: '',
        year: '',
        details: '',
    };

    form.resume[target].push(item);
}

function save(): void {
    form.post(update.url(), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            form.photo = null;
            form.remove_photo = false;
            form.defaults();
        },
    });
}

function exportPdf(): void {
    window.print();
}
</script>

<template>
    <Head title="Pembuat CV" />

    <div class="resume-page-shell flex flex-col gap-5 p-4 md:gap-7 md:p-7">
        <header
            class="resume-ui flex flex-col justify-between gap-4 xl:flex-row xl:items-end"
        >
            <div class="min-w-0">
                <p
                    class="text-sm font-medium text-neutral-600 dark:text-neutral-300"
                >
                    Pembuat CV
                </p>
                <h1
                    class="mt-1 text-2xl font-semibold tracking-tight text-foreground md:text-3xl"
                >
                    Susun CV kamu
                </h1>
                <p
                    class="mt-2 max-w-2xl text-sm leading-6 text-neutral-700 dark:text-neutral-300"
                >
                    Isi bagian yang kamu perlukan. Pratinjau diperbarui saat
                    kamu mengetik.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <p
                    role="status"
                    aria-live="polite"
                    class="min-h-6 text-sm text-neutral-700 dark:text-neutral-300"
                >
                    <span v-if="templateForm.processing"
                        >Menyimpan perubahan...</span
                    >
                    <span v-else-if="templateForm.recentlySuccessful"
                        >Perubahan tersimpan.</span
                    >
                    <span v-else-if="templateForm.isDirty"
                        >Ada perubahan yang belum disimpan.</span
                    >
                    <span v-else>Semua perubahan tersimpan.</span>
                </p>
                <Button
                    type="button"
                    variant="outline"
                    class="min-h-11 cursor-pointer px-4 focus-visible:ring-2 focus-visible:ring-blue-700"
                    @click="exportPdf"
                >
                    Simpan sebagai PDF
                </Button>
                <Button
                    type="button"
                    class="min-h-11 cursor-pointer bg-blue-700 px-4 text-white hover:bg-blue-800 focus-visible:ring-2 focus-visible:ring-blue-700 dark:bg-blue-500 dark:hover:bg-blue-400"
                    :disabled="templateForm.processing"
                    @click="save"
                >
                    {{
                        templateForm.processing
                            ? 'Menyimpan...'
                            : 'Simpan perubahan'
                    }}
                </Button>
            </div>
        </header>

        <div
            class="resume-ui grid grid-cols-2 gap-2 xl:hidden"
            role="tablist"
            aria-label="Pilih tampilan"
        >
            <button
                type="button"
                role="tab"
                :aria-selected="activeView === 'editor'"
                class="min-h-11 cursor-pointer border-b-2 px-3 text-sm font-medium focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700"
                :class="
                    activeView === 'editor'
                        ? 'border-blue-700 text-foreground'
                        : 'border-transparent text-neutral-600 dark:text-neutral-300'
                "
                @click="activeView = 'editor'"
            >
                Edit CV
            </button>
            <button
                type="button"
                role="tab"
                :aria-selected="activeView === 'preview'"
                class="min-h-11 cursor-pointer border-b-2 px-3 text-sm font-medium focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700"
                :class="
                    activeView === 'preview'
                        ? 'border-blue-700 text-foreground'
                        : 'border-transparent text-neutral-600 dark:text-neutral-300'
                "
                @click="activeView = 'preview'"
            >
                Pratinjau
            </button>
        </div>

        <div
            class="grid min-w-0 gap-6 xl:grid-cols-[minmax(20rem,0.9fr)_minmax(0,1.1fr)]"
        >
            <form
                id="resume-editor"
                class="resume-editor min-w-0 space-y-7"
                :class="activeView === 'editor' ? 'block' : 'hidden xl:block'"
                @submit.prevent="save"
            >
                <div
                    v-if="errorMessages.length"
                    role="alert"
                    class="border-l-4 border-red-700 bg-red-50 px-4 py-3 text-sm text-red-950 dark:bg-red-950 dark:text-red-100"
                >
                    <p class="font-semibold">Periksa kembali isian berikut.</p>
                    <ul class="mt-1 list-disc space-y-1 pl-5">
                        <li
                            v-for="(message, index) in errorMessages"
                            :key="index"
                        >
                            {{ message }}
                        </li>
                    </ul>
                </div>

                <section
                    aria-labelledby="profile-heading"
                    class="border-t border-border pt-5"
                >
                    <h2
                        id="profile-heading"
                        class="text-lg font-semibold text-foreground"
                    >
                        Profil dan kontak
                    </h2>
                    <p
                        class="mt-1 text-sm text-neutral-700 dark:text-neutral-300"
                    >
                        Informasi utama yang tampil di bagian atas CV.
                    </p>

                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <label
                            class="grid gap-2 text-sm font-medium text-foreground sm:col-span-2"
                            for="profile-name"
                        >
                            Nama lengkap
                            <Input
                                id="profile-name"
                                v-model="templateForm.resume.profile.name"
                                autocomplete="name"
                                placeholder="Nama yang ingin ditampilkan"
                                :aria-invalid="
                                    Boolean(errorFor('resume.profile.name'))
                                "
                                aria-describedby="profile-name-error"
                                class="min-h-11"
                            />
                            <span
                                v-if="errorFor('resume.profile.name')"
                                id="profile-name-error"
                                class="font-normal text-red-700 dark:text-red-300"
                            >
                                {{ errorFor('resume.profile.name') }}
                            </span>
                        </label>

                        <label
                            class="grid gap-2 text-sm font-medium text-foreground sm:col-span-2"
                            for="profile-headline"
                        >
                            Jabatan atau bidang
                            <Input
                                id="profile-headline"
                                v-model="templateForm.resume.profile.headline"
                                placeholder="Contoh: Full Stack Web Developer"
                                class="min-h-11"
                            />
                        </label>

                        <label
                            class="grid gap-2 text-sm font-medium text-foreground"
                            for="profile-phone"
                        >
                            Nomor telepon
                            <Input
                                id="profile-phone"
                                v-model="templateForm.resume.profile.phone"
                                type="tel"
                                autocomplete="tel"
                                placeholder="Nomor telepon"
                                class="min-h-11"
                            />
                        </label>
                        <label
                            class="grid gap-2 text-sm font-medium text-foreground"
                            for="profile-email"
                        >
                            Email
                            <Input
                                id="profile-email"
                                v-model="templateForm.resume.profile.email"
                                type="email"
                                autocomplete="email"
                                placeholder="nama@email.com"
                                class="min-h-11"
                            />
                        </label>
                        <label
                            class="grid gap-2 text-sm font-medium text-foreground sm:col-span-2"
                            for="profile-linkedin"
                        >
                            LinkedIn
                            <Input
                                id="profile-linkedin"
                                v-model="templateForm.resume.profile.linkedin"
                                type="url"
                                placeholder="https://linkedin.com/in/nama"
                                class="min-h-11"
                            />
                        </label>
                        <label
                            class="grid gap-2 text-sm font-medium text-foreground sm:col-span-2"
                            for="profile-website"
                        >
                            Situs atau portofolio
                            <Input
                                id="profile-website"
                                v-model="templateForm.resume.profile.website"
                                type="url"
                                placeholder="https://situsanda.com"
                                class="min-h-11"
                            />
                        </label>
                        <label
                            class="grid gap-2 text-sm font-medium text-foreground sm:col-span-2"
                            for="profile-address"
                        >
                            Alamat
                            <Input
                                id="profile-address"
                                v-model="templateForm.resume.profile.address"
                                autocomplete="street-address"
                                placeholder="Kota, provinsi, negara"
                                class="min-h-11"
                            />
                        </label>
                        <label
                            class="grid gap-2 text-sm font-medium text-foreground sm:col-span-2"
                            for="profile-summary"
                        >
                            Ringkasan profil
                            <textarea
                                id="profile-summary"
                                v-model="templateForm.resume.profile.summary"
                                rows="5"
                                maxlength="5000"
                                placeholder="Ceritakan pengalaman, fokus kerja, dan kontribusi yang ingin ditonjolkan."
                                class="min-h-28 w-full resize-y rounded-md border border-input bg-background px-3 py-2 text-base text-foreground placeholder:text-neutral-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700 md:text-sm dark:placeholder:text-neutral-400"
                            />
                        </label>
                    </div>

                    <div
                        class="mt-5 grid gap-3 border-t border-border pt-4 sm:grid-cols-[8.5rem_minmax(0,1fr)] sm:items-center"
                    >
                        <div
                            class="flex h-[8.5rem] w-[8.5rem] items-center justify-center overflow-hidden border border-border bg-muted text-sm text-neutral-700 dark:text-neutral-300"
                        >
                            <img
                                v-if="photoPreviewUrl"
                                :src="photoPreviewUrl"
                                alt="Pratinjau foto profil"
                                width="136"
                                height="136"
                                class="h-full w-full object-cover"
                            />
                            <span v-else>Foto opsional</span>
                        </div>
                        <div class="grid justify-items-start gap-2">
                            <label
                                for="profile-photo"
                                class="cursor-pointer text-sm font-medium text-foreground underline underline-offset-4 hover:text-blue-700"
                            >
                                Pilih foto profil
                            </label>
                            <input
                                id="profile-photo"
                                type="file"
                                accept="image/jpeg,image/png,image/webp"
                                class="min-h-11 max-w-full cursor-pointer text-sm text-foreground file:mr-3 file:min-h-11 file:cursor-pointer file:rounded-md file:border file:border-input file:bg-background file:px-3 file:text-sm file:font-medium hover:file:bg-muted focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700"
                                :aria-describedby="
                                    errorFor('photo')
                                        ? 'profile-photo-help profile-photo-error'
                                        : 'profile-photo-help'
                                "
                                @change="selectPhoto"
                            />
                            <p
                                id="profile-photo-help"
                                class="text-sm text-neutral-700 dark:text-neutral-300"
                            >
                                JPG, PNG, atau WebP. Maksimal 2 MB.
                            </p>
                            <p v-if="photoPreviewUrl" class="text-sm">
                                <button
                                    type="button"
                                    class="min-h-11 cursor-pointer text-red-700 underline underline-offset-4 hover:text-red-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-700 dark:text-red-300"
                                    @click="removePhoto"
                                >
                                    Hapus foto
                                </button>
                            </p>
                            <p
                                v-if="errorFor('photo')"
                                id="profile-photo-error"
                                class="text-sm text-red-700 dark:text-red-300"
                            >
                                {{ errorFor('photo') }}
                            </p>
                        </div>
                    </div>
                </section>

                <section
                    aria-labelledby="experience-heading"
                    class="border-t border-border pt-5"
                >
                    <div
                        class="flex flex-wrap items-start justify-between gap-3"
                    >
                        <div>
                            <h2
                                id="experience-heading"
                                class="text-lg font-semibold text-foreground"
                            >
                                Pengalaman kerja
                            </h2>
                            <p
                                class="mt-1 text-sm text-neutral-700 dark:text-neutral-300"
                            >
                                Cantumkan tanggung jawab dan hasil kerja.
                            </p>
                        </div>
                        <Button
                            type="button"
                            variant="outline"
                            class="min-h-11 cursor-pointer"
                            @click="addExperience"
                        >
                            Tambah pengalaman
                        </Button>
                    </div>

                    <p
                        v-if="templateForm.resume.experiences.length === 0"
                        class="mt-4 text-sm text-neutral-700 dark:text-neutral-300"
                    >
                        Belum ada pengalaman kerja.
                    </p>
                    <article
                        v-for="(entry, index) in templateForm.resume
                            .experiences"
                        :key="index"
                        class="mt-4 grid gap-4 border border-border p-4"
                    >
                        <div class="flex items-center justify-between gap-3">
                            <h3 class="font-medium text-foreground">
                                Pengalaman {{ index + 1 }}
                            </h3>
                            <button
                                type="button"
                                class="min-h-11 cursor-pointer px-2 text-sm text-red-700 underline underline-offset-4 hover:text-red-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-700 dark:text-red-300"
                                :aria-label="`Hapus pengalaman ${index + 1}`"
                                @click="
                                    templateForm.resume.experiences.splice(
                                        index,
                                        1,
                                    )
                                "
                            >
                                Hapus
                            </button>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <label
                                class="grid gap-2 text-sm font-medium"
                                :for="`experience-company-${index}`"
                                >Perusahaan
                                <Input
                                    :id="`experience-company-${index}`"
                                    v-model="entry.company"
                                    placeholder="Nama perusahaan"
                                    class="min-h-11"
                                />
                            </label>
                            <label
                                class="grid gap-2 text-sm font-medium"
                                :for="`experience-location-${index}`"
                                >Lokasi
                                <Input
                                    :id="`experience-location-${index}`"
                                    v-model="entry.location"
                                    placeholder="Kota, negara"
                                    class="min-h-11"
                                />
                            </label>
                            <label
                                class="grid gap-2 text-sm font-medium"
                                :for="`experience-position-${index}`"
                                >Jabatan
                                <Input
                                    :id="`experience-position-${index}`"
                                    v-model="entry.position"
                                    placeholder="Jabatan atau peran"
                                    class="min-h-11"
                                />
                            </label>
                            <div class="grid grid-cols-2 gap-3">
                                <label
                                    class="grid gap-2 text-sm font-medium"
                                    :for="`experience-start-${index}`"
                                    >Mulai
                                    <Input
                                        :id="`experience-start-${index}`"
                                        v-model="entry.start"
                                        placeholder="Feb 2021"
                                        class="min-h-11"
                                    />
                                </label>
                                <label
                                    class="grid gap-2 text-sm font-medium"
                                    :for="`experience-end-${index}`"
                                    >Selesai
                                    <Input
                                        :id="`experience-end-${index}`"
                                        v-model="entry.end"
                                        placeholder="Sekarang"
                                        class="min-h-11"
                                    />
                                </label>
                            </div>
                            <label
                                class="grid gap-2 text-sm font-medium sm:col-span-2"
                                :for="`experience-description-${index}`"
                                >Deskripsi perusahaan
                                <textarea
                                    :id="`experience-description-${index}`"
                                    v-model="entry.description"
                                    rows="2"
                                    maxlength="2000"
                                    class="min-h-20 w-full resize-y rounded-md border border-input bg-background px-3 py-2 text-base text-foreground focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700 md:text-sm"
                                />
                            </label>
                            <label
                                class="grid gap-2 text-sm font-medium sm:col-span-2"
                                :for="`experience-bullets-${index}`"
                                >Kontribusi, satu butir per baris
                                <textarea
                                    :id="`experience-bullets-${index}`"
                                    v-model="entry.bullets"
                                    rows="4"
                                    maxlength="5000"
                                    placeholder="Tulis satu tanggung jawab atau hasil kerja per baris."
                                    class="min-h-28 w-full resize-y rounded-md border border-input bg-background px-3 py-2 text-base text-foreground placeholder:text-neutral-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700 md:text-sm dark:placeholder:text-neutral-400"
                                />
                            </label>
                        </div>
                    </article>
                </section>

                <section
                    aria-labelledby="education-heading"
                    class="border-t border-border pt-5"
                >
                    <div
                        class="flex flex-wrap items-start justify-between gap-3"
                    >
                        <div>
                            <h2
                                id="education-heading"
                                class="text-lg font-semibold text-foreground"
                            >
                                Pendidikan
                            </h2>
                            <p
                                class="mt-1 text-sm text-neutral-700 dark:text-neutral-300"
                            >
                                Tambahkan pendidikan formal dan kegiatan
                                terkait.
                            </p>
                        </div>
                        <Button
                            type="button"
                            variant="outline"
                            class="min-h-11 cursor-pointer"
                            @click="addEducation"
                        >
                            Tambah pendidikan
                        </Button>
                    </div>

                    <p
                        v-if="templateForm.resume.education.length === 0"
                        class="mt-4 text-sm text-neutral-700 dark:text-neutral-300"
                    >
                        Belum ada pendidikan.
                    </p>
                    <article
                        v-for="(entry, index) in templateForm.resume.education"
                        :key="index"
                        class="mt-4 grid gap-4 border border-border p-4"
                    >
                        <div class="flex items-center justify-between gap-3">
                            <h3 class="font-medium text-foreground">
                                Pendidikan {{ index + 1 }}
                            </h3>
                            <button
                                type="button"
                                class="min-h-11 cursor-pointer px-2 text-sm text-red-700 underline underline-offset-4 hover:text-red-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-700 dark:text-red-300"
                                :aria-label="`Hapus pendidikan ${index + 1}`"
                                @click="
                                    templateForm.resume.education.splice(
                                        index,
                                        1,
                                    )
                                "
                            >
                                Hapus
                            </button>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <label
                                class="grid gap-2 text-sm font-medium sm:col-span-2"
                                :for="`education-institution-${index}`"
                                >Institusi
                                <Input
                                    :id="`education-institution-${index}`"
                                    v-model="entry.institution"
                                    placeholder="Nama sekolah atau universitas"
                                    class="min-h-11"
                                />
                            </label>
                            <label
                                class="grid gap-2 text-sm font-medium"
                                :for="`education-location-${index}`"
                                >Lokasi
                                <Input
                                    :id="`education-location-${index}`"
                                    v-model="entry.location"
                                    placeholder="Kota, negara"
                                    class="min-h-11"
                                />
                            </label>
                            <div class="grid grid-cols-2 gap-3">
                                <label
                                    class="grid gap-2 text-sm font-medium"
                                    :for="`education-start-${index}`"
                                    >Mulai
                                    <Input
                                        :id="`education-start-${index}`"
                                        v-model="entry.start"
                                        placeholder="Sep 2021"
                                        class="min-h-11"
                                    />
                                </label>
                                <label
                                    class="grid gap-2 text-sm font-medium"
                                    :for="`education-end-${index}`"
                                    >Selesai
                                    <Input
                                        :id="`education-end-${index}`"
                                        v-model="entry.end"
                                        placeholder="Des 2025"
                                        class="min-h-11"
                                    />
                                </label>
                            </div>
                            <label
                                class="grid gap-2 text-sm font-medium"
                                :for="`education-degree-${index}`"
                                >Gelar atau program
                                <Input
                                    :id="`education-degree-${index}`"
                                    v-model="entry.degree"
                                    placeholder="Sarjana Sistem Informasi"
                                    class="min-h-11"
                                />
                            </label>
                            <label
                                class="grid gap-2 text-sm font-medium"
                                :for="`education-score-${index}`"
                                >Nilai atau IPK
                                <Input
                                    :id="`education-score-${index}`"
                                    v-model="entry.score"
                                    placeholder="3.81/4.00"
                                    class="min-h-11"
                                />
                            </label>
                            <label
                                class="grid gap-2 text-sm font-medium sm:col-span-2"
                                :for="`education-activities-${index}`"
                                >Kegiatan dan pencapaian, satu butir per baris
                                <textarea
                                    :id="`education-activities-${index}`"
                                    v-model="entry.activities"
                                    rows="3"
                                    maxlength="5000"
                                    class="min-h-24 w-full resize-y rounded-md border border-input bg-background px-3 py-2 text-base text-foreground focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700 md:text-sm"
                                />
                            </label>
                        </div>
                    </article>
                </section>

                <section
                    aria-labelledby="organization-heading"
                    class="border-t border-border pt-5"
                >
                    <div
                        class="flex flex-wrap items-start justify-between gap-3"
                    >
                        <div>
                            <h2
                                id="organization-heading"
                                class="text-lg font-semibold text-foreground"
                            >
                                Pengalaman organisasi
                            </h2>
                            <p
                                class="mt-1 text-sm text-neutral-700 dark:text-neutral-300"
                            >
                                Cantumkan peran, periode, dan kontribusimu.
                            </p>
                        </div>
                        <Button
                            type="button"
                            variant="outline"
                            class="min-h-11 cursor-pointer"
                            @click="addOrganization"
                        >
                            Tambah organisasi
                        </Button>
                    </div>

                    <p
                        v-if="templateForm.resume.organizations.length === 0"
                        class="mt-4 text-sm text-neutral-700 dark:text-neutral-300"
                    >
                        Belum ada pengalaman organisasi.
                    </p>
                    <article
                        v-for="(entry, index) in templateForm.resume
                            .organizations"
                        :key="index"
                        class="mt-4 grid gap-4 border border-border p-4"
                    >
                        <div class="flex items-center justify-between gap-3">
                            <h3 class="font-medium text-foreground">
                                Organisasi {{ index + 1 }}
                            </h3>
                            <button
                                type="button"
                                class="min-h-11 cursor-pointer px-2 text-sm text-red-700 underline underline-offset-4 hover:text-red-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-700 dark:text-red-300"
                                :aria-label="`Hapus organisasi ${index + 1}`"
                                @click="
                                    templateForm.resume.organizations.splice(
                                        index,
                                        1,
                                    )
                                "
                            >
                                Hapus
                            </button>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <label
                                class="grid gap-2 text-sm font-medium"
                                :for="`organization-name-${index}`"
                                >Organisasi
                                <Input
                                    :id="`organization-name-${index}`"
                                    v-model="entry.name"
                                    placeholder="Nama organisasi"
                                    class="min-h-11"
                                />
                            </label>
                            <label
                                class="grid gap-2 text-sm font-medium"
                                :for="`organization-location-${index}`"
                                >Lokasi
                                <Input
                                    :id="`organization-location-${index}`"
                                    v-model="entry.location"
                                    placeholder="Kota, negara"
                                    class="min-h-11"
                                />
                            </label>
                            <label
                                class="grid gap-2 text-sm font-medium"
                                :for="`organization-position-${index}`"
                                >Jabatan atau peran
                                <Input
                                    :id="`organization-position-${index}`"
                                    v-model="entry.position"
                                    placeholder="Koordinator, anggota, dan lainnya"
                                    class="min-h-11"
                                />
                            </label>
                            <div class="grid grid-cols-2 gap-3">
                                <label
                                    class="grid gap-2 text-sm font-medium"
                                    :for="`organization-start-${index}`"
                                    >Mulai
                                    <Input
                                        :id="`organization-start-${index}`"
                                        v-model="entry.start"
                                        placeholder="Jan 2024"
                                        class="min-h-11"
                                    />
                                </label>
                                <label
                                    class="grid gap-2 text-sm font-medium"
                                    :for="`organization-end-${index}`"
                                    >Selesai
                                    <Input
                                        :id="`organization-end-${index}`"
                                        v-model="entry.end"
                                        placeholder="Sekarang"
                                        class="min-h-11"
                                    />
                                </label>
                            </div>
                            <label
                                class="grid gap-2 text-sm font-medium sm:col-span-2"
                                :for="`organization-description-${index}`"
                                >Deskripsi organisasi
                                <textarea
                                    :id="`organization-description-${index}`"
                                    v-model="entry.description"
                                    rows="2"
                                    maxlength="2000"
                                    class="min-h-20 w-full resize-y rounded-md border border-input bg-background px-3 py-2 text-base text-foreground focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700 md:text-sm"
                                />
                            </label>
                            <label
                                class="grid gap-2 text-sm font-medium sm:col-span-2"
                                :for="`organization-bullets-${index}`"
                                >Kegiatan dan kontribusi, satu butir per baris
                                <textarea
                                    :id="`organization-bullets-${index}`"
                                    v-model="entry.bullets"
                                    rows="3"
                                    maxlength="5000"
                                    class="min-h-24 w-full resize-y rounded-md border border-input bg-background px-3 py-2 text-base text-foreground focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700 md:text-sm"
                                />
                            </label>
                        </div>
                    </article>
                </section>

                <section
                    aria-labelledby="skills-heading"
                    class="border-t border-border pt-5"
                >
                    <div
                        class="flex flex-wrap items-start justify-between gap-3"
                    >
                        <div>
                            <h2
                                id="skills-heading"
                                class="text-lg font-semibold text-foreground"
                            >
                                Keahlian
                            </h2>
                            <p
                                class="mt-1 text-sm text-neutral-700 dark:text-neutral-300"
                            >
                                Gunakan kategori seperti Hard Skills atau Soft
                                Skills.
                            </p>
                        </div>
                        <Button
                            type="button"
                            variant="outline"
                            class="min-h-11 cursor-pointer"
                            @click="addListItem('skills')"
                        >
                            Tambah keahlian
                        </Button>
                    </div>

                    <p
                        v-if="templateForm.resume.skills.length === 0"
                        class="mt-4 text-sm text-neutral-700 dark:text-neutral-300"
                    >
                        Belum ada keahlian.
                    </p>
                    <article
                        v-for="(item, index) in templateForm.resume.skills"
                        :key="index"
                        class="mt-4 grid gap-4 border border-border p-4"
                    >
                        <div class="flex items-center justify-between gap-3">
                            <h3 class="font-medium text-foreground">
                                Keahlian {{ index + 1 }}
                            </h3>
                            <button
                                type="button"
                                class="min-h-11 cursor-pointer px-2 text-sm text-red-700 underline underline-offset-4 hover:text-red-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-700 dark:text-red-300"
                                :aria-label="`Hapus keahlian ${index + 1}`"
                                @click="
                                    templateForm.resume.skills.splice(index, 1)
                                "
                            >
                                Hapus
                            </button>
                        </div>
                        <div
                            class="grid gap-4 sm:grid-cols-[minmax(0,1fr)_8rem]"
                        >
                            <label
                                class="grid gap-2 text-sm font-medium"
                                :for="`skill-category-${index}`"
                                >Kategori
                                <Input
                                    :id="`skill-category-${index}`"
                                    v-model="item.category"
                                    placeholder="Hard Skills"
                                    class="min-h-11"
                                />
                            </label>
                            <label
                                class="grid gap-2 text-sm font-medium"
                                :for="`skill-year-${index}`"
                                >Tahun
                                <Input
                                    :id="`skill-year-${index}`"
                                    v-model="item.year"
                                    placeholder="2025"
                                    class="min-h-11"
                                />
                            </label>
                            <label
                                class="grid gap-2 text-sm font-medium sm:col-span-2"
                                :for="`skill-details-${index}`"
                                >Daftar keahlian
                                <textarea
                                    :id="`skill-details-${index}`"
                                    v-model="item.details"
                                    rows="2"
                                    maxlength="3000"
                                    class="min-h-20 w-full resize-y rounded-md border border-input bg-background px-3 py-2 text-base text-foreground focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700 md:text-sm"
                                />
                            </label>
                        </div>
                    </article>

                    <div
                        class="mt-7 flex flex-wrap items-start justify-between gap-3 border-t border-border pt-5"
                    >
                        <div>
                            <h3 class="text-base font-semibold text-foreground">
                                Pencapaian dan pengalaman lain
                            </h3>
                            <p
                                class="mt-1 text-sm text-neutral-700 dark:text-neutral-300"
                            >
                                Contohnya proyek, pelatihan, sertifikat, atau
                                webinar.
                            </p>
                        </div>
                        <Button
                            type="button"
                            variant="outline"
                            class="min-h-11 cursor-pointer"
                            @click="addListItem('additional')"
                        >
                            Tambah item
                        </Button>
                    </div>

                    <p
                        v-if="templateForm.resume.additional.length === 0"
                        class="mt-4 text-sm text-neutral-700 dark:text-neutral-300"
                    >
                        Belum ada pencapaian atau pengalaman lain.
                    </p>
                    <article
                        v-for="(item, index) in templateForm.resume.additional"
                        :key="index"
                        class="mt-4 grid gap-4 border border-border p-4"
                    >
                        <div class="flex items-center justify-between gap-3">
                            <h3 class="font-medium text-foreground">
                                Item {{ index + 1 }}
                            </h3>
                            <button
                                type="button"
                                class="min-h-11 cursor-pointer px-2 text-sm text-red-700 underline underline-offset-4 hover:text-red-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-700 dark:text-red-300"
                                :aria-label="`Hapus item ${index + 1}`"
                                @click="
                                    templateForm.resume.additional.splice(
                                        index,
                                        1,
                                    )
                                "
                            >
                                Hapus
                            </button>
                        </div>
                        <div
                            class="grid gap-4 sm:grid-cols-[minmax(0,1fr)_8rem]"
                        >
                            <label
                                class="grid gap-2 text-sm font-medium"
                                :for="`additional-category-${index}`"
                                >Kategori
                                <Input
                                    :id="`additional-category-${index}`"
                                    v-model="item.category"
                                    placeholder="Achievements, Projects, Webinar"
                                    class="min-h-11"
                                />
                            </label>
                            <label
                                class="grid gap-2 text-sm font-medium"
                                :for="`additional-year-${index}`"
                                >Tahun
                                <Input
                                    :id="`additional-year-${index}`"
                                    v-model="item.year"
                                    placeholder="2025"
                                    class="min-h-11"
                                />
                            </label>
                            <label
                                class="grid gap-2 text-sm font-medium sm:col-span-2"
                                :for="`additional-details-${index}`"
                                >Keterangan
                                <textarea
                                    :id="`additional-details-${index}`"
                                    v-model="item.details"
                                    rows="2"
                                    maxlength="3000"
                                    class="min-h-20 w-full resize-y rounded-md border border-input bg-background px-3 py-2 text-base text-foreground focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700 md:text-sm"
                                />
                            </label>
                        </div>
                    </article>
                </section>

                <div
                    class="resume-ui flex flex-wrap justify-end gap-3 border-t border-border pt-5"
                >
                    <Button
                        type="button"
                        variant="outline"
                        class="min-h-11 cursor-pointer px-4"
                        @click="exportPdf"
                    >
                        Simpan sebagai PDF
                    </Button>
                    <Button
                        type="submit"
                        class="min-h-11 cursor-pointer bg-blue-700 px-5 text-white hover:bg-blue-800 focus-visible:ring-2 focus-visible:ring-blue-700 dark:bg-blue-500 dark:hover:bg-blue-400"
                        :disabled="templateForm.processing"
                    >
                        {{
                            templateForm.processing
                                ? 'Menyimpan...'
                                : 'Simpan perubahan'
                        }}
                    </Button>
                </div>
            </form>

            <section
                aria-label="Pratinjau CV"
                class="resume-preview min-w-0"
                :class="activeView === 'preview' ? 'block' : 'hidden xl:block'"
            >
                <ResumePreview
                    :resume="templateForm.resume"
                    :photo-url="photoPreviewUrl"
                />
            </section>
        </div>
    </div>
</template>
