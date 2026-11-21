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

const avatarIcons = {
  avatar_1: '👨‍⚕️',
  avatar_2: '👩‍⚕️',
  avatar_3: '🫀',
  avatar_4: '🧠',
}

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
</script>

<template>
  <Head title="Papan Peringkat | Clinicore" />

  <App>
    <main class="mx-auto max-w-5xl px-5 py-10 sm:px-6 sm:py-14">
      <header class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
          <span class="text-xs font-bold tracking-widest text-teal-700">LEADERBOARD</span>
          <h1 class="mt-2 text-3xl font-extrabold text-slate-900 sm:text-4xl">Papan Peringkat</h1>
          <p class="mt-2 text-sm text-slate-500">Peringkat mingguan berdasarkan PTS tertinggi, lalu waktu tercepat. Direset setiap Senin.</p>
        </div>
        <Link href="/games" class="rounded-xl bg-teal-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-teal-700">Mulai bermain</Link>
      </header>

      <nav class="flex flex-wrap gap-2" aria-label="Filter mode permainan">
        <Link
          v-for="gameMode in modes"
          :key="gameMode.id"
          :href="leaderboardUrl(gameMode.id, mode === gameMode.id ? level : null)"
          :class="['rounded-full px-4 py-2 text-sm font-bold transition', mode === gameMode.id ? 'bg-slate-900 text-white' : 'border border-slate-200 bg-white text-slate-600 hover:border-teal-300']"
        >
          {{ gameMode.name }}
        </Link>
      </nav>

      <div class="mt-4 flex flex-wrap gap-2" aria-label="Filter level">
        <Link
          :href="leaderboardUrl(mode)"
          :class="['rounded-full px-3 py-1.5 text-xs font-bold transition', !level ? 'bg-teal-600 text-white' : 'border border-slate-200 bg-white text-slate-600']"
        >
          Semua level
        </Link>
        <Link
          v-for="levelNumber in 6"
          :key="levelNumber"
          :href="leaderboardUrl(mode, levelNumber)"
          :class="['rounded-full px-3 py-1.5 text-xs font-bold transition', Number(level) === levelNumber ? 'bg-teal-600 text-white' : 'border border-slate-200 bg-white text-slate-600']"
        >
          Level {{ levelNumber }}
        </Link>
      </div>

      <section class="mt-6 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div v-if="leaderboard.length" class="divide-y divide-slate-100">
          <article
            v-for="(player, index) in leaderboard"
            :key="`${player.username}-${player.completed_at}-${index}`"
            class="flex items-center gap-4 px-5 py-4 sm:px-7"
          >
            <span :class="['flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-sm font-extrabold', index === 0 ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-600']">{{ index + 1 }}</span>
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-teal-50 text-2xl">{{ avatarIcons[player.avatar] }}</span>
            <div class="min-w-0 flex-1">
              <h2 class="truncate font-bold text-slate-900">{{ player.username }}</h2>
              <p class="mt-1 text-xs text-slate-500">Level {{ player.level }} · {{ player.completed_at }}</p>
            </div>
            <div class="text-right">
              <strong class="block text-lg text-teal-700">{{ player.points }} PTS</strong>
              <span class="text-xs font-semibold text-slate-500">{{ formatDuration(player.duration_seconds) }}</span>
            </div>
          </article>
        </div>
        <div v-else class="px-6 py-16 text-center">
          <p class="text-lg font-bold text-slate-800">Belum ada hasil untuk filter ini.</p>
          <p class="mt-2 text-sm text-slate-500">Selesaikan level untuk menjadi pemain pertama di papan peringkat.</p>
        </div>
      </section>
    </main>
  </App>
</template>
