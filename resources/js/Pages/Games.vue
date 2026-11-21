<script setup>
import { computed, ref, watch } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import { DocumentTextIcon, PuzzlePieceIcon, Squares2X2Icon, UserCircleIcon, PlayIcon } from '@heroicons/vue/24/outline'
import App from '../Layouts/App.vue'

const props = defineProps({
  levels: {
    type: Object,
    required: true,
  },
})

const form = useForm({
  username: '',
  avatar: '',
  game_level_id: '',
})

const selectedMode = ref('kuis')

const avatars = [
  { id: 'avatar_1', name: 'Dokter Budi', icon: '👨‍⚕️', color: 'bg-blue-100 text-blue-600' },
  { id: 'avatar_2', name: 'Suster Rini', icon: '👩‍⚕️', color: 'bg-pink-100 text-pink-600' },
  { id: 'avatar_3', name: 'Si Jantung', icon: '🫀', color: 'bg-red-100 text-red-500' },
  { id: 'avatar_4', name: 'Otak Genius', icon: '🧠', color: 'bg-purple-100 text-purple-500' },
]

const modes = [
  { id: 'kuis', name: 'Kuis Cepat', icon: DocumentTextIcon, description: 'Pilih jawaban yang benar dari empat pilihan.' },
  { id: 'tts', name: 'Teka-Teki Silang', icon: PuzzlePieceIcon, description: 'Pecahkan petunjuk dan isi istilah anatomi.' },
  { id: 'memory', name: 'Memory Card', icon: Squares2X2Icon, description: 'Buka kartu dan cocokkan pasangan anatomi.' },
]

const availableLevels = computed(() => props.levels[selectedMode.value] ?? [])
const selectedLevel = computed(() => availableLevels.value.find((level) => level.id === form.game_level_id))

function formatDuration(seconds) {
  return `${Math.floor(seconds / 60)}:${String(seconds % 60).padStart(2, '0')}`
}

watch(selectedMode, () => {
  form.game_level_id = ''
})

function startGame() {
  form.transform((data) => ({ ...data, username: data.username.trim() }))
    .post('/games/attempts')
}
</script>

<template>
  <Head title="Games Anatomi | Clinicore" />

  <App>
    <main class="mx-auto max-w-5xl px-5 py-10 sm:px-6 sm:py-14">
      <header class="mb-10 text-center">
        <span class="mb-4 inline-flex rounded-full border border-teal-100 bg-teal-50 px-3 py-1 text-xs font-bold tracking-wide text-teal-700">ARENA TANTANGAN</span>
        <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Arena Evaluasi Anatomi</h1>
        <p class="mx-auto mt-3 max-w-2xl text-sm leading-6 text-slate-500 sm:text-base">Bermain tanpa login. Pilih nama, avatar, mode, dan level untuk mulai tantangan.</p>
      </header>

      <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 p-6 sm:p-8">
          <h2 class="mb-4 flex items-center gap-3 text-lg font-bold text-slate-900">
            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-slate-900 text-xs text-white">1</span>
            Nama pemain
          </h2>
          <div class="relative max-w-md">
            <UserCircleIcon class="absolute left-3 top-3.5 h-5 w-5 text-slate-400" />
            <input
              v-model="form.username"
              type="text"
              maxlength="32"
              autocomplete="nickname"
              placeholder="Contoh: MahasiswaCerdas"
              class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 font-medium text-slate-700 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500"
            >
          </div>
          <p class="mt-2 text-xs text-slate-400">Nama ini akan terlihat di papan peringkat.</p>
          <p v-if="form.errors.username" class="mt-2 text-sm text-red-600">{{ form.errors.username }}</p>
        </div>

        <div class="border-b border-slate-100 bg-slate-50/60 p-6 sm:p-8">
          <h2 class="mb-4 flex items-center gap-3 text-lg font-bold text-slate-900">
            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-slate-900 text-xs text-white">2</span>
            Pilih avatar
          </h2>
          <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
            <button
              v-for="avatar in avatars"
              :key="avatar.id"
              type="button"
              :aria-pressed="form.avatar === avatar.id"
              :class="[
                'flex flex-col items-center gap-3 rounded-2xl border-2 bg-white p-4 text-center transition',
                form.avatar === avatar.id ? 'border-teal-500 shadow-sm' : 'border-transparent hover:border-slate-200',
              ]"
              @click="form.avatar = avatar.id"
            >
              <span :class="['flex h-14 w-14 items-center justify-center rounded-full text-3xl', avatar.color]">{{ avatar.icon }}</span>
              <span class="text-sm font-bold text-slate-700">{{ avatar.name }}</span>
            </button>
          </div>
          <p v-if="form.errors.avatar" class="mt-3 text-sm text-red-600">{{ form.errors.avatar }}</p>
        </div>

        <div class="p-6 sm:p-8">
          <h2 class="mb-4 flex items-center gap-3 text-lg font-bold text-slate-900">
            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-slate-900 text-xs text-white">3</span>
            Mode tantangan
          </h2>
          <div class="grid gap-3 md:grid-cols-3">
            <button
              v-for="mode in modes"
              :key="mode.id"
              type="button"
              :aria-pressed="selectedMode === mode.id"
              :class="[
                'rounded-2xl border-2 p-5 text-left transition',
                selectedMode === mode.id ? 'border-teal-500 bg-teal-50/60' : 'border-slate-200 hover:border-teal-300',
              ]"
              @click="selectedMode = mode.id"
            >
              <component :is="mode.icon" class="mb-3 h-7 w-7 text-teal-600" />
              <h3 class="font-bold text-slate-900">{{ mode.name }}</h3>
              <p class="mt-1 text-xs leading-5 text-slate-500">{{ mode.description }}</p>
            </button>
          </div>

          <div class="mt-8 flex flex-wrap items-end justify-between gap-3">
            <div>
              <h3 class="font-bold text-slate-900">Pilih level</h3>
              <p class="mt-1 text-xs text-slate-500">Jumlah soal tiap level dikelola admin. Selesaikan level sebelumnya untuk membuka level berikutnya.</p>
            </div>
            <Link href="/peringkat" class="text-sm font-bold text-teal-700 hover:text-teal-800">Lihat papan peringkat →</Link>
          </div>

          <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-6">
            <button
              v-for="level in availableLevels"
              :key="level.id"
              type="button"
              :disabled="level.question_count === 0 || !level.is_unlocked"
              :aria-pressed="form.game_level_id === level.id"
              :class="[
                'rounded-2xl border p-4 text-left transition',
                level.question_count === 0 || !level.is_unlocked ? 'cursor-not-allowed border-slate-100 bg-slate-50 text-slate-400' :
                  form.game_level_id === level.id ? 'border-teal-500 bg-teal-50' : 'border-slate-200 hover:border-teal-300',
              ]"
              @click="form.game_level_id = level.id"
            >
              <span class="block text-xs font-semibold uppercase tracking-wide">Level</span>
              <span class="mt-1 block text-2xl font-extrabold">{{ level.level }}</span>
              <span class="mt-2 block text-xs">
                {{ level.question_count === 0 ? 'Belum tersedia' : `${level.question_count} soal` }}
              </span>
              <span v-if="level.question_count > 0 && !level.is_unlocked" class="mt-1 block text-xs">Selesaikan level {{ level.level - 1 }}</span>
              <span v-else-if="level.is_completed" class="mt-1 block text-xs">Selesai · {{ formatDuration(level.time_limit_seconds) }}</span>
              <span v-else-if="level.question_count > 0" class="mt-1 block text-xs">{{ formatDuration(level.time_limit_seconds) }}</span>
            </button>
          </div>
          <p v-if="form.errors.game_level_id" class="mt-3 text-sm text-red-600">{{ form.errors.game_level_id }}</p>
        </div>
      </section>

      <aside class="mt-5 rounded-2xl border border-teal-100 bg-teal-50 p-4 text-sm leading-6 text-teal-900">
        <strong>Skor:</strong> jawaban benar +10 PTS, salah −2 PTS, dan kosong 0 PTS. Peringkat mengutamakan PTS tertinggi, lalu waktu tercepat.
      </aside>

      <div class="mt-6 flex flex-col-reverse items-stretch justify-between gap-3 sm:flex-row sm:items-center">
        <p v-if="selectedLevel" class="text-sm text-slate-500">{{ modes.find((mode) => mode.id === selectedMode)?.name }} · Level {{ selectedLevel.level }} · {{ selectedLevel.time_limit_seconds }} detik</p>
        <span v-else class="text-sm text-slate-400">Pilih level yang tersedia untuk melanjutkan.</span>
        <button
          type="button"
          :disabled="form.processing || !form.username.trim() || !form.avatar || !selectedLevel"
          class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-600 px-6 py-3 font-bold text-white shadow-lg shadow-teal-500/20 transition hover:bg-teal-700 disabled:cursor-not-allowed disabled:bg-slate-300 disabled:shadow-none"
          @click="startGame"
        >
          <PlayIcon class="h-5 w-5" />
          {{ form.processing ? 'Menyiapkan permainan…' : 'Mulai bermain' }}
        </button>
      </div>
    </main>
  </App>
</template>
