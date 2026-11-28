<script setup>
import { Head, Link } from '@inertiajs/vue3'
import App from '../Layouts/App.vue'
import { BeakerIcon, BookOpenIcon, TrophyIcon } from '@heroicons/vue/24/outline'
</script>

<template>
  <Head title="Beranda | Clinicore" />

  <App>
    <div
      class="min-h-[calc(100vh-73px)] bg-[#FBF8F3] text-[#2B241E] selection:bg-[#E07A6B]/20 selection:text-[#2B241E]"
      style="font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;"
    >
      <!-- Hero Section Editorial -->
      <main class="relative mx-auto flex max-w-5xl flex-col items-center px-6 pb-28 pt-20 text-center lg:pt-28">
        <!-- Lencana Status -->
        <div class="mb-8 inline-flex items-center gap-2.5 rounded-full border border-[#ECCDC4] bg-[#FDF2F0] px-4 py-1.5 text-xs font-semibold tracking-wide text-[#9E4234] shadow-2xs">
          <span class="relative flex h-2 w-2">
            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#E07A6B] opacity-75" />
            <span class="relative inline-flex h-2 w-2 rounded-full bg-[#C85A4A]" />
          </span>
          Platform Edukasi Medis Mahasiswa
        </div>

        <!-- Headline Serif -->
        <h1
          class="mb-7 max-w-4xl text-4xl font-normal leading-[1.15] tracking-tight text-[#2B241E] sm:text-6xl md:text-[68px]"
          style="font-family: 'Playfair Display', 'Georgia', serif;"
        >
          Kuasai Anatomi Manusia. <br>
          <span class="italic text-[#C85A4A]">Lebih Cepat, Lebih Tajam.</span>
        </h1>

        <!-- Deskripsi -->
        <p class="mb-11 max-w-2xl text-base leading-relaxed text-[#6B6054] sm:text-lg">
          Akses modul pembelajaran interaktif untuk Tulang, Otot, dan Organ. Uji pemahaman Anda melalui evaluasi berjangka waktu dan raih posisi teratas di papan peringkat akademik.
        </p>

        <!-- Tombol CTA -->
        <div class="flex flex-col gap-4 sm:flex-row">
          <Link
            href="/modul"
            class="rounded-full bg-[#2B241E] px-8 py-3.5 text-sm font-semibold text-[#FFFDFB] shadow-[0_8px_20px_rgba(43,36,30,0.12)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#C85A4A]"
          >
            Jelajahi Modul Pembelajaran
          </Link>
          <Link
            href="/games"
            class="rounded-full border border-[#DFD5C7] bg-[#FFFDFB] px-8 py-3.5 text-sm font-semibold text-[#2B241E] shadow-2xs transition-all duration-200 hover:-translate-y-0.5 hover:border-[#E07A6B] hover:bg-[#FDF2F0]/60 hover:text-[#C85A4A]"
          >
            Mulai Ujian Evaluasi &rarr;
          </Link>
        </div>
      </main>

      <!-- Grid Fitur Editorial -->
      <section class="border-t border-[#EAE2D6] bg-[#FFFDFB] py-24">
        <div class="mx-auto max-w-7xl px-6">
          <div class="mb-16 text-center">
            <div class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.22em] text-[#9A8C7E]">
              <span class="h-1.5 w-1.5 rounded-full bg-[#E07A6B]" />
              <span>Fitur Unggulan</span>
            </div>
            <h2
              class="mt-3 text-3xl font-normal text-[#2B241E] sm:text-4xl"
              style="font-family: 'Playfair Display', 'Georgia', serif;"
            >
              Fitur Unggulan Clinicore
            </h2>
            <p class="mx-auto mt-3 max-w-xl text-sm text-[#7A6F64] sm:text-base">
              Belajar anatomi manusia dengan pendekatan visual yang terstruktur, efektif, dan menyenangkan.
            </p>
          </div>

          <div class="grid grid-cols-1 gap-7 md:grid-cols-3">
            <!-- Kartu Fitur 1 -->
            <div class="group flex flex-col justify-between rounded-[28px] border border-[#EAE2D6] bg-[#FBF8F3] p-8 transition-all duration-200 hover:-translate-y-1 hover:border-[#ECCDC4] hover:bg-[#FDF7F5] hover:shadow-[0_12px_30px_rgba(43,36,30,0.04)]">
              <div>
                <div class="mb-6 flex h-12 w-12 items-center justify-center rounded-2xl border border-[#ECCDC4] bg-[#FDF2F0] text-[#C85A4A]">
                  <BookOpenIcon class="h-6 w-6" />
                </div>
                <h3
                  class="mb-2.5 text-xl font-medium text-[#2B241E]"
                  style="font-family: 'Playfair Display', 'Georgia', serif;"
                >
                  3 Modul Pembelajaran
                </h3>
                <p class="mb-6 text-sm leading-relaxed text-[#6B6054]">
                  Materi terstruktur yang membedah sistem kerangka (Tulang), jaringan Otot, dan Organ vital dalam 3 seksi halaman terpisah.
                </p>
              </div>
              <Link
                href="/modul"
                class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#C85A4A] transition-colors group-hover:text-[#9E4234]"
              >
                <span>Pelajari Lebih Lanjut</span>
                <span class="transition-transform duration-200 group-hover:translate-x-1">&rarr;</span>
              </Link>
            </div>

            <!-- Kartu Fitur 2 -->
            <div class="group flex flex-col justify-between rounded-[28px] border border-[#EAE2D6] bg-[#FBF8F3] p-8 transition-all duration-200 hover:-translate-y-1 hover:border-[#DDD6F3] hover:bg-[#F9F8FD] hover:shadow-[0_12px_30px_rgba(43,36,30,0.04)]">
              <div>
                <div class="mb-6 flex h-12 w-12 items-center justify-center rounded-2xl border border-[#E5E0F5] bg-[#F7F5FD] text-[#6E59CF]">
                  <BeakerIcon class="h-6 w-6" />
                </div>
                <h3
                  class="mb-2.5 text-xl font-medium text-[#2B241E]"
                  style="font-family: 'Playfair Display', 'Georgia', serif;"
                >
                  3 Mode Games (6 Level)
                </h3>
                <p class="mb-6 text-sm leading-relaxed text-[#6B6054]">
                  Uji pemahaman anatomi dengan mode Kuis, Teka-Teki Silang, dan Memory Card. Setiap mode memiliki 6 level dengan 5 soal.
                </p>
              </div>
              <Link
                href="/games"
                class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#6E59CF] transition-colors group-hover:text-[#533EB5]"
              >
                <span>Mulai Bermain</span>
                <span class="transition-transform duration-200 group-hover:translate-x-1">&rarr;</span>
              </Link>
            </div>

            <!-- Kartu Fitur 3 -->
            <div class="group flex flex-col justify-between rounded-[28px] border border-[#EAE2D6] bg-[#FBF8F3] p-8 transition-all duration-200 hover:-translate-y-1 hover:border-[#E8DFB5] hover:bg-[#FCFBF4] hover:shadow-[0_12px_30px_rgba(43,36,30,0.04)]">
              <div>
                <div class="mb-6 flex h-12 w-12 items-center justify-center rounded-2xl border border-[#EDE2A6] bg-[#FCF5C7]/70 text-[#8F7318]">
                  <TrophyIcon class="h-6 w-6" />
                </div>
                <h3
                  class="mb-2.5 text-xl font-medium text-[#2B241E]"
                  style="font-family: 'Playfair Display', 'Georgia', serif;"
                >
                  Papan Peringkat Real-time
                </h3>
                <p class="mb-6 text-sm leading-relaxed text-[#6B6054]">
                  Kumpulkan poin, perbaiki time-count Anda, dan raih lencana khusus (badges) untuk memuncaki papan skor di kelas Anda.
                </p>
              </div>
              <Link
                href="/peringkat"
                class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#8F7318] transition-colors group-hover:text-[#6B540E]"
              >
                <span>Pelajari Lebih Lanjut</span>
                <span class="transition-transform duration-200 group-hover:translate-x-1">&rarr;</span>
              </Link>
            </div>
          </div>
        </div>
      </section>
    </div>
  </App>
</template>