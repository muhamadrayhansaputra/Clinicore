<script setup>
import { Head } from '@inertiajs/vue3'
import { CubeIcon, InformationCircleIcon, SparklesIcon } from '@heroicons/vue/24/outline'
import { computed, ref, watch } from 'vue'
import AppLayout from '../Layouts/App.vue'
import ModelAnatomi from '../Components/skeletonModel.vue'

const props = defineProps({
  modules: {
    type: Array,
    default: () => [],
  },
})

const activeModuleId = ref(String(props.modules[0]?.id ?? ''))
const activeModule = computed(() => props.modules.find((module) => String(module.id) === activeModuleId.value))
const activeAnatomy = ref(null)

watch(activeModuleId, () => {
  activeAnatomy.value = null
})
</script>

<template>
  <Head title="Modul Anatomi | Clinicore" />

  <AppLayout>
    <!-- Container utama bernuansa editorial warm cream (#FBF8F3) & tinta arang hangat (#2B241E) -->
    <div
      class="min-h-[calc(100vh-73px)] w-full bg-[#FBF8F3] text-[#2B241E] selection:bg-[#E07A6B]/20"
      style="font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;"
    >
      <main class="mx-auto flex w-full max-w-[1600px] flex-col gap-6 p-4 lg:p-8">
        <!-- Header Editorial Minimalis -->
        <header class="flex flex-col gap-3 border-b border-[#EAE2D6] pb-5 sm:flex-row sm:items-end sm:justify-between">
          <div>
            <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.2em] text-[#9A8C7E]">
              <span class="h-1.5 w-1.5 rounded-full bg-[#E07A6B]" />
              <span>Eksplorasi Organ</span>
            </div>
            <h1
              class="mt-1.5 text-3xl font-normal tracking-tight text-[#2B241E] sm:text-4xl"
              style="font-family: 'Playfair Display', 'Georgia', serif;"
            >
              Pelajari Organ
            </h1>
            <p class="mt-1 text-sm text-[#7A6F64]">
              Pilih organ dari pustaka, lalu jelajahi struktur bagiannya pada model 3D.
            </p>
          </div>

          <div class="inline-flex items-center gap-2 self-start rounded-full border border-[#E5DDD0] bg-[#FFFDFB] px-4 py-1.5 text-xs font-medium text-[#6B6054] shadow-2xs sm:self-auto">
            <CubeIcon class="h-3.5 w-3.5 text-[#E07A6B]" />
            <span>{{ modules.length }} model 3D</span>
          </div>
        </header>

        <!-- State Kosong -->
        <div
          v-if="!activeModule"
          class="flex min-h-[450px] flex-col items-center justify-center rounded-3xl border border-[#EAE2D6] bg-[#FFFDFB] p-8 text-center shadow-2xs"
        >
          <InformationCircleIcon class="mb-3 h-10 w-10 text-[#C4B8A8]" />
          <p
            class="text-lg font-medium text-[#2B241E]"
            style="font-family: 'Playfair Display', 'Georgia', serif;"
          >
            Belum ada modul yang dipublikasikan
          </p>
          <p class="mt-1 text-xs text-[#8C7F72]">
            Modul akan tampil di sini setelah diterbitkan oleh admin.
          </p>
        </div>

        <!-- Grid Utama 3 Kolom Gaya Anatomy Atelier -->
        <div v-else class="grid min-h-[680px] grid-cols-1 gap-5 lg:grid-cols-[270px_minmax(0,1fr)_350px]">
          
          <!-- Panel Kiri: Organ Library & Informasi Dasar Organ -->
          <aside class="order-1 flex min-h-[320px] flex-col gap-5 overflow-y-auto rounded-[28px] border border-[#EAE2D6] bg-[#FFFDFB] p-5 shadow-[0_4px_24px_rgba(43,36,30,0.03)] lg:min-h-0">
            
            <!-- Bagian 1: Daftar Pilihan Organ (Gaya Organ Library) -->
            <div>
              <div class="mb-3 flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-[0.18em] text-[#7A6F64]">
                  Pustaka Organ
                </span>
                <span class="flex h-7 w-7 items-center justify-center rounded-lg border border-[#EAE2D6] bg-[#FAF6F0] text-[#6B6054]">
                  <CubeIcon class="h-3.5 w-3.5" />
                </span>
              </div>

              <nav v-if="modules.length" aria-label="Pilih model 3D" class="flex flex-col gap-2">
                <button
                  v-for="module in modules"
                  :key="module.id"
                  type="button"
                  :aria-pressed="String(module.id) === activeModuleId"
                  class="group flex w-full items-center justify-between rounded-2xl border p-2.5 text-left transition-all duration-200"
                  :class="String(module.id) === activeModuleId
                    ? 'border-[#F0B8AE] bg-[#FDF2F0] shadow-2xs'
                    : 'border-transparent bg-transparent hover:border-[#EFE8DD] hover:bg-[#FAF6F0]'"
                  @click="activeModuleId = String(module.id)"
                >
                  <div class="flex min-w-0 items-center gap-3">
                    <!-- Thumbnail bulat kecil seperti di referensi -->
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-full border border-[#EAE2D6] bg-[#F5EFE6]">
                      <img
                        v-if="module.image_url"
                        :src="module.image_url"
                        :alt="module.title"
                        class="h-full w-full object-cover"
                      >
                      <CubeIcon v-else class="h-5 w-5 text-[#9A8C7E]" />
                    </div>

                    <div class="min-w-0">
                      <p
                        class="truncate text-[15px] font-medium text-[#2B241E]"
                        style="font-family: 'Playfair Display', 'Georgia', serif;"
                      >
                        {{ module.title }}
                      </p>
                      <p class="truncate text-xs text-[#8C7F72]">
                        {{ module.latin_name || `${module.hotspots?.length ?? 0} titik anatomi` }}
                      </p>
                    </div>
                  </div>

                  <span
                    class="ml-2 shrink-0 rounded-full px-2 py-0.5 text-[11px] font-semibold transition-colors"
                    :class="String(module.id) === activeModuleId
                      ? 'bg-[#E07A6B] text-white'
                      : 'bg-[#F3ECE2] text-[#7A6F64] group-hover:bg-[#E8DFD1]'"
                  >
                    {{ module.hotspots?.length ?? 0 }}
                  </span>
                </button>
              </nav>
            </div>

            <hr class="border-[#EFE8DD]">

            <!-- Bagian 2: Ringkasan Organ Aktif -->
            <div class="flex flex-col gap-4">
              <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.18em] text-[#9A8C7E]">
                <span class="h-2 w-2 rounded-full bg-[#E07A6B]" />
                <span>Catatan Organ</span>
              </div>

              <p class="text-[13.5px] leading-relaxed text-[#52483F]">
                {{ activeModule.description }}
              </p>

              <div
                v-for="(item, index) in activeModule.extra_descriptions"
                :key="`${index}-${item.description}`"
                class="flex flex-col gap-2.5 rounded-2xl border border-[#EFE8DD] bg-[#FAF6F0] p-3.5"
              >
                <img
                  v-if="item.image_url"
                  :src="item.image_url"
                  :alt="`Gambar deskripsi tambahan ${index + 1} untuk ${activeModule.title}`"
                  class="max-h-44 w-full rounded-xl object-cover"
                >
                <p class="text-xs leading-relaxed text-[#5C5147]">
                  {{ item.description }}
                </p>
              </div>

              <!-- Tabel Ringkas Gaya Key Facts -->
              <div v-if="activeModule.information_rows?.length" class="pt-1">
                <h3 class="mb-2 border-b border-[#EAE2D6] pb-1.5 text-[10px] font-bold uppercase tracking-[0.2em] text-[#8C7F72]">
                  Struktur Utama
                </h3>
                <div class="divide-y divide-[#F0E9DF]">
                  <div
                    v-for="row in activeModule.information_rows"
                    :key="row.number"
                    class="py-2.5 text-xs"
                  >
                    <div class="flex items-baseline justify-between gap-2">
                      <span class="font-semibold text-[#2B241E]">
                        {{ row.number }}. {{ row.name }}
                      </span>
                      <span v-if="row.latin_name" class="italic text-[#7B68EE]">
                        {{ row.latin_name }}
                      </span>
                    </div>
                    <p class="mt-0.5 leading-relaxed text-[#7A6F64]">
                      {{ row.function }}
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </aside>

          <!-- Panel Tengah: Kanvas Model 3D (Warm Paper Canvas & Sticky Note Tip) -->
          <section class="relative order-2 flex min-h-[460px] items-center justify-center overflow-hidden rounded-[28px] border border-[#EAE2D6] bg-gradient-to-b from-[#FAF5ED] to-[#F4ECE0] p-3 shadow-[0_4px_24px_rgba(43,36,30,0.03)] lg:min-h-0">
            <!-- Bingkai Dalam Halus Seperti Referensi -->
            <div class="pointer-events-none absolute inset-3 rounded-[22px] border border-[#E5DDD0]/80" />

            <!-- Kanvas 3D -->
            <div class="absolute inset-0 h-full w-full">
              <ModelAnatomi
                :key="activeModule.id"
                :model-url="activeModule.model_url"
                :hotspots="activeModule.hotspots"
                @organ-clicked="activeAnatomy = $event"
              />
            </div>

            <!-- Sticky Note Kuning Pucat di Pojok Kanan Atas (Persis Gaya Kartu "Tip" di Gambar) -->
            <div class="pointer-events-none absolute right-6 top-6 z-10 hidden w-48 rotate-2 rounded-sm border border-[#EDE2A6] bg-[#FCF5C7] p-4 shadow-[0_6px_16px_rgba(43,36,30,0.08)] sm:block">
              <div class="mb-2 flex items-center gap-1.5 text-xs font-semibold text-[#6E59CF]">
                <SparklesIcon class="h-3.5 w-3.5" />
                <span style="font-family: 'Playfair Display', 'Georgia', serif;">Petunjuk</span>
              </div>
              <ul
                class="space-y-1 text-xs leading-relaxed text-[#5C5346]"
                style="font-family: 'Playfair Display', 'Georgia', serif;"
              >
                <li>Seret untuk memutar</li>
                <li>Gulir untuk memperbesar</li>
                <li>Klik titik untuk detail</li>
              </ul>
            </div>

            <!-- Fallback petunjuk singkat untuk layar mobile -->
            <div class="pointer-events-none absolute bottom-4 right-4 z-10 rounded-full border border-[#E5DDD0] bg-[#FFFDFB]/90 px-3.5 py-1.5 text-[11px] font-medium text-[#6B6054] backdrop-blur-xs sm:hidden">
              Seret memutar · Klik titik
            </div>
          </section>

          <!-- Panel Kanan: Detail Bagian / Organ Terpilih (Gaya Kartu Detail Kanan di Referensi) -->
          <aside class="order-3 flex min-h-[320px] flex-col gap-5 overflow-y-auto rounded-[28px] border border-[#EAE2D6] bg-[#FFFDFB] p-6 shadow-[0_4px_24px_rgba(43,36,30,0.03)] lg:min-h-0">
            
            <!-- Tampilan Saat Bagian Sudah Dipilih -->
            <template v-if="activeAnatomy">
              <!-- Header Kanan dengan Thumbnail Melingkar -->
              <div class="flex items-start justify-between gap-4">
                <div class="min-w-0">
                  <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.18em] text-[#8C7F72]">
                    <span class="h-2 w-2 rounded-full bg-[#E07A6B]" />
                    <span class="truncate">{{ activeModule.title }}</span>
                  </div>
                  <h2
                    class="mt-2 text-3xl font-normal leading-tight text-[#2B241E]"
                    style="font-family: 'Playfair Display', 'Georgia', serif;"
                  >
                    {{ activeAnatomy.title }}
                  </h2>
                  <p v-if="activeAnatomy.latin_name" class="mt-1 text-sm italic text-[#6E59CF]">
                    {{ activeAnatomy.latin_name }}
                  </p>
                </div>

                <!-- Thumbnail Melingkar di Kanan Atas (Persis Gambar Jantung di Referensi) -->
                <div
                  v-if="activeAnatomy.image_url"
                  class="h-20 w-20 shrink-0 overflow-hidden rounded-full border border-[#EAE2D6] bg-[#FAF6F0] p-1 shadow-2xs"
                >
                  <img
                    :src="activeAnatomy.image_url"
                    :alt="`Gambar ${activeAnatomy.title}`"
                    class="h-full w-full rounded-full object-cover"
                  >
                </div>
              </div>

              <!-- Deskripsi Editorial -->
              <p
                class="text-[15px] leading-relaxed text-[#463D35]"
                style="font-family: 'Playfair Display', 'Georgia', serif;"
              >
                {{ activeAnatomy.description }}
              </p>

              <!-- Daftar Atribut Gaya "KEY FACTS" di Referensi -->
              <div class="pt-1">
                <h3 class="border-b border-[#EAE2D6] pb-2 text-[10px] font-bold uppercase tracking-[0.2em] text-[#8C7F72]">
                  Informasi Kunci
                </h3>

                <dl class="divide-y divide-[#F2ECE2] text-[13px]">
                  <div v-if="activeAnatomy.function" class="grid grid-cols-[110px_1fr] gap-3 py-3">
                    <dt class="flex items-start gap-2 font-medium text-[#52483F]">
                      <span class="mt-1 text-[10px] text-[#E07A6B]">❖</span>
                      <span>Fungsi Utama</span>
                    </dt>
                    <dd class="leading-relaxed text-[#7A6F64]">
                      {{ activeAnatomy.function }}
                    </dd>
                  </div>

                  <div
                    v-for="row in activeAnatomy.information_rows"
                    :key="row.number"
                    class="grid grid-cols-[110px_1fr] gap-3 py-3"
                  >
                    <dt class="flex items-start gap-2 font-medium text-[#52483F]">
                      <span class="mt-1 text-[10px] text-[#E07A6B]">❖</span>
                      <span>{{ row.name }}</span>
                    </dt>
                    <dd class="leading-relaxed text-[#7A6F64]">
                      <span v-if="row.latin_name" class="block italic text-[#6E59CF]">
                        {{ row.latin_name }}
                      </span>
                      <span>{{ row.function }}</span>
                    </dd>
                  </div>
                </dl>
              </div>

              <!-- Kartu Fakta Unik / Medical Importance (Gaya Pill Card Lembut di Bawah) -->
              <div
                v-if="activeAnatomy.fact"
                class="mt-auto rounded-2xl border border-[#E5E0F5] bg-[#F7F5FD] p-4"
              >
                <div class="mb-1.5 flex items-center gap-2 text-xs font-semibold text-[#5C49B8]">
                  <SparklesIcon class="h-4 w-4 text-[#6E59CF]" />
                  <span style="font-family: 'Playfair Display', 'Georgia', serif;">Catatan Klinis & Fakta Unik</span>
                </div>
                <p class="text-xs leading-relaxed text-[#4B4363]">
                  {{ activeAnatomy.fact }}
                </p>
              </div>
            </template>

            <!-- Tampilan Default Saat Belum Ada Titik Dipilih -->
            <template v-else>
              <div class="flex items-start justify-between gap-4">
                <div>
                  <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.18em] text-[#8C7F72]">
                    <span class="h-2 w-2 rounded-full bg-[#E07A6B]" />
                    <span>Detail Bagian</span>
                  </div>
                  <h2
                    class="mt-2 text-2xl font-normal text-[#2B241E]"
                    style="font-family: 'Playfair Display', 'Georgia', serif;"
                  >
                    {{ activeModule.title }}
                  </h2>
                  <p v-if="activeModule.latin_name" class="mt-1 text-sm italic text-[#6E59CF]">
                    {{ activeModule.latin_name }}
                  </p>
                </div>

                <div
                  v-if="activeModule.image_url"
                  class="h-16 w-16 shrink-0 overflow-hidden rounded-full border border-[#EAE2D6] bg-[#FAF6F0] p-1"
                >
                  <img
                    :src="activeModule.image_url"
                    :alt="activeModule.title"
                    class="h-full w-full rounded-full object-cover"
                  >
                </div>
              </div>

              <div class="my-auto flex flex-col items-center justify-center rounded-2xl border border-dashed border-[#E2D9CB] bg-[#FAF6F0]/70 px-6 py-10 text-center">
                <InformationCircleIcon class="mb-3 h-9 w-9 text-[#B5A898]" />
                <p
                  class="text-base font-medium text-[#2B241E]"
                  style="font-family: 'Playfair Display', 'Georgia', serif;"
                >
                  Belum ada bagian dipilih
                </p>
                <p class="mt-1.5 max-w-[230px] text-xs leading-relaxed text-[#8C7F72]">
                  Klik salah satu titik penanda pada model 3D untuk membaca rincian anatomi dan fungsinya.
                </p>
              </div>
            </template>

          </aside>

        </div>
      </main>
    </div>
  </AppLayout>
</template>