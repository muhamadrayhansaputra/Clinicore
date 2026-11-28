<script setup>
import { Head, Link } from '@inertiajs/vue3'
import App from '../../Layouts/App.vue'

defineProps({
  result: {
    type: Object,
    required: true,
  },
})

const modeNames = {
  kuis: 'Kuis Cepat',
  tts: 'Teka-Teki Silang',
  memory: 'Memory Card',
}

function formatDuration(seconds) {
  return `${Math.floor(seconds / 60)}:${String(seconds % 60).padStart(2, '0')}`
}
</script>

<template>
  <Head title="Hasil Permainan | Clinicore" />

  <App>
    <div
      class="min-h-[calc(100vh-73px)] bg-[#FBF8F3] text-[#2B241E] selection:bg-[#E07A6B]/20 selection:text-[#2B241E]"
      style="font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;"
    >
      <main class="mx-auto max-w-4xl px-5 py-10 sm:px-6 sm:py-14">
        
        <!-- Kartu Ringkasan Skor Editorial -->
        <header class="overflow-hidden rounded-[28px] border border-[#EAE2D6] bg-[#FFFDFB] text-center shadow-[0_4px_24px_rgba(43,36,30,0.03)]">
          <!-- Aksen pita lembut di bagian atas -->
          <div class="h-3 w-full bg-gradient-to-r from-[#FDF2F0] via-[#FCF5C7]/80 to-[#F7F5FD]" />

          <div class="p-7 sm:p-10">
            <!-- Avatar dengan Bingkai Lingkaran Ganda -->
            <div class="mx-auto flex h-18 w-18 items-center justify-center rounded-full border border-[#D48C7E] bg-[#FAF6F0] p-1 shadow-2xs">
              <img
                v-if="result.profile_picture_url"
                :src="result.profile_picture_url"
                :alt="`Foto profil ${result.username}`"
                class="h-full w-full rounded-full object-cover"
              >
              <div
                v-else
                class="flex h-full w-full items-center justify-center rounded-full bg-[#FDF2F0] text-2xl font-medium text-[#C85A4A]"
                style="font-family: 'Playfair Display', 'Georgia', serif;"
              >
                {{ result.username.charAt(0).toUpperCase() }}
              </div>
            </div>

            <div class="mt-4 inline-flex items-center gap-2 rounded-full border border-[#ECCDC4] bg-[#FDF2F0] px-3.5 py-1 text-[11px] font-bold uppercase tracking-[0.18em] text-[#9E4234]">
              <span class="h-1.5 w-1.5 rounded-full bg-[#E07A6B]" />
              <span>{{ result.username }} &middot; {{ modeNames[result.mode] }} Level {{ result.level }}</span>
            </div>

            <h1
              class="mt-4 text-5xl font-normal tracking-tight text-[#2B241E] sm:text-6xl"
              style="font-family: 'Playfair Display', 'Georgia', serif;"
            >
              {{ result.points }} <span class="text-2xl italic text-[#C85A4A] sm:text-3xl">PTS</span>
            </h1>

            <p class="mt-3 inline-block rounded-full bg-[#FAF6F0] px-4 py-1.5 text-xs font-medium text-[#7A6F64]">
              Waktu pengerjaan: <strong class="font-semibold text-[#2B241E]">{{ formatDuration(result.duration_seconds) }}</strong>
            </p>
          </div>
        </header>

        <!-- Grid Statistik Ringkas (Benar, Salah, Kosong) -->
        <section class="mt-6 grid grid-cols-3 gap-3.5">
          <div class="rounded-2xl border border-[#B6D4C3] bg-[#EAF4EE] p-4 text-center shadow-2xs sm:p-5">
            <strong
              class="block text-2xl font-semibold text-[#264D38] sm:text-3xl"
              style="font-family: 'Playfair Display', 'Georgia', serif;"
            >
              {{ result.correct_count }}
            </strong>
            <span class="mt-1 block text-[11px] font-bold uppercase tracking-[0.16em] text-[#35664C]">
              Benar
            </span>
          </div>

          <div class="rounded-2xl border border-[#ECCDC4] bg-[#FBEAE7] p-4 text-center shadow-2xs sm:p-5">
            <strong
              class="block text-2xl font-semibold text-[#8F3124] sm:text-3xl"
              style="font-family: 'Playfair Display', 'Georgia', serif;"
            >
              {{ result.wrong_count }}
            </strong>
            <span class="mt-1 block text-[11px] font-bold uppercase tracking-[0.16em] text-[#A63D2E]">
              Salah
            </span>
          </div>

          <div class="rounded-2xl border border-[#E5DDD0] bg-[#FAF6F0] p-4 text-center shadow-2xs sm:p-5">
            <strong
              class="block text-2xl font-semibold text-[#5C5346] sm:text-3xl"
              style="font-family: 'Playfair Display', 'Georgia', serif;"
            >
              {{ result.unanswered_count }}
            </strong>
            <span class="mt-1 block text-[11px] font-bold uppercase tracking-[0.16em] text-[#8C7F72]">
              Kosong
            </span>
          </div>
        </section>

        <!-- Bagian Tinjauan Jawaban -->
        <section class="mt-9">
          <div class="mb-5 flex items-center justify-between border-b border-[#EAE2D6] pb-3.5">
            <h2
              class="text-2xl font-normal text-[#2B241E]"
              style="font-family: 'Playfair Display', 'Georgia', serif;"
            >
              Tinjau Jawaban
            </h2>
            <span class="text-[11px] font-bold uppercase tracking-[0.18em] text-[#9A8C7E]">
              {{ result.questions.length }} Soal
            </span>
          </div>

          <ol class="space-y-4">
            <li
              v-for="question in result.questions"
              :key="question.position"
              class="rounded-[24px] border border-[#EAE2D6] bg-[#FFFDFB] p-5 shadow-[0_4px_20px_rgba(43,36,30,0.02)] sm:p-6"
            >
              <div class="flex flex-wrap items-start justify-between gap-3">
                <h3
                  class="text-base font-medium leading-relaxed text-[#2B241E] sm:text-lg"
                  style="font-family: 'Playfair Display', 'Georgia', serif;"
                >
                  <span class="mr-1.5 text-[#9A8C7E]">{{ question.position }}.</span>
                  {{ question.prompt }}
                </h3>

                <span
                  :class="[
                    'shrink-0 rounded-full border px-3 py-1 text-[10px] font-bold uppercase tracking-[0.16em]',
                    question.status === 'benar'
                      ? 'border-[#B6D4C3] bg-[#EAF4EE] text-[#264D38]'
                      : question.status === 'salah'
                        ? 'border-[#ECCDC4] bg-[#FBEAE7] text-[#8F3124]'
                        : 'border-[#E5DDD0] bg-[#FAF6F0] text-[#7A6F64]'
                  ]"
                >
                  {{ question.status }}
                </span>
              </div>

              <div class="mt-4 space-y-1.5 border-t border-[#F2ECE2] pt-3.5 text-sm">
                <p class="text-[#6B6054]">
                  Jawaban Anda:
                  <strong class="font-semibold text-[#2B241E]">
                    {{ question.answer || 'Tidak dijawab' }}
                  </strong>
                </p>
                <p v-if="question.status !== 'benar'" class="font-medium text-[#2E6F4E]">
                  Jawaban benar: <strong class="font-semibold">{{ question.correct_answer }}</strong>
                </p>
              </div>
            </li>
          </ol>
        </section>

        <!-- Tombol Navigasi Bawah -->
        <div class="mt-9 flex flex-col gap-3 sm:flex-row sm:justify-center">
          <Link
            href="/games"
            class="rounded-full bg-[#2B241E] px-7 py-3.5 text-center text-sm font-semibold text-[#FFFDFB] shadow-[0_6px_16px_rgba(43,36,30,0.12)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#C85A4A]"
          >
            Main Level Lain
          </Link>
          <Link
            :href="`/peringkat?mode=${result.mode}&level=${result.level}`"
            class="rounded-full border border-[#DFD5C7] bg-[#FFFDFB] px-7 py-3.5 text-center text-sm font-semibold text-[#2B241E] shadow-2xs transition-all duration-200 hover:-translate-y-0.5 hover:border-[#ECCDC4] hover:bg-[#FDF7F5] hover:text-[#C85A4A]"
          >
            Lihat Peringkat Level Ini &rarr;
          </Link>
        </div>

      </main>
    </div>
  </App>
</template>
