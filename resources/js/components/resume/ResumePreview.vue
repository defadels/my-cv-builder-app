<script setup lang="ts">
import { computed } from 'vue';
import type { ResumeData } from '@/types/resume';

const props = defineProps<{
    resume: ResumeData;
    photoUrl: string | null;
}>();

const isEmpty = computed(() => {
    const profile = props.resume.profile;

    return ![
        profile.name,
        profile.headline,
        profile.phone,
        profile.email,
        profile.linkedin,
        profile.website,
        profile.address,
        profile.summary,
        ...props.resume.experiences.flatMap((entry) => Object.values(entry)),
        ...props.resume.education.flatMap((entry) => Object.values(entry)),
        ...props.resume.organizations.flatMap((entry) => Object.values(entry)),
        ...props.resume.skills.flatMap((entry) => Object.values(entry)),
        ...props.resume.additional.flatMap((entry) => Object.values(entry)),
    ].some((value) => typeof value === 'string' && value.trim().length > 0);
});

const contactLinks = computed(() => {
    const profile = props.resume.profile;

    return [
        profile.phone
            ? {
                  label: profile.phone,
                  href: `tel:${profile.phone.replace(/[^\d+]/g, '')}`,
              }
            : null,
        profile.email
            ? { label: profile.email, href: `mailto:${profile.email}` }
            : null,
        profile.linkedin
            ? { label: profile.linkedin, href: externalUrl(profile.linkedin) }
            : null,
        profile.website
            ? { label: profile.website, href: externalUrl(profile.website) }
            : null,
    ].filter(
        (item): item is { label: string; href: string | null } => item !== null,
    );
});

const skillAndOtherItems = computed(() =>
    [...props.resume.skills, ...props.resume.additional].filter(
        (item) =>
            item.category.trim() || item.year.trim() || item.details.trim(),
    ),
);

const initials = computed(() => {
    const parts = props.resume.profile.name.trim().split(/\s+/).filter(Boolean);

    return (
        parts
            .slice(0, 2)
            .map((part) => part[0])
            .join('')
            .toUpperCase() || 'CV'
    );
});

function externalUrl(value: string): string | null {
    try {
        const url = new URL(value);

        return ['http:', 'https:'].includes(url.protocol) ? url.href : null;
    } catch {
        return null;
    }
}

function lines(value: string): string[] {
    return value
        .split('\n')
        .map((line) => line.trim())
        .filter(Boolean);
}

function dateRange(start: string, end: string): string {
    return [start.trim(), end.trim()].filter(Boolean).join(' - ');
}

function hasText(...values: string[]): boolean {
    return values.some((value) => value.trim().length > 0);
}
</script>

<template>
    <article
        id="resume-document"
        class="cv-paper mx-auto min-h-[297mm] w-full max-w-[210mm] bg-white p-6 font-sans text-[14px] leading-[1.45] text-[#171717] shadow-xl sm:p-10 lg:p-[14mm]"
        aria-label="Pratinjau dokumen CV"
    >
        <p
            v-if="isEmpty"
            class="preview-empty mb-6 border border-dashed border-neutral-300 px-4 py-3 text-sm text-neutral-700"
        >
            Pratinjau akan terisi saat kamu menambahkan data CV.
        </p>

        <header
            v-if="
                hasText(
                    resume.profile.name,
                    resume.profile.headline,
                    resume.profile.phone,
                    resume.profile.email,
                    resume.profile.linkedin,
                    resume.profile.website,
                    resume.profile.address,
                    resume.profile.summary,
                ) || photoUrl
            "
            class="cv-profile mb-7 grid grid-cols-1 gap-5 sm:grid-cols-[8.5rem_minmax(0,1fr)]"
        >
            <div class="flex justify-center sm:justify-start">
                <img
                    v-if="photoUrl"
                    :src="photoUrl"
                    alt="Foto profil"
                    width="136"
                    height="136"
                    class="h-[8.5rem] w-[8.5rem] object-cover"
                />
                <div
                    v-else
                    class="flex h-[8.5rem] w-[8.5rem] items-center justify-center border border-neutral-300 bg-neutral-100 text-2xl font-semibold text-neutral-700"
                    aria-label="Foto profil belum ditambahkan"
                >
                    {{ initials }}
                </div>
            </div>

            <div class="min-w-0">
                <h1
                    v-if="resume.profile.name"
                    class="text-3xl leading-tight font-bold tracking-tight break-words text-black sm:text-[2rem]"
                >
                    {{ resume.profile.name }}
                </h1>

                <p
                    v-if="resume.profile.headline"
                    class="mt-1 text-base font-medium text-neutral-700"
                >
                    {{ resume.profile.headline }}
                </p>

                <div
                    v-if="contactLinks.length > 0"
                    class="mt-2 flex flex-wrap gap-x-2 text-sm text-neutral-700"
                >
                    <template
                        v-for="(item, index) in contactLinks"
                        :key="item.label"
                    >
                        <span v-if="index > 0" aria-hidden="true">|</span>
                        <a
                            v-if="item.href"
                            :href="item.href"
                            class="break-all underline decoration-neutral-400 underline-offset-2 hover:text-black"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            {{ item.label }}
                        </a>
                        <span v-else class="break-all">{{ item.label }}</span>
                    </template>
                </div>

                <p
                    v-if="resume.profile.address"
                    class="mt-2 text-sm break-words text-neutral-700"
                >
                    {{ resume.profile.address }}
                </p>

                <p
                    v-if="resume.profile.summary"
                    class="mt-3 text-[15px] leading-[1.5] whitespace-pre-line text-black"
                >
                    {{ resume.profile.summary }}
                </p>
            </div>
        </header>

        <section
            v-if="
                resume.experiences.some((entry) =>
                    hasText(
                        entry.company,
                        entry.location,
                        entry.start,
                        entry.end,
                        entry.position,
                        entry.description,
                        entry.bullets,
                    ),
                )
            "
            class="cv-section mb-6"
        >
            <h2 class="cv-section-title">Work Experiences</h2>
            <article
                v-for="(entry, index) in resume.experiences"
                v-show="
                    hasText(
                        entry.company,
                        entry.location,
                        entry.start,
                        entry.end,
                        entry.position,
                        entry.description,
                        entry.bullets,
                    )
                "
                :key="index"
                class="cv-entry mt-3"
            >
                <div
                    class="flex flex-col justify-between gap-1 sm:flex-row sm:gap-4"
                >
                    <p class="min-w-0 font-semibold break-words">
                        <span>{{ entry.company }}</span>
                        <span
                            v-if="entry.location"
                            class="font-normal text-neutral-600"
                        >
                            &nbsp;·&nbsp;{{ entry.location }}
                        </span>
                    </p>
                    <p
                        v-if="dateRange(entry.start, entry.end)"
                        class="shrink-0 text-sm"
                    >
                        {{ dateRange(entry.start, entry.end) }}
                    </p>
                </div>
                <p v-if="entry.position" class="mt-1 italic">
                    {{ entry.position }}
                </p>
                <p
                    v-if="entry.description"
                    class="mt-1 whitespace-pre-line text-neutral-700"
                >
                    {{ entry.description }}
                </p>
                <ul
                    v-if="lines(entry.bullets).length"
                    class="mt-1 list-disc space-y-0.5 pl-5"
                >
                    <li
                        v-for="(line, lineIndex) in lines(entry.bullets)"
                        :key="lineIndex"
                    >
                        {{ line }}
                    </li>
                </ul>
            </article>
        </section>

        <section
            v-if="
                resume.education.some((entry) =>
                    hasText(
                        entry.institution,
                        entry.location,
                        entry.start,
                        entry.end,
                        entry.degree,
                        entry.score,
                        entry.activities,
                    ),
                )
            "
            class="cv-section mb-6"
        >
            <h2 class="cv-section-title">Education Level</h2>
            <article
                v-for="(entry, index) in resume.education"
                v-show="
                    hasText(
                        entry.institution,
                        entry.location,
                        entry.start,
                        entry.end,
                        entry.degree,
                        entry.score,
                        entry.activities,
                    )
                "
                :key="index"
                class="cv-entry mt-3"
            >
                <div
                    class="flex flex-col justify-between gap-1 sm:flex-row sm:gap-4"
                >
                    <p class="min-w-0 font-semibold break-words">
                        <span>{{ entry.institution }}</span>
                        <span
                            v-if="entry.location"
                            class="font-normal text-neutral-600"
                        >
                            &nbsp;·&nbsp;{{ entry.location }}
                        </span>
                    </p>
                    <p
                        v-if="dateRange(entry.start, entry.end)"
                        class="shrink-0 text-sm"
                    >
                        {{ dateRange(entry.start, entry.end) }}
                    </p>
                </div>
                <p v-if="entry.degree || entry.score" class="mt-1 italic">
                    {{ [entry.degree, entry.score].filter(Boolean).join(', ') }}
                </p>
                <ul
                    v-if="lines(entry.activities).length"
                    class="mt-1 list-disc space-y-0.5 pl-5"
                >
                    <li
                        v-for="(line, lineIndex) in lines(entry.activities)"
                        :key="lineIndex"
                    >
                        {{ line }}
                    </li>
                </ul>
            </article>
        </section>

        <section
            v-if="
                resume.organizations.some((entry) =>
                    hasText(
                        entry.name,
                        entry.location,
                        entry.start,
                        entry.end,
                        entry.position,
                        entry.description,
                        entry.bullets,
                    ),
                )
            "
            class="cv-section mb-6"
        >
            <h2 class="cv-section-title">Organisational Experience</h2>
            <article
                v-for="(entry, index) in resume.organizations"
                v-show="
                    hasText(
                        entry.name,
                        entry.location,
                        entry.start,
                        entry.end,
                        entry.position,
                        entry.description,
                        entry.bullets,
                    )
                "
                :key="index"
                class="cv-entry mt-3"
            >
                <div
                    class="flex flex-col justify-between gap-1 sm:flex-row sm:gap-4"
                >
                    <p class="min-w-0 font-semibold break-words">
                        <span>{{ entry.name }}</span>
                        <span
                            v-if="entry.location"
                            class="font-normal text-neutral-600"
                        >
                            &nbsp;·&nbsp;{{ entry.location }}
                        </span>
                    </p>
                    <p
                        v-if="dateRange(entry.start, entry.end)"
                        class="shrink-0 text-sm"
                    >
                        {{ dateRange(entry.start, entry.end) }}
                    </p>
                </div>
                <p v-if="entry.position" class="mt-1 italic">
                    {{ entry.position }}
                </p>
                <p
                    v-if="entry.description"
                    class="mt-1 whitespace-pre-line text-neutral-700"
                >
                    {{ entry.description }}
                </p>
                <ul
                    v-if="lines(entry.bullets).length"
                    class="mt-1 list-disc space-y-0.5 pl-5"
                >
                    <li
                        v-for="(line, lineIndex) in lines(entry.bullets)"
                        :key="lineIndex"
                    >
                        {{ line }}
                    </li>
                </ul>
            </article>
        </section>

        <section v-if="skillAndOtherItems.length" class="cv-section mb-6">
            <h2 class="cv-section-title">
                Skills, Achievements &amp; Other Experience
            </h2>
            <ul class="mt-2 list-disc space-y-1 pl-5">
                <li
                    v-for="(item, index) in skillAndOtherItems"
                    :key="index"
                    class="cv-entry"
                >
                    <strong>
                        {{ item.category
                        }}<span v-if="item.year"> ({{ item.year }})</span>
                    </strong>
                    <span v-if="item.category && item.details">: </span>
                    {{ item.details }}
                </li>
            </ul>
        </section>
    </article>
</template>
