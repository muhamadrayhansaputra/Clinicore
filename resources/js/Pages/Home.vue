<script setup>
import { Head, Link } from '@inertiajs/vue3'
import App from '../Layouts/App.vue'
import ModelAnatomi from '../Components/skeletonModel.vue'
import {
  BookOpenIcon,
  PuzzlePieceIcon,
  Squares2X2Icon,
  TrophyIcon,
  ArrowRightIcon,
  CubeIcon,
} from '@heroicons/vue/24/outline'

const learningSteps = [
  {
    number: '01',
    title: 'Eksplorasi Model 3D',
    description: 'Kenali struktur anatomi, bagian tubuh, dan nama latinnya melalui model interaktif.',
  },
  {
    number: '02',
    title: 'Pelajari Modul',
    description: 'Baca ringkasan fungsi, informasi penting, dan catatan klinis pada setiap organ.',
  },
  {
    number: '03',
    title: 'Uji Pemahaman',
    description: 'Selesaikan tantangan dari level 1 sampai 6 untuk mengumpulkan poin tertinggi.',
  },
]

const modes = [
  {
    name: 'Kuis Cepat',
    description: 'Pilih jawaban yang benar dari empat pilihan.',
    icon: BookOpenIcon,
  },
  {
    name: 'Teka-Teki Silang',
    description: 'Isi istilah anatomi berdasarkan petunjuk.',
    icon: PuzzlePieceIcon,
  },
  {
    name: 'Memory Card',
    description: 'Cocokkan pasangan nama dan struktur anatomi.',
    icon: Squares2X2Icon,
  },
]
</script>

<template>
  <Head title="Beranda | Clinicore" />

  <App>
    <div
      class="min-h-[calc(100vh-73px)] bg-[#FBF8F3] text-[#2B241E] selection:bg-[#E07A6B]/20 selection:text-[#2B241E]"
      style="font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;"
    >
      <main class="mx-auto max-w-[1600px] px-5 py-10 sm:px-6 lg:px-8 lg:py-14">
        <section class="grid min-h-[560px] items-center gap-10 lg:grid-cols-[0.92fr_1.08fr]">
          <div class="flex flex-col items-start">
            <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-[#ECCDC4] bg-[#FDF2F0] px-4 py-2 text-[11px] font-bold uppercase tracking-[0.18em] text-[#9E4234]">
              <span class="h-1.5 w-1.5 rounded-full bg-[#E07A6B]" />
              <span>Platform Anatomi Interaktif</span>
            </div>

            <h1
              class="max-w-3xl text-4xl font-normal leading-[1.08] tracking-tight text-[#2B241E] sm:text-6xl lg:text-[68px]"
              style="font-family: 'Playfair Display', 'Georgia', serif;"
            >
              Pahami anatomi,
              <span class="block italic text-[#C85A4A]">uji dengan percaya diri.</span>
            </h1>

            <p class="mt-6 max-w-xl text-base leading-7 text-[#6B6054] sm:text-lg">
              Klinik digital untuk mempelajari struktur tubuh melalui model 3D, modul terstruktur,
              dan tantangan interaktif yang dirancang untuk mahasiswa kesehatan.
            </p>

            <div class="mt-8 flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
              <Link
                href="/modul"
                class="inline-flex items-center justify-center gap-2 rounded-full bg-[#2B241E] px-7 py-3.5 text-sm font-semibold text-[#FFFDFB] shadow-[0_8px_20px_rgba(43,36,30,0.12)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#C85A4A]"
              >
                <span>Mulai Belajar</span>
                <ArrowRightIcon class="h-4 w-4" />
              </Link>
              <Link
                href="/games"
                class="inline-flex items-center justify-center rounded-full border border-[#DFD5C7] bg-[#FFFDFB] px-7 py-3.5 text-sm font-semibold text-[#2B241E] shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-[#E07A6B] hover:text-[#C85A4A]"
              >
                Pilih Tantangan
              </Link>
            </div>

            <div class="mt-9 flex flex-wrap items-center gap-x-7 gap-y-3 border-t border-[#EAE2D6] pt-5">
              <div>
                <strong class="block text-xl font-semibold" style="font-family: 'Playfair Display', 'Georgia', serif;">3D</strong>
                <span class="text-xs text-[#8C7F72]">Model interaktif</span>
              </div>
              <span class="hidden h-8 w-px bg-[#EAE2D6] sm:block" />
              <div>
                <strong class="block text-xl font-semibold" style="font-family: 'Playfair Display', 'Georgia', serif;">3 Mode</strong>
                <span class="text-xs text-[#8C7F72]">Evaluasi beragam</span>
              </div>
              <span class="hidden h-8 w-px bg-[#EAE2D6] sm:block" />
              <div>
                <strong class="block text-xl font-semibold" style="font-family: 'Playfair Display', 'Georgia', serif;">6 Level</strong>
                <span class="text-xs text-[#8C7F72]">Progres bertahap</span>
              </div>
            </div>
          </div>

          <div class="relative">
            <div class="absolute -right-4 -top-4 hidden h-24 w-24 rounded-full border border-[#ECCDC4] lg:block" />
            <div class="relative min-h-[500px] overflow-hidden rounded-[32px] border border-[#EAE2D6] bg-[#F3ECE0] shadow-[0_20px_60px_rgba(43,36,30,0.08)]">
              <div class="absolute left-5 top-5 z-20 flex items-center gap-2 rounded-full border border-[#E5DDD0] bg-[#FFFDFB]/90 px-3.5 py-2 text-xs font-semibold text-[#6B6054] backdrop-blur">
                <CubeIcon class="h-4 w-4 text-[#C85A4A]" />
                Preview Anatomi 3D
              </div>

              <div class="absolute inset-0">
                <ModelAnatomi
                  model-url="/3dAssets/skeleton.glb"
                  :hotspots="[]"
                />
              </div>

              <div class="absolute bottom-5 left-5 right-5 z-20 rounded-[22px] border border-[#E5DDD0] bg-[#FFFDFB]/95 p-4 backdrop-blur sm:left-auto sm:w-64">
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#9A8C7E]">Petunjuk Model</p>
                <p class="mt-1.5 text-sm leading-6 text-[#5C5147]">
                  Seret untuk memutar. Gulir untuk memperbesar. Pilih modul untuk melihat detail organ.
                </p>
              </div>
            </div>
          </div>
        </section>

        <section class="py-16 sm:py-20">
          <div class="flex flex-col gap-3 border-b border-[#EAE2D6] pb-6 sm:flex-row sm:items-end sm:justify-between">
            <div>
              <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#9A8C7E]">Pustaka Pembelajaran</p>
              <h2
                class="mt-2 text-3xl font-normal text-[#2B241E] sm:text-4xl"
                style="font-family: 'Playfair Display', 'Georgia', serif;"
              >
                Belajar dalam satu alur
              </h2>
            </div>
            <Link href="/modul" class="inline-flex items-center gap-2 text-sm font-semibold text-[#C85A4A]">
              Jelajahi modul
              <ArrowRightIcon class="h-4 w-4" />
            </Link>
          </div>

          <div class="mt-7 grid grid-cols-1 gap-4 md:grid-cols-3">
            <article
              v-for="step in learningSteps"
              :key="step.number"
              class="rounded-[26px] border border-[#EAE2D6] bg-[#FFFDFB] p-6 transition-all duration-200 hover:-translate-y-1 hover:border-[#ECCDC4]"
            >
              <div class="flex items-center justify-between">
                <span
                  class="flex h-10 w-10 items-center justify-center rounded-full border border-[#ECCDC4] bg-[#FDF2F0] text-xs font-bold text-[#C85A4A]"
                  style="font-family: 'Playfair Display', 'Georgia', serif;"
                >
                  {{ step.number }}
                </span>
                <span class="h-px w-16 bg-[#EAE2D6]" />
              </div>
              <h3
                class="mt-5 text-xl font-medium text-[#2B241E]"
                style="font-family: 'Playfair Display', 'Georgia', serif;"
              >
                {{ step.title }}
              </h3>
              <p class="mt-2 text-sm leading-6 text-[#7A6F64]">
                {{ step.description }}
              </p>
            </article>
          </div>
        </section>
      </main>

      <section class="border-y border-[#EAE2D6] bg-[#FFFDFB]">
        <div class="mx-auto max-w-[1600px] px-5 py-16 sm:px-6 lg:px-8 lg:py-20">
          <div class="grid gap-10 lg:grid-cols-[0.75fr_1.25fr] lg:items-end">
            <div>
              <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#9A8C7E]">Arena Evaluasi</p>
              <h2
                class="mt-3 max-w-md text-3xl font-normal text-[#2B241E] sm:text-4xl"
                style="font-family: 'Playfair Display', 'Georgia', serif;"
              >
                Ubah pengetahuan menjadi pencapaian
              </h2>
              <p class="mt-3 max-w-lg text-sm leading-6 text-[#7A6F64]">
                Pilih mode, selesaikan level, dan kumpulkan PTS. Peringkat mingguan dihitung dari poin tertinggi dan waktu tercepat.
              </p>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
              <article
                v-for="mode in modes"
                :key="mode.name"
                class="group rounded-[24px] border border-[#EAE2D6] bg-[#FBF8F3] p-5 transition-all duration-200 hover:-translate-y-1 hover:border-[#ECCDC4]"
              >
                <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-[#E5E0F5] bg-[#F7F5FD] text-[#6E59CF]">
                  <component :is="mode.icon" class="h-5 w-5" />
                </div>
                <h3
                  class="mt-4 text-lg font-medium text-[#2B241E]"
                  style="font-family: 'Playfair Display', 'Georgia', serif;"
                >
                  {{ mode.name }}
                </h3>
                <p class="mt-1.5 text-xs leading-5 text-[#7A6F64]">{{ mode.description }}</p>
              </article>
            </div>
          </div>

          <div class="mt-8 flex flex-col gap-4 rounded-[28px] border border-[#E8DFB5] bg-[#FCF9EE] p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
            <div class="flex items-center gap-4">
              <div class="flex h-12 w-12 items-center justify-center rounded-full border border-[#E8DFB5] bg-[#FCF5C7] text-[#8F7318]">
                <TrophyIcon class="h-6 w-6" />
              </div>
              <div>
                <p
                  class="text-lg font-medium text-[#2B241E]"
                  style="font-family: 'Playfair Display', 'Georgia', serif;"
                >
                  Papan Peringkat Mingguan
                </p>
                <p class="mt-0.5 text-xs text-[#7A6F64]">Posisimu diperbarui setelah setiap sesi evaluasi selesai.</p>
              </div>
            </div>
            <Link
              href="/peringkat"
              class="inline-flex items-center justify-center gap-2 rounded-full border border-[#D9CE9D] bg-[#FFFDFB] px-5 py-3 text-sm font-semibold text-[#6E5C23] transition-colors hover:border-[#8F7318]"
            >
              <span>Lihat Peringkat</span>
              <ArrowRightIcon class="h-4 w-4" />
            </Link>
          </div>
        </div>
      </section>
    </div>
  </App>
</template>