<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { dashboard, home, login, register } from '@/routes';
</script>

<template>
    <Head title="Buat CV">
        <meta
            name="description"
            content="Susun pengalaman, pendidikan, dan keahlian dalam CV yang rapi. Tinjau hasilnya lalu simpan sebagai PDF."
        />
    </Head>

    <div
        lang="id"
        class="min-h-screen overflow-hidden bg-[#f5f4ef] text-[#20221f] dark:bg-[#111310] dark:text-[#f3f3ed]"
    >
        <a
            href="#konten"
            class="sr-only z-50 rounded-md bg-white px-4 py-3 text-sm font-semibold text-black shadow-lg focus:not-sr-only focus:fixed focus:top-4 focus:left-4"
        >
            Lewati ke konten
        </a>

        <header class="border-b border-[#20221f]/10 dark:border-white/10">
            <nav
                aria-label="Navigasi utama"
                class="mx-auto flex min-h-18 max-w-7xl items-center justify-between px-4 sm:px-8 lg:px-12"
            >
                <Link
                    :href="home()"
                    class="inline-flex min-h-11 shrink-0 items-center gap-2 rounded-md focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#385cce] sm:gap-3 sm:pr-3 dark:focus-visible:outline-[#d0d9ff]"
                >
                    <span
                        class="flex size-10 items-center justify-center rounded-xl bg-[#dce5ff] text-[#284bb7] dark:bg-[#29365c] dark:text-[#bdcaff]"
                    >
                        <AppLogoIcon class="size-5" />
                    </span>
                    <span
                        class="text-base font-semibold tracking-[-0.03em] whitespace-nowrap"
                    >
                        CV Builder
                    </span>
                </Link>

                <div class="flex items-center gap-1.5 sm:gap-5">
                    <a
                        href="#cara-kerja"
                        class="hidden min-h-11 items-center rounded-md px-2 text-sm font-medium text-[#555851] transition-colors hover:text-[#20221f] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#385cce] sm:inline-flex dark:text-[#b9bcb4] dark:hover:text-white dark:focus-visible:outline-[#d0d9ff]"
                    >
                        Cara kerja
                    </a>
                    <Link
                        v-if="$page.props.auth.user"
                        :href="dashboard()"
                        class="hidden min-h-11 items-center rounded-md px-2 text-sm font-medium text-[#555851] transition-colors hover:text-[#20221f] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#385cce] sm:inline-flex dark:text-[#b9bcb4] dark:hover:text-white dark:focus-visible:outline-[#d0d9ff]"
                    >
                        Dashboard
                    </Link>
                    <Link
                        v-else
                        :href="login()"
                        class="inline-flex min-h-11 items-center rounded-md px-1.5 text-sm font-medium text-[#555851] transition-colors hover:text-[#20221f] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#385cce] sm:px-2 dark:text-[#b9bcb4] dark:hover:text-white dark:focus-visible:outline-[#d0d9ff]"
                    >
                        Masuk
                    </Link>
                    <Link
                        :href="$page.props.auth.user ? dashboard() : register()"
                        class="inline-flex min-h-11 items-center justify-center rounded-lg bg-[#294dbb] px-3 text-sm font-semibold whitespace-nowrap text-white shadow-sm transition-colors hover:bg-[#1f3f9e] focus-visible:outline-2 focus-visible:outline-offset-3 focus-visible:outline-[#385cce] active:bg-[#1a3689] sm:px-5 dark:bg-[#aebfff] dark:text-[#172449] dark:hover:bg-[#c4ceff] dark:focus-visible:outline-[#d0d9ff]"
                    >
                        {{ $page.props.auth.user ? 'Buka editor' : 'Buat CV' }}
                    </Link>
                </div>
            </nav>
        </header>

        <main id="konten">
            <section
                class="mx-auto grid max-w-7xl items-center gap-12 px-5 py-14 sm:px-8 sm:py-18 lg:grid-cols-[0.92fr_1.08fr] lg:gap-8 lg:px-12 lg:py-22"
            >
                <div class="max-w-xl lg:py-10">
                    <p
                        class="mb-5 text-xs font-semibold tracking-[0.16em] text-[#385cce] uppercase dark:text-[#aebfff]"
                    >
                        Pembuat CV yang praktis
                    </p>
                    <h1
                        class="max-w-[12ch] text-[2.7rem] leading-[1.04] font-semibold tracking-[-0.065em] sm:text-6xl lg:text-[4.45rem]"
                    >
                        Pengalamanmu banyak.
                        <span class="text-[#385cce] dark:text-[#aebfff]">
                            CV-mu tetap tertata.
                        </span>
                    </h1>
                    <p
                        class="mt-6 max-w-lg text-base leading-7 text-[#5e625a] sm:text-lg sm:leading-8 dark:text-[#b7bbb2]"
                    >
                        Rangkai pengalaman kerja, pendidikan, organisasi, dan
                        keahlian dalam satu CV. Isi sambil melihat susunannya,
                        lalu cetak sebagai PDF.
                    </p>
                    <div
                        class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center"
                    >
                        <Link
                            :href="
                                $page.props.auth.user ? dashboard() : register()
                            "
                            class="inline-flex min-h-12 items-center justify-center rounded-lg bg-[#294dbb] px-6 text-sm font-semibold text-white shadow-[0_8px_20px_-10px_rgba(41,77,187,0.7)] transition-colors hover:bg-[#1f3f9e] focus-visible:outline-2 focus-visible:outline-offset-3 focus-visible:outline-[#385cce] active:bg-[#1a3689] dark:bg-[#aebfff] dark:text-[#172449] dark:hover:bg-[#c4ceff] dark:focus-visible:outline-[#d0d9ff]"
                        >
                            {{
                                $page.props.auth.user
                                    ? 'Lanjutkan CV'
                                    : 'Mulai susun CV'
                            }}
                        </Link>
                        <a
                            href="#cara-kerja"
                            class="inline-flex min-h-12 items-center justify-center rounded-lg px-5 text-sm font-semibold text-[#353831] transition-colors hover:bg-black/5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#385cce] dark:text-[#e0e2da] dark:hover:bg-white/5 dark:focus-visible:outline-[#d0d9ff]"
                        >
                            Lihat cara kerja
                        </a>
                    </div>
                    <p class="mt-5 text-sm text-[#6e716a] dark:text-[#a6aaa1]">
                        Simpan CV di akunmu dan perbarui saat pengalamanmu
                        bertambah.
                    </p>
                </div>

                <div class="relative mx-auto w-full max-w-[620px] lg:ml-auto">
                    <div
                        class="absolute -top-8 right-4 size-28 rounded-full bg-[#dce5ff] blur-3xl sm:right-12 dark:bg-[#283965]"
                        aria-hidden="true"
                    />
                    <div
                        class="relative rounded-[1.6rem] border border-[#dfdfd7] bg-[#eeede7] p-3 shadow-[0_24px_70px_-38px_rgba(34,38,49,0.35)] sm:p-5 dark:border-white/10 dark:bg-[#1a1d19]"
                    >
                        <div
                            class="mb-3 flex items-center justify-between px-2 py-1 text-[11px] font-semibold tracking-[0.14em] text-[#595d56] uppercase dark:text-[#a6aaa1]"
                        >
                            <span>Pratinjau CV</span>
                            <span>A4 · Contoh</span>
                        </div>
                        <div
                            role="img"
                            aria-label="Contoh tampilan CV dengan bagian profil, ringkasan, pengalaman, pendidikan, dan keahlian"
                            class="mx-auto aspect-[0.707] w-full max-w-[420px] bg-white p-5 text-[#20211f] shadow-[0_14px_30px_-18px_rgba(0,0,0,0.3)] sm:p-7"
                        >
                            <div aria-hidden="true">
                                <div
                                    class="flex items-start justify-between gap-3 border-b border-[#d9d9d5] pb-4"
                                >
                                    <div class="min-w-0 flex-1">
                                        <div
                                            class="mb-2 h-2 w-20 rounded bg-[#e4e6eb]"
                                        />
                                        <div
                                            class="h-5 w-4/5 rounded-sm bg-[#20211f]"
                                        />
                                        <div
                                            class="mt-2 h-2 w-3/5 rounded bg-[#b8bbc1]"
                                        />
                                    </div>
                                    <div
                                        class="size-12 shrink-0 rounded-sm border border-dashed border-[#c9cbd1] bg-[#f5f6f8] sm:size-14"
                                    />
                                </div>

                                <div
                                    class="mt-3 flex flex-wrap gap-x-2 gap-y-1"
                                >
                                    <span
                                        v-for="index in 3"
                                        :key="index"
                                        class="h-1.5 w-20 rounded bg-[#c9cbd1]"
                                    />
                                </div>

                                <div class="mt-4 space-y-1.5">
                                    <div
                                        v-for="index in 4"
                                        :key="index"
                                        class="h-1.5 rounded bg-[#e2e3e5]"
                                        :class="
                                            index === 4 ? 'w-3/4' : 'w-full'
                                        "
                                    />
                                </div>

                                <section class="mt-5">
                                    <div
                                        class="border-b-2 border-[#20211f] pb-1 text-[9px] font-bold sm:text-[10px]"
                                    >
                                        PENGALAMAN KERJA
                                    </div>
                                    <div
                                        class="mt-3 flex justify-between gap-3"
                                    >
                                        <div
                                            class="h-2 w-2/5 rounded bg-[#30322e]"
                                        />
                                        <div
                                            class="h-2 w-1/5 rounded bg-[#b8bbc1]"
                                        />
                                    </div>
                                    <div
                                        class="mt-2 h-1.5 w-1/3 rounded bg-[#8b8e87]"
                                    />
                                    <div class="mt-3 space-y-1.5">
                                        <div
                                            v-for="index in 3"
                                            :key="index"
                                            class="h-1.5 rounded bg-[#e2e3e5]"
                                            :class="
                                                index === 3 ? 'w-4/5' : 'w-full'
                                            "
                                        />
                                    </div>
                                </section>

                                <section class="mt-5">
                                    <div
                                        class="border-b-2 border-[#20211f] pb-1 text-[9px] font-bold sm:text-[10px]"
                                    >
                                        PENDIDIKAN
                                    </div>
                                    <div
                                        class="mt-3 flex justify-between gap-3"
                                    >
                                        <div
                                            class="h-2 w-2/5 rounded bg-[#30322e]"
                                        />
                                        <div
                                            class="h-2 w-1/5 rounded bg-[#b8bbc1]"
                                        />
                                    </div>
                                    <div
                                        class="mt-2 h-1.5 w-1/2 rounded bg-[#8b8e87]"
                                    />
                                </section>

                                <section class="mt-5">
                                    <div
                                        class="border-b-2 border-[#20211f] pb-1 text-[9px] font-bold sm:text-[10px]"
                                    >
                                        KEAHLIAN
                                    </div>
                                    <div class="mt-3 flex flex-wrap gap-2">
                                        <span
                                            v-for="index in 5"
                                            :key="index"
                                            class="h-2 w-12 rounded bg-[#d9dce3]"
                                        />
                                    </div>
                                </section>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section
                class="border-y border-[#20221f]/10 bg-[#fbfaf7] dark:border-white/10 dark:bg-[#171915]"
            >
                <div
                    class="mx-auto grid max-w-7xl gap-10 px-5 py-16 sm:px-8 sm:py-20 lg:grid-cols-[0.85fr_1.15fr] lg:gap-20 lg:px-12"
                >
                    <div class="max-w-md">
                        <p
                            class="mb-4 text-xs font-semibold tracking-[0.16em] text-[#385cce] uppercase dark:text-[#aebfff]"
                        >
                            Fokus pada isi
                        </p>
                        <h2
                            class="text-3xl leading-tight font-semibold tracking-[-0.05em] sm:text-4xl"
                        >
                            Ceritakan yang kamu kerjakan. Susunannya kami bantu
                            jaga.
                        </h2>
                        <p
                            class="mt-5 text-base leading-7 text-[#62655e] dark:text-[#b7bbb2]"
                        >
                            Mulai dari profil, lalu lengkapi bagian yang
                            menggambarkan perjalananmu. Kamu bisa melihat hasil
                            CV sambil mengisi.
                        </p>
                    </div>

                    <div
                        class="divide-y divide-[#20221f]/10 dark:divide-white/10"
                    >
                        <article
                            class="grid gap-2 py-5 sm:grid-cols-[3rem_1fr] sm:gap-4"
                        >
                            <p
                                class="text-sm font-semibold text-[#385cce] tabular-nums dark:text-[#aebfff]"
                            >
                                01
                            </p>
                            <div>
                                <h3
                                    class="text-lg font-semibold tracking-[-0.02em]"
                                >
                                    Isi bagian yang relevan
                                </h3>
                                <p
                                    class="mt-1.5 max-w-xl text-sm leading-6 text-[#62655e] dark:text-[#b7bbb2]"
                                >
                                    Tambahkan pengalaman kerja, pendidikan,
                                    organisasi, keahlian, dan pencapaian sesuai
                                    kebutuhanmu.
                                </p>
                            </div>
                        </article>
                        <article
                            class="grid gap-2 py-5 sm:grid-cols-[3rem_1fr] sm:gap-4"
                        >
                            <p
                                class="text-sm font-semibold text-[#385cce] tabular-nums dark:text-[#aebfff]"
                            >
                                02
                            </p>
                            <div>
                                <h3
                                    class="text-lg font-semibold tracking-[-0.02em]"
                                >
                                    Periksa sambil menyusun
                                </h3>
                                <p
                                    class="mt-1.5 max-w-xl text-sm leading-6 text-[#62655e] dark:text-[#b7bbb2]"
                                >
                                    Pratinjau mengikuti perubahan isian agar
                                    kamu dapat memeriksa urutan dan isi CV
                                    sebelum mencetaknya.
                                </p>
                            </div>
                        </article>
                        <article
                            class="grid gap-2 py-5 sm:grid-cols-[3rem_1fr] sm:gap-4"
                        >
                            <p
                                class="text-sm font-semibold text-[#385cce] tabular-nums dark:text-[#aebfff]"
                            >
                                03
                            </p>
                            <div>
                                <h3
                                    class="text-lg font-semibold tracking-[-0.02em]"
                                >
                                    Simpan sebagai PDF
                                </h3>
                                <p
                                    class="mt-1.5 max-w-xl text-sm leading-6 text-[#62655e] dark:text-[#b7bbb2]"
                                >
                                    Buka dialog cetak browser dan pilih opsi
                                    simpan ke PDF saat CV siap dibagikan.
                                </p>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            <section
                id="cara-kerja"
                class="scroll-mt-8 bg-[#273c71] text-white dark:bg-[#1d2c52]"
            >
                <div
                    class="mx-auto grid max-w-7xl gap-10 px-5 py-16 sm:px-8 sm:py-20 lg:grid-cols-[0.9fr_1.1fr] lg:items-center lg:gap-16 lg:px-12"
                >
                    <div class="max-w-lg">
                        <p
                            class="mb-4 text-xs font-semibold tracking-[0.16em] text-[#cbd6ff] uppercase"
                        >
                            Mulai dari data yang kamu punya
                        </p>
                        <h2
                            class="text-3xl leading-tight font-semibold tracking-[-0.05em] sm:text-4xl"
                        >
                            Dari isian pertama sampai CV siap dicetak.
                        </h2>
                        <p class="mt-5 text-base leading-7 text-[#e0e6fb]">
                            Tidak perlu merapikan tata letak sendiri. Isi
                            informasimu, cek pratinjau, lalu simpan hasilnya.
                        </p>
                    </div>

                    <ol
                        class="grid gap-3 sm:grid-cols-3 lg:gap-4"
                        aria-label="Langkah membuat CV"
                    >
                        <li
                            class="min-h-36 rounded-xl border border-white/20 bg-white/5 p-5 sm:min-h-40"
                        >
                            <span
                                class="text-xs font-semibold tracking-[0.12em] text-[#cbd6ff]"
                                >LANGKAH 1</span
                            >
                            <h3 class="mt-6 text-base font-semibold">
                                Lengkapi profil
                            </h3>
                            <p class="mt-2 text-sm leading-6 text-[#e0e6fb]">
                                Tulis nama, kontak, dan ringkasan dirimu.
                            </p>
                        </li>
                        <li
                            class="min-h-36 rounded-xl border border-white/20 bg-white/5 p-5 sm:min-h-40"
                        >
                            <span
                                class="text-xs font-semibold tracking-[0.12em] text-[#cbd6ff]"
                                >LANGKAH 2</span
                            >
                            <h3 class="mt-6 text-base font-semibold">
                                Tambahkan pengalaman
                            </h3>
                            <p class="mt-2 text-sm leading-6 text-[#e0e6fb]">
                                Pilih bagian yang ingin kamu tampilkan.
                            </p>
                        </li>
                        <li
                            class="min-h-36 rounded-xl border border-white/20 bg-white/5 p-5 sm:min-h-40"
                        >
                            <span
                                class="text-xs font-semibold tracking-[0.12em] text-[#cbd6ff]"
                                >LANGKAH 3</span
                            >
                            <h3 class="mt-6 text-base font-semibold">
                                Cetak ke PDF
                            </h3>
                            <p class="mt-2 text-sm leading-6 text-[#e0e6fb]">
                                Tinjau halaman sebelum menyimpannya.
                            </p>
                        </li>
                    </ol>
                </div>
            </section>

            <section
                class="mx-auto max-w-7xl px-5 py-16 sm:px-8 sm:py-20 lg:px-12"
            >
                <div
                    class="flex flex-col items-start justify-between gap-8 rounded-[1.5rem] bg-[#e5e9f4] p-7 sm:p-10 lg:flex-row lg:items-center lg:px-12 dark:bg-[#20283a]"
                >
                    <div class="max-w-2xl">
                        <h2
                            class="text-2xl font-semibold tracking-[-0.04em] sm:text-3xl"
                        >
                            Mulai dari pengalaman yang sudah kamu punya.
                        </h2>
                        <p
                            class="mt-3 text-base leading-7 text-[#5a6070] dark:text-[#c4cada]"
                        >
                            Susun CV-mu sedikit demi sedikit, lalu tinjau
                            hasilnya sebelum dicetak.
                        </p>
                    </div>
                    <Link
                        :href="$page.props.auth.user ? dashboard() : register()"
                        class="inline-flex min-h-12 shrink-0 items-center justify-center rounded-lg bg-[#294dbb] px-6 text-sm font-semibold text-white transition-colors hover:bg-[#1f3f9e] focus-visible:outline-2 focus-visible:outline-offset-3 focus-visible:outline-[#385cce] active:bg-[#1a3689] dark:bg-[#aebfff] dark:text-[#172449] dark:hover:bg-[#c4ceff] dark:focus-visible:outline-[#d0d9ff]"
                    >
                        {{ $page.props.auth.user ? 'Buka editor' : 'Buat CV' }}
                    </Link>
                </div>
            </section>
        </main>

        <footer class="border-t border-[#20221f]/10 dark:border-white/10">
            <div
                class="mx-auto flex min-h-20 max-w-7xl flex-col justify-center gap-3 px-5 text-sm text-[#686b64] sm:flex-row sm:items-center sm:justify-between sm:px-8 lg:px-12 dark:text-[#a6aaa1]"
            >
                <Link
                    :href="home()"
                    class="inline-flex min-h-11 w-fit items-center gap-2 rounded-md font-semibold text-[#343731] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#385cce] dark:text-[#e2e4dd] dark:focus-visible:outline-[#d0d9ff]"
                >
                    <AppLogoIcon class="size-4" />
                    CV Builder
                </Link>
                <p>Susun pengalamanmu dengan lebih teratur.</p>
            </div>
        </footer>
    </div>
</template>
