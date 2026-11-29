<script setup>
import { Head, Link } from '@inertiajs/vue3'
import App from '../Layouts/App.vue'

defineProps({
  mode: {
    type: String,
    required: true,
  },
  level: {
    type: [Number, String],
    default: null,
  },
  leaderboard: {
    type: Array,
    required: true,
  },
})

const modes = [
  { id: 'kuis', name: 'Kuis Cepat' },
  { id: 'tts', name: 'Teka-Teki Silang' },
  { id: 'memory', name: 'Memory Card' },
]

function leaderboardUrl(mode, level = null) {
  const query = new URLSearchParams({ mode })

  if (level !== null && level !== '') {
    query.set('level', level)
  }

  return `/peringkat?${query.toString()}`
}

function formatDuration(seconds) {
  return `${Math.floor(seconds / 60)}:${String(seconds % 60).padStart(2, '0')}`
}

function ratingClass(rating) {
  return {
    D: 'border-[#ECCDC4] bg-[#FBEAE7] text-[#8F3124]',
    C: 'border-[#DFD8CE] bg-[#F3EFEA] text-[#5C5349]',
    B: 'border-[#B6D4C3] bg-[#EAF4EE] text-[#264D38]',
    A: 'border-[#C9D3F2] bg-[#EEF1FC] text-[#40539A]',
    S: 'border-[#E8DFB5] bg-[#FCF5C7] text-[#8F7318]',
  }[rating] || 'border-[#DFD8CE] bg-[#F3EFEA] text-[#5C5349]'
}
</script>

<template>
  <Head title="Papan Peringkat | Clinicore" />

  <App>
    <div
      class="min-h-[calc(100vh-73px)] bg-[#FBF8F3] text-[#2B241E] selection:bg-[#E07A6B]/20 selection:text-[#2B241E]"
      style="font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;"
    >
      <main class="mx-auto max-w-5xl px-5 py-10 sm:px-6 sm:py-14">
        
        <!-- Header halaman -->
        <header class="mb-8 flex flex-wrap items-end justify-between gap-4 border-b border-[#EAE2D6] pb-6">
          <div>
            <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.2em] text-[#9A8C7E]">
              <span class="h-1.5 w-1.5 rounded-full bg-[#E07A6B]" />
              <span>Leaderboard Akademik</span>
            </div>
            <h1
              class="mt-2 text-3xl font-normal tracking-tight text-[#2B241E] sm:text-4xl"
              style="font-family: 'Playfair Display', 'Georgia', serif;"
            >
              Papan Peringkat
            </h1>
            <p class="mt-2 text-sm text-[#7A6F64]">
              Peringkat mingguan berdasarkan PTS tertinggi, lalu waktu tercepat. Direset setiap Senin.
            </p>
          </div>

          <Link
            href="/games"
            class="rounded-full bg-[#2B241E] px-6 py-3 text-sm font-semibold text-[#FFFDFB] shadow-[0_6px_16px_rgba(43,36,30,0.1)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#C85A4A]"
          >
            Mulai Bermain &rarr;
          </Link>
        </header>

        <!-- Filter peringkat -->
        <section class="mb-9 rounded-[24px] border border-[#EAE2D6] bg-[#FFFDFB] p-4 shadow-[0_4px_20px_rgba(43,36,30,0.02)] sm:p-5">
          <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <!-- Filter mode -->
            <div>
              <span class="mb-2 block text-[10px] font-bold uppercase tracking-[0.18em] text-[#9A8C7E]">
                Mode Evaluasi
              </span>
              <nav class="flex flex-wrap gap-2" aria-label="Filter mode permainan">
                <Link
                  v-for="gameMode in modes"
                  :key="gameMode.id"
                  :href="leaderboardUrl(gameMode.id, mode === gameMode.id ? level : null)"
                  :class="[
                    'rounded-full border px-4 py-1.5 text-xs font-semibold transition-all duration-200 sm:text-sm',
                    mode === gameMode.id
                      ? 'border-[#2B241E] bg-[#2B241E] text-[#FFFDFB] shadow-2xs'
                      : 'border-[#E5DDD0] bg-[#FAF6F0]/60 text-[#6B6054] hover:border-[#ECCDC4] hover:bg-[#FDF7F5] hover:text-[#2B241E]'
                  ]"
                >
                  {{ gameMode.name }}
                </Link>
              </nav>
            </div>

            <!-- Filter level -->
            <div>
              <span class="mb-2 block text-[10px] font-bold uppercase tracking-[0.18em] text-[#9A8C7E] md:text-right">
                Tingkat Kesulitan
              </span>
              <div class="flex flex-wrap gap-1.5" aria-label="Filter level">
                <Link
                  :href="leaderboardUrl(mode)"
                  :class="[
                    'rounded-full border px-3 py-1.5 text-xs font-semibold transition-all duration-200',
                    !level
                      ? 'border-[#ECCDC4] bg-[#FDF2F0] text-[#9E4234] shadow-2xs'
                      : 'border-[#EAE2D6] bg-[#FFFDFB] text-[#7A6F64] hover:border-[#DFD5C7] hover:text-[#2B241E]'
                  ]"
                >
                  Semua
                </Link>
                <Link
                  v-for="levelNumber in 6"
                  :key="levelNumber"
                  :href="leaderboardUrl(mode, levelNumber)"
                  :class="[
                    'rounded-full border px-3 py-1.5 text-xs font-semibold transition-all duration-200',
                    Number(level) === levelNumber
                      ? 'border-[#ECCDC4] bg-[#FDF2F0] text-[#9E4234] shadow-2xs'
                      : 'border-[#EAE2D6] bg-[#FFFDFB] text-[#7A6F64] hover:border-[#DFD5C7] hover:text-[#2B241E]'
                  ]"
                >
                  Lv. {{ levelNumber }}
                </Link>
              </div>
            </div>
          </div>
        </section>

        <!-- Daftar peringkat -->
        <template v-if="leaderboard.length">
          
          <!-- Tiga peringkat teratas -->
          <section aria-label="Tiga Peringkat Teratas" class="mb-8 grid grid-cols-1 items-end gap-4 md:grid-cols-3">
            
            <!-- Peringkat kedua -->
            <article
              v-if="leaderboard[1]"
              class="order-2 flex flex-col items-center rounded-[28px] border border-[#DFD8CE] bg-[#FFFDFB] p-6 text-center shadow-[0_4px_20px_rgba(43,36,30,0.03)] transition-transform duration-200 hover:-translate-y-1 md:order-1"
            >
              <span
                class="mb-3 inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#DFD8CE] bg-[#F3EFEA] text-xs font-bold text-[#5C5349]"
                style="font-family: 'Playfair Display', 'Georgia', serif;"
              >
                #2
              </span>

              <div class="mb-3 flex h-16 w-16 items-center justify-center rounded-full border border-[#CFC6BA] bg-[#FAF6F0] p-1">
                <img
                  v-if="leaderboard[1].profile_picture_url"
                  :src="leaderboard[1].profile_picture_url"
                  :alt="`Foto profil ${leaderboard[1].username}`"
                  class="h-full w-full rounded-full object-cover"
                >
                <span
                  v-else
                  class="flex h-full w-full items-center justify-center rounded-full bg-[#F3EFEA] text-xl font-medium text-[#5C5349]"
                  style="font-family: 'Playfair Display', 'Georgia', serif;"
                >
                  {{ leaderboard[1].username.charAt(0).toUpperCase() }}
                </span>
              </div>

              <h2
                class="w-full truncate text-lg font-medium text-[#2B241E]"
                style="font-family: 'Playfair Display', 'Georgia', serif;"
              >
                {{ leaderboard[1].username }}
              </h2>
              <p class="mt-0.5 text-xs text-[#8C7F72]">
                Level {{ leaderboard[1].level }}
              </p>
              <span :class="['mt-2 rounded-full border px-3 py-1 text-[10px] font-bold uppercase tracking-[0.12em]', ratingClass(leaderboard[1].rating)]">
                Rating {{ leaderboard[1].rating }}
              </span>

              <div class="mt-4 w-full rounded-2xl border border-[#EFE8DD] bg-[#FAF6F0]/80 px-3 py-2.5">
                <strong
                  class="block text-lg font-semibold text-[#2B241E]"
                  style="font-family: 'Playfair Display', 'Georgia', serif;"
                >
                  {{ leaderboard[1].points }} PTS
                </strong>
                <span class="text-[11px] font-medium text-[#7A6F64]">
                  {{ formatDuration(leaderboard[1].duration_seconds) }}
                </span>
              </div>
            </article>

            <!-- Peringkat pertama -->
            <article
              v-if="leaderboard[0]"
              class="order-1 flex flex-col items-center rounded-[28px] border border-[#E8DFB5] bg-gradient-to-b from-[#FCF9EE] to-[#FFFDFB] p-7 text-center shadow-[0_10px_30px_rgba(143,115,24,0.08)] transition-transform duration-200 hover:-translate-y-1 md:order-2 md:pb-8 md:pt-8"
            >
              <span class="mb-3 inline-flex items-center gap-1.5 rounded-full border border-[#E8DFB5] bg-[#FCF5C7] px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-[#8F7318]">
                <span>✦</span> Peringkat #1
              </span>

              <div class="mb-3.5 flex h-20 w-20 items-center justify-center rounded-full border-2 border-[#D4B85A] bg-[#FFFDFB] p-1 shadow-xs">
                <img
                  v-if="leaderboard[0].profile_picture_url"
                  :src="leaderboard[0].profile_picture_url"
                  :alt="`Foto profil ${leaderboard[0].username}`"
                  class="h-full w-full rounded-full object-cover"
                >
                <span
                  v-else
                  class="flex h-full w-full items-center justify-center rounded-full bg-[#FCF5C7] text-2xl font-medium text-[#8F7318]"
                  style="font-family: 'Playfair Display', 'Georgia', serif;"
                >
                  {{ leaderboard[0].username.charAt(0).toUpperCase() }}
                </span>
              </div>

              <h2
                class="w-full truncate text-xl font-medium text-[#2B241E]"
                style="font-family: 'Playfair Display', 'Georgia', serif;"
              >
                {{ leaderboard[0].username }}
              </h2>
              <p class="mt-0.5 text-xs text-[#8C7F72]">
                Level {{ leaderboard[0].level }} &middot; {{ leaderboard[0].completed_at }}
              </p>
              <span :class="['mt-2 rounded-full border px-3 py-1 text-[10px] font-bold uppercase tracking-[0.12em]', ratingClass(leaderboard[0].rating)]">
                Rating {{ leaderboard[0].rating }}
              </span>

              <div class="mt-4 w-full rounded-2xl border border-[#E8DFB5] bg-[#FCF5C7]/60 px-4 py-3">
                <strong
                  class="block text-xl font-semibold text-[#8F7318]"
                  style="font-family: 'Playfair Display', 'Georgia', serif;"
                >
                  {{ leaderboard[0].points }} PTS
                </strong>
                <span class="text-xs font-medium text-[#6E5C23]">
                  {{ formatDuration(leaderboard[0].duration_seconds) }}
                </span>
              </div>
            </article>

            <!-- Peringkat ketiga -->
            <article
              v-if="leaderboard[2]"
              class="order-3 flex flex-col items-center rounded-[28px] border border-[#ECCDC4] bg-[#FFFDFB] p-6 text-center shadow-[0_4px_20px_rgba(43,36,30,0.03)] transition-transform duration-200 hover:-translate-y-1 md:order-3"
            >
              <span
                class="mb-3 inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#ECCDC4] bg-[#FDF2F0] text-xs font-bold text-[#B55445]"
                style="font-family: 'Playfair Display', 'Georgia', serif;"
              >
                #3
              </span>

              <div class="mb-3 flex h-16 w-16 items-center justify-center rounded-full border border-[#E0A396] bg-[#FAF6F0] p-1">
                <img
                  v-if="leaderboard[2].profile_picture_url"
                  :src="leaderboard[2].profile_picture_url"
                  :alt="`Foto profil ${leaderboard[2].username}`"
                  class="h-full w-full rounded-full object-cover"
                >
                <span
                  v-else
                  class="flex h-full w-full items-center justify-center rounded-full bg-[#FDF2F0] text-xl font-medium text-[#B55445]"
                  style="font-family: 'Playfair Display', 'Georgia', serif;"
                >
                  {{ leaderboard[2].username.charAt(0).toUpperCase() }}
                </span>
              </div>

              <h2
                class="w-full truncate text-lg font-medium text-[#2B241E]"
                style="font-family: 'Playfair Display', 'Georgia', serif;"
              >
                {{ leaderboard[2].username }}
              </h2>
              <p class="mt-0.5 text-xs text-[#8C7F72]">
                Level {{ leaderboard[2].level }}
              </p>
              <span :class="['mt-2 rounded-full border px-3 py-1 text-[10px] font-bold uppercase tracking-[0.12em]', ratingClass(leaderboard[2].rating)]">
                Rating {{ leaderboard[2].rating }}
              </span>

              <div class="mt-4 w-full rounded-2xl border border-[#F3E2DD] bg-[#FDF7F5] px-3 py-2.5">
                <strong
                  class="block text-lg font-semibold text-[#C85A4A]"
                  style="font-family: 'Playfair Display', 'Georgia', serif;"
                >
                  {{ leaderboard[2].points }} PTS
                </strong>
                <span class="text-[11px] font-medium text-[#8C5B52]">
                  {{ formatDuration(leaderboard[2].duration_seconds) }}
                </span>
              </div>
            </article>

          </section>

          <!-- Peringkat lainnya -->
          <section
            v-if="leaderboard.length > 3"
            class="overflow-hidden rounded-[28px] border border-[#EAE2D6] bg-[#FFFDFB] shadow-[0_4px_24px_rgba(43,36,30,0.03)]"
          >
            <div class="border-b border-[#F2ECE2] bg-[#FAF6F0]/70 px-6 py-3 text-[10px] font-bold uppercase tracking-[0.2em] text-[#9A8C7E]">
              Peringkat Selanjutnya
            </div>

            <div class="divide-y divide-[#F2ECE2]">
              <article
                v-for="(player, idx) in leaderboard.slice(3)"
                :key="`${player.username}-${player.completed_at}-${idx + 3}`"
                class="flex items-center gap-4 px-5 py-4 transition-colors hover:bg-[#FAF6F0]/70 sm:px-7"
              >
                <!-- Nomor peringkat -->
                <span
                  class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-[#EFE8DD] bg-[#FAF6F0] text-sm font-semibold text-[#8C7F72]"
                  style="font-family: 'Playfair Display', 'Georgia', serif;"
                >
                  {{ idx + 4 }}
                </span>

                <!-- Avatar pemain -->
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-[#DFD5C7] p-0.5">
                  <img
                    v-if="player.profile_picture_url"
                    :src="player.profile_picture_url"
                    :alt="`Foto profil ${player.username}`"
                    class="h-full w-full rounded-full object-cover"
                  >
                  <span
                    v-else
                    class="flex h-full w-full items-center justify-center rounded-full bg-[#FDF2F0] text-sm font-bold text-[#C85A4A]"
                    style="font-family: 'Playfair Display', 'Georgia', serif;"
                  >
                    {{ player.username.charAt(0).toUpperCase() }}
                  </span>
                </div>

                <!-- Informasi pemain -->
                <div class="min-w-0 flex-1">
                  <h3
                    class="truncate text-base font-medium text-[#2B241E]"
                    style="font-family: 'Playfair Display', 'Georgia', serif;"
                  >
                    {{ player.username }}
                  </h3>
                  <p class="mt-0.5 text-xs text-[#8C7F72]">
                    Level {{ player.level }} &middot; {{ player.completed_at }}
                  </p>
                  <span :class="['mt-1 inline-block rounded-full border px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-[0.12em]', ratingClass(player.rating)]">
                    Rating {{ player.rating }}
                  </span>
                </div>

                <!-- Skor dan durasi -->
                <div class="text-right">
                  <strong
                    class="block text-base font-semibold text-[#2B241E] sm:text-lg"
                    style="font-family: 'Playfair Display', 'Georgia', serif;"
                  >
                    {{ player.points }} PTS
                  </strong>
                  <span class="mt-0.5 inline-block rounded-full bg-[#FAF6F0] px-2.5 py-0.5 text-[11px] font-medium text-[#7A6F64]">
                    {{ formatDuration(player.duration_seconds) }}
                  </span>
                </div>
              </article>
            </div>
          </section>

        </template>

        <!-- Tampilan kosong -->
        <section
          v-else
          class="overflow-hidden rounded-[28px] border border-[#EAE2D6] bg-[#FFFDFB] px-6 py-16 text-center shadow-[0_4px_24px_rgba(43,36,30,0.03)]"
        >
          <p
            class="text-xl font-medium text-[#2B241E]"
            style="font-family: 'Playfair Display', 'Georgia', serif;"
          >
            Belum ada hasil untuk filter ini.
          </p>
          <p class="mx-auto mt-2 max-w-md text-sm text-[#8C7F72]">
            Selesaikan level untuk menjadi pemain pertama yang tercatat di papan peringkat minggu ini.
          </p>
        </section>

      </main>
    </div>
  </App>
</template>