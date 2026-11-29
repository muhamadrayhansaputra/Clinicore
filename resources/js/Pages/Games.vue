<script setup>
import { computed, ref, watch } from 'vue'
import { Head, Link, useForm, usePage } from '@inertiajs/vue3'
import { DocumentTextIcon, PuzzlePieceIcon, Squares2X2Icon, PlayIcon } from '@heroicons/vue/24/outline'
import App from '../Layouts/App.vue'

const props = defineProps({
  levels: {
    type: Object,
    required: true,
  },
})

const page = usePage()
const user = computed(() => page.props.auth.user)
const form = useForm({
  game_level_id: '',
})

const selectedMode = ref('kuis')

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
  form.post('/games/attempts')
}
</script>

<template>
  <Head title="Games Anatomi | Clinicore" />

  <App>
    <div
      class="min-h-[calc(100vh-73px)] bg-[#FBF8F3] text-[#2B241E] selection:bg-[#E07A6B]/20 selection:text-[#2B241E]"
      style="font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;"
    >
      <main class="mx-auto max-w-6xl px-5 py-10 sm:px-6 sm:py-14">
        
        <!-- Header halaman -->
        <header class="mb-9 flex flex-wrap items-end justify-between gap-4 border-b border-[#EAE2D6] pb-6">
          <div>
            <div class="mb-2.5 inline-flex items-center gap-2 rounded-full border border-[#ECCDC4] bg-[#FDF2F0] px-3.5 py-1 text-[11px] font-bold uppercase tracking-[0.2em] text-[#9E4234]">
              <span class="h-1.5 w-1.5 rounded-full bg-[#E07A6B]" />
              <span>Arena Tantangan</span>
            </div>
            <h1
              class="text-3xl font-normal tracking-tight text-[#2B241E] sm:text-4xl"
              style="font-family: 'Playfair Display', 'Georgia', serif;"
            >
              Arena Evaluasi Anatomi
            </h1>
            <p class="mt-1.5 max-w-xl text-sm text-[#7A6F64]">
              Pilih mode evaluasi dan tingkat kesulitan untuk menguji ketajaman pemahaman anatomi Anda.
            </p>
          </div>

          <Link
            href="/peringkat"
            class="inline-flex items-center gap-2 rounded-full border border-[#E5DDD0] bg-[#FFFDFB] px-5 py-2.5 text-xs font-semibold text-[#2B241E] shadow-2xs transition-colors hover:border-[#ECCDC4] hover:bg-[#FDF7F5] hover:text-[#C85A4A]"
          >
            <span>Lihat Papan Peringkat</span>
            <span>&rarr;</span>
          </Link>
        </header>

        <!-- Pesan untuk pengguna tamu -->
        <div
          v-if="!user"
          class="mb-8 flex flex-wrap items-center justify-between gap-4 rounded-[24px] border border-[#EDE2A6] bg-[#FCF5C7]/85 px-6 py-4 shadow-2xs"
        >
          <div class="flex items-center gap-3">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#FFFDFB] text-sm text-[#8F7318]">
              ✦
            </span>
            <p class="text-sm font-medium text-[#5C5346]">
              Masuk atau buat akun Clinicore untuk menyimpan progres dan mencatat skor di papan peringkat.
            </p>
          </div>
          <div class="flex gap-2.5">
            <Link
              href="/login"
              class="rounded-full border border-[#D6C98F] bg-[#FFFDFB] px-5 py-2 text-xs font-semibold text-[#2B241E] transition-colors hover:border-[#2B241E]"
            >
              Masuk
            </Link>
            <Link
              href="/register"
              class="rounded-full bg-[#2B241E] px-5 py-2 text-xs font-semibold text-[#FFFDFB] transition-colors hover:bg-[#C85A4A]"
            >
              Daftar
            </Link>
          </div>
        </div>

        <!-- Pilihan permainan -->
        <div class="grid grid-cols-1 items-start gap-7 lg:grid-cols-12">
          
          <!-- Pengaturan permainan -->
          <div class="flex flex-col gap-6 lg:col-span-8">
            
            <!-- Pilih mode -->
            <section class="rounded-[28px] border border-[#EAE2D6] bg-[#FFFDFB] p-6 shadow-[0_4px_24px_rgba(43,36,30,0.03)] sm:p-8">
              <div class="mb-5 flex items-center justify-between border-b border-[#F2ECE2] pb-4">
                <h2
                  class="flex items-center gap-3 text-xl font-normal text-[#2B241E]"
                  style="font-family: 'Playfair Display', 'Georgia', serif;"
                >
                  <span
                    class="flex h-7 w-7 items-center justify-center rounded-full border border-[#ECCDC4] bg-[#FDF2F0] text-xs font-bold text-[#C85A4A]"
                    style="font-family: 'Plus Jakarta Sans', sans-serif;"
                  >
                    1
                  </span>
                  <span>Pilih Mode Tantangan</span>
                </h2>
                <span class="text-[11px] font-bold uppercase tracking-[0.18em] text-[#A89B8C]">
                  3 Format
                </span>
              </div>

              <div class="grid gap-3.5 sm:grid-cols-3">
                <button
                  v-for="mode in modes"
                  :key="mode.id"
                  type="button"
                  :aria-pressed="selectedMode === mode.id"
                  :class="[
                    'group relative flex flex-col justify-between rounded-2xl border p-5 text-left transition-all duration-200',
                    selectedMode === mode.id
                      ? 'border-[#E07A6B] bg-[#FDF2F0]/90 shadow-2xs'
                      : 'border-[#EAE2D6] bg-[#FAF6F0]/50 hover:border-[#ECCDC4] hover:bg-[#FDF7F5]',
                  ]"
                  @click="selectedMode = mode.id"
                >
                  <div>
                    <div class="mb-4 flex items-center justify-between">
                      <div
                        :class="[
                          'flex h-11 w-11 items-center justify-center rounded-xl border transition-colors',
                          selectedMode === mode.id
                            ? 'border-[#ECCDC4] bg-[#FFFDFB] text-[#C85A4A]'
                            : 'border-[#EAE2D6] bg-[#FFFDFB] text-[#7A6F64] group-hover:text-[#C85A4A]'
                        ]"
                      >
                        <component :is="mode.icon" class="h-5 w-5" />
                      </div>

                      <span
                        :class="[
                          'h-2.5 w-2.5 rounded-full transition-colors',
                          selectedMode === mode.id ? 'bg-[#C85A4A]' : 'bg-[#DFD5C7]'
                        ]"
                      />
                    </div>

                    <h3
                      class="text-lg font-medium text-[#2B241E]"
                      style="font-family: 'Playfair Display', 'Georgia', serif;"
                    >
                      {{ mode.name }}
                    </h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-[#7A6F64]">
                      {{ mode.description }}
                    </p>
                  </div>
                </button>
              </div>
            </section>

            <!-- Pilih level -->
            <section class="rounded-[28px] border border-[#EAE2D6] bg-[#FFFDFB] p-6 shadow-[0_4px_24px_rgba(43,36,30,0.03)] sm:p-8">
              <div class="mb-5 flex flex-wrap items-center justify-between gap-2 border-b border-[#F2ECE2] pb-4">
                <div>
                  <h2
                    class="flex items-center gap-3 text-xl font-normal text-[#2B241E]"
                    style="font-family: 'Playfair Display', 'Georgia', serif;"
                  >
                    <span
                      class="flex h-7 w-7 items-center justify-center rounded-full border border-[#ECCDC4] bg-[#FDF2F0] text-xs font-bold text-[#C85A4A]"
                      style="font-family: 'Plus Jakarta Sans', sans-serif;"
                    >
                      2
                    </span>
                    <span>Pilih Tingkat Kesulitan</span>
                  </h2>
                  <p class="mt-1 text-xs text-[#7A6F64]">
                    Selesaikan level sebelumnya untuk membuka tahap evaluasi berikutnya.
                  </p>
                </div>

                <span class="text-[11px] font-bold uppercase tracking-[0.18em] text-[#A89B8C]">
                  Level 1 – 6
                </span>
              </div>

              <div class="grid grid-cols-2 gap-3.5 sm:grid-cols-3">
                <button
                  v-for="level in availableLevels"
                  :key="level.id"
                  type="button"
                  :disabled="level.question_count === 0 || !level.is_unlocked"
                  :aria-pressed="form.game_level_id === level.id"
                  :class="[
                    'group flex flex-col justify-between rounded-2xl border p-4 text-left transition-all duration-200',
                    level.question_count === 0 || !level.is_unlocked
                      ? 'cursor-not-allowed border-[#EFE8DD] bg-[#F6F1E9]/60 text-[#B5A898]'
                      : form.game_level_id === level.id
                        ? 'border-[#E07A6B] bg-[#FDF2F0] text-[#2B241E] shadow-2xs'
                        : 'border-[#EAE2D6] bg-[#FFFDFB] text-[#2B241E] hover:border-[#ECCDC4] hover:bg-[#FDF7F5]',
                  ]"
                  @click="form.game_level_id = level.id"
                >
                  <div class="flex items-start justify-between">
                    <div>
                      <span class="block text-[10px] font-bold uppercase tracking-[0.18em] text-[#9A8C7E]">
                        Level
                      </span>
                      <span
                        class="mt-0.5 block text-3xl font-normal"
                        style="font-family: 'Playfair Display', 'Georgia', serif;"
                      >
                        0{{ level.level }}
                      </span>
                    </div>

                    <!-- Status level -->
                    <span
                      v-if="level.is_completed"
                      class="rounded-full border border-[#DDD6F3] bg-[#F7F5FD] px-2.5 py-0.5 text-[10px] font-bold text-[#6E59CF]"
                    >
                      Selesai
                    </span>
                    <span
                      v-else-if="level.question_count === 0 || !level.is_unlocked"
                      class="rounded-full bg-[#EFE8DD] px-2.5 py-0.5 text-[10px] font-semibold text-[#9A8C7E]"
                    >
                      Terkunci
                    </span>
                  </div>

                  <div class="mt-4 border-t border-current/10 pt-2.5 text-xs">
                    <span class="block font-semibold">
                      {{ level.question_count === 0 ? 'Belum tersedia' : `${level.question_count} Soal` }}
                    </span>
                    <span v-if="level.question_count > 0 && !level.is_unlocked" class="mt-0.5 block text-[11px] opacity-80">
                      <template v-if="level.previous_level_best_points !== null">
                        Skor terbaik Lv {{ level.level - 1 }}: {{ level.previous_level_best_points }} / {{ level.minimum_points_to_unlock }} PTS
                      </template>
                      <template v-else>
                        Selesaikan Lv {{ level.level - 1 }} dengan minimal {{ level.minimum_points_to_unlock }} PTS
                      </template>
                    </span>
                    <span v-else-if="level.question_count > 0" class="mt-0.5 block text-[11px] opacity-75">
                      Durasi {{ formatDuration(level.time_limit_seconds) }}
                    </span>
                  </div>
                </button>
              </div>

              <p v-if="form.errors.game_level_id" class="mt-3 text-sm text-[#C85A4A]">
                {{ form.errors.game_level_id }}
              </p>
            </section>

          </div>

          <!-- Ringkasan sesi -->
          <aside class="flex flex-col gap-5 lg:sticky lg:top-24 lg:col-span-4">
            
            <div class="overflow-hidden rounded-[28px] border border-[#EAE2D6] bg-[#FFFDFB] shadow-[0_4px_24px_rgba(43,36,30,0.03)]">
              <!-- Informasi pemain -->
              <div v-if="user" class="flex items-center gap-3.5 border-b border-[#EFE8DD] bg-[#FAF6F0]/80 p-5">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border border-[#D48C7E] bg-[#FFFDFB] p-0.5">
                  <img
                    v-if="user.profile_picture_url"
                    :src="user.profile_picture_url"
                    :alt="`Foto profil ${user.username}`"
                    class="h-full w-full rounded-full object-cover"
                  >
                  <span
                    v-else
                    class="flex h-full w-full items-center justify-center rounded-full bg-[#FDF2F0] text-lg font-bold text-[#C85A4A]"
                    style="font-family: 'Playfair Display', 'Georgia', serif;"
                  >
                    {{ user.username.charAt(0).toUpperCase() }}
                  </span>
                </div>

                <div class="min-w-0">
                  <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#9A8C7E]">Pemain Aktif</p>
                  <p
                    class="truncate text-lg font-medium text-[#2B241E]"
                    style="font-family: 'Playfair Display', 'Georgia', serif;"
                  >
                    {{ user.username }}
                  </p>
                </div>
              </div>

              <!-- Pengaturan sesi -->
              <div class="p-6">
                <p class="mb-3 text-[10px] font-bold uppercase tracking-[0.2em] text-[#9A8C7E]">
                  Ringkasan Sesi
                </p>

                <dl class="divide-y divide-[#F2ECE2] text-sm">
                  <div class="flex items-center justify-between py-2.5">
                    <dt class="text-[#7A6F64]">Mode</dt>
                    <dd class="font-semibold text-[#2B241E]">
                      {{ modes.find((mode) => mode.id === selectedMode)?.name || '—' }}
                    </dd>
                  </div>
                  <div class="flex items-center justify-between py-2.5">
                    <dt class="text-[#7A6F64]">Level</dt>
                    <dd class="font-semibold text-[#2B241E]">
                      {{ selectedLevel ? `Level ${selectedLevel.level}` : 'Belum dipilih' }}
                    </dd>
                  </div>
                  <div class="flex items-center justify-between py-2.5">
                    <dt class="text-[#7A6F64]">Jumlah Soal</dt>
                    <dd class="font-semibold text-[#2B241E]">
                      {{ selectedLevel ? `${selectedLevel.question_count} Soal` : '—' }}
                    </dd>
                  </div>
                  <div class="flex items-center justify-between py-2.5">
                    <dt class="text-[#7A6F64]">Batas Waktu</dt>
                    <dd class="font-semibold text-[#C85A4A]">
                      {{ selectedLevel ? formatDuration(selectedLevel.time_limit_seconds) : '—' }}
                    </dd>
                  </div>
                </dl>

                <!-- Mulai permainan -->
                <button
                  type="button"
                  :disabled="form.processing || !user || !selectedLevel"
                  class="mt-6 flex w-full items-center justify-center gap-2 rounded-full bg-[#2B241E] px-6 py-3.5 text-sm font-semibold text-[#FFFDFB] shadow-[0_6px_16px_rgba(43,36,30,0.12)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#C85A4A] disabled:translate-y-0 disabled:cursor-not-allowed disabled:bg-[#DFD5C7] disabled:text-[#9A8C7E] disabled:shadow-none"
                  @click="startGame"
                >
                  <PlayIcon class="h-4 w-4" />
                  <span>{{ form.processing ? 'Menyiapkan permainan…' : user ? 'Mulai Bermain' : 'Masuk untuk Bermain' }}</span>
                </button>
              </div>
            </div>

            <!-- Aturan skor -->
            <div class="rounded-[24px] border border-[#E5E0F5] bg-[#F7F5FD] p-5 text-xs leading-relaxed text-[#4B4363]">
              <div class="mb-2 flex items-center gap-1.5 font-bold uppercase tracking-[0.15em] text-[#5C49B8]">
                <span>✦</span>
                <span>Aturan Penilaian</span>
              </div>
              <ul class="space-y-1">
                <li>&bull; Jawaban benar: <strong class="text-[#2B241E]">+10 PTS</strong></li>
                <li>&bull; Jawaban salah: <strong class="text-[#C85A4A]">0 PTS</strong></li>
                <li>&bull; Tidak dijawab: <strong class="text-[#7A6F64]">−2 PTS</strong></li>
              </ul>
              <div class="mt-2.5 border-t border-[#E5E0F5] pt-2">
                <p class="font-semibold text-[#4B4363]">
                  Pembagian Rating
                </p>
                <p class="text-[11px] text-[#6B6085]">
                  Berdasarkan persentase jawaban benar:
                </p>
                <ul class="mt-1 grid grid-cols-2 gap-x-3 gap-y-0.5">
                  <li>D: <strong>di bawah 60%</strong></li>
                  <li>C: <strong>60% hingga &lt;70%</strong></li>
                  <li>B: <strong>70% hingga &lt;80%</strong></li>
                  <li>A: <strong>80% hingga &lt;90%</strong></li>
                  <li>S: <strong>90% ke atas</strong></li>
                </ul>
              </div>
              <p class="mt-2.5 border-t border-[#E5E0F5] pt-2 text-[11px] text-[#6B6085]">
                Peringkat diurutkan berdasarkan total PTS tertinggi, lalu waktu penyelesaian tercepat.
              </p>
            </div>

          </aside>

        </div>

      </main>
    </div>
  </App>
</template>