<script setup>
import { Head, Link } from '@inertiajs/vue3'
import App from '../../Layouts/App.vue'

defineProps({
  result: {
    type: Object,
    required: true,
  },
})

const avatarIcons = {
  avatar_1: '👨‍⚕️',
  avatar_2: '👩‍⚕️',
  avatar_3: '🫀',
  avatar_4: '🧠',
}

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
    <main class="mx-auto max-w-4xl px-5 py-10 sm:px-6 sm:py-14">
      <header class="rounded-3xl bg-slate-900 p-7 text-center text-white sm:p-10">
        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-white/10 text-4xl">{{ avatarIcons[result.avatar] }}</div>
        <p class="mt-4 text-sm font-semibold text-teal-300">{{ result.username }} · {{ modeNames[result.mode] }} Level {{ result.level }}</p>
        <h1 class="mt-2 text-5xl font-extrabold">{{ result.points }} <span class="text-2xl text-teal-300">PTS</span></h1>
        <p class="mt-2 text-sm text-slate-300">Waktu pengerjaan {{ formatDuration(result.duration_seconds) }}</p>
      </header>

      <section class="mt-5 grid grid-cols-3 gap-3">
        <div class="rounded-2xl border border-teal-100 bg-teal-50 p-4 text-center">
          <strong class="block text-2xl text-teal-800">{{ result.correct_count }}</strong>
          <span class="text-xs font-semibold text-teal-700">Benar</span>
        </div>
        <div class="rounded-2xl border border-rose-100 bg-rose-50 p-4 text-center">
          <strong class="block text-2xl text-rose-800">{{ result.wrong_count }}</strong>
          <span class="text-xs font-semibold text-rose-700">Salah</span>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-center">
          <strong class="block text-2xl text-slate-700">{{ result.unanswered_count }}</strong>
          <span class="text-xs font-semibold text-slate-500">Kosong</span>
        </div>
      </section>

      <section class="mt-8">
        <h2 class="mb-4 text-xl font-bold text-slate-900">Tinjau jawaban</h2>
        <ol class="space-y-3">
          <li
            v-for="question in result.questions"
            :key="question.position"
            class="rounded-2xl border border-slate-200 bg-white p-5"
          >
            <div class="flex flex-wrap items-start justify-between gap-2">
              <h3 class="font-bold text-slate-900">{{ question.position }}. {{ question.prompt }}</h3>
              <span :class="['rounded-full px-3 py-1 text-xs font-bold', question.status === 'benar' ? 'bg-teal-50 text-teal-700' : question.status === 'salah' ? 'bg-rose-50 text-rose-700' : 'bg-slate-100 text-slate-600']">
                {{ question.status }}
              </span>
            </div>
            <p class="mt-3 text-sm text-slate-600">Jawaban Anda: {{ question.answer || 'Tidak dijawab' }}</p>
            <p v-if="question.status !== 'benar'" class="mt-1 text-sm font-semibold text-teal-800">Jawaban benar: {{ question.correct_answer }}</p>
          </li>
        </ol>
      </section>

      <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:justify-center">
        <Link href="/games" class="rounded-xl bg-teal-600 px-6 py-3 text-center font-bold text-white transition hover:bg-teal-700">Main level lain</Link>
        <Link :href="`/peringkat?mode=${result.mode}&level=${result.level}`" class="rounded-xl border border-slate-200 bg-white px-6 py-3 text-center font-bold text-slate-700 transition hover:border-teal-400">Lihat peringkat level ini</Link>
      </div>
    </main>
  </App>
</template>
