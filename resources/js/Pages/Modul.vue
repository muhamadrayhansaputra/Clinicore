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
    <main class="mx-auto flex min-h-[calc(100vh-73px)] w-full max-w-[1600px] flex-col gap-5 p-4 lg:p-6">
      <header class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
          <span class="inline-flex items-center gap-2 rounded-full border border-teal-100 bg-teal-50 px-3 py-1 text-xs font-bold tracking-wide text-teal-700">
            Eksplorasi Organ
          </span>
          <h1 class="mt-2 text-2xl font-bold text-slate-900">3D Model Organ</h1>
          <p class="mt-1 text-sm text-slate-500">Pilih organ, lalu jelajahi bagian pada organ.</p>
        </div>
        <span class="text-sm font-medium text-slate-500">{{ modules.length }} model 3D</span>
      </header>

      <nav v-if="modules.length" aria-label="Pilih model 3D" class="flex gap-2 overflow-x-auto pb-1">
        <button
          v-for="module in modules"
          :key="module.id"
          type="button"
          :aria-pressed="String(module.id) === activeModuleId"
          class="flex shrink-0 items-center gap-2 rounded-xl border px-4 py-2.5 text-left transition-colors"
          :class="String(module.id) === activeModuleId
            ? 'border-teal-300 bg-teal-50 text-teal-800 ring-1 ring-teal-200'
            : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300 hover:bg-slate-50'"
          @click="activeModuleId = String(module.id)"
        >
          <CubeIcon class="h-4 w-4" />
          <span class="text-sm font-semibold">{{ module.title }}</span>
          <span class="rounded-full bg-white/70 px-2 py-0.5 text-xs">{{ module.hotspots?.length ?? 0 }}</span>
        </button>
      </nav>

      <div v-if="!activeModule" class="flex min-h-[400px] flex-col items-center justify-center rounded-3xl border border-slate-200 bg-white text-center text-slate-400 shadow-sm">
        <InformationCircleIcon class="mb-3 h-12 w-12 text-slate-300" />
        <p class="text-sm font-medium">Belum ada modul yang dipublikasikan</p>
        <p class="mt-1 text-xs">Modul akan tampil di sini setelah diterbitkan oleh admin.</p>
      </div>

      <div v-else class="grid min-h-[650px] grid-cols-1 gap-4 lg:grid-cols-[220px_minmax(0,1fr)_320px]">
        <aside class="order-1 flex min-h-[320px] flex-col gap-4 overflow-y-auto rounded-3xl border border-slate-200 bg-white p-5 shadow-sm lg:min-h-0">
          <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-teal-700">
            <CubeIcon class="h-4 w-4" />
            Informasi Organ
          </div>
          <img
            v-if="activeModule.image_url"
            :src="activeModule.image_url"
            :alt="`Gambar ${activeModule.title}`"
            class="h-40 w-full rounded-2xl object-cover"
          >
          <div>
            <h2 class="text-2xl font-extrabold text-slate-900">{{ activeModule.title }}</h2>
            <p v-if="activeModule.latin_name" class="mt-1 text-sm italic text-violet-600">{{ activeModule.latin_name }}</p>
          </div>
          <div>
            <!-- <h3 class="mb-1 text-xs font-bold uppercase tracking-wider text-slate-400">Deskripsi model</h3> -->
            <p class="text-sm leading-relaxed text-slate-600">{{ activeModule.description }}</p>
          </div>
          <div v-if="activeModule.information_rows?.length" class="overflow-x-auto rounded-xl border border-slate-200">
            <table class="w-full text-sm">
              <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                  <th scope="col" class="px-3 py-2 text-left">No</th>
                  <th scope="col" class="px-3 py-2 text-left">Nama</th>
                  <th scope="col" class="px-3 py-2 text-left">Nama Latin</th>
                  <th scope="col" class="px-3 py-2 text-left">Fungsi</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="row in activeModule.information_rows" :key="row.number" class="border-b border-slate-100 last:border-0">
                  <td class="px-3 py-2 text-slate-500">{{ row.number }}</td>
                  <td class="px-3 py-2 font-semibold text-slate-700">{{ row.name }}</td>
                  <td class="px-3 py-2 text-slate-600">{{ row.latin_name || '—' }}</td>
                  <td class="px-3 py-2 text-slate-600">{{ row.function }}</td>
                </tr>
              </tbody>
            </table>
          </div>
          <section
            v-for="(item, index) in activeModule.extra_descriptions"
            :key="`${index}-${item.description}`"
            class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4"
          >
            <h3 v-if="index === 0" class="text-xs font-bold uppercase tracking-wider text-slate-500">
              Deskripsi tambahan
            </h3>
            <img
              v-if="item.image_url"
              :src="item.image_url"
              :alt="`Gambar deskripsi tambahan ${index + 1} untuk ${activeModule.title}`"
              class="max-h-52 w-full rounded-xl object-cover"
            >
            <p class="text-sm leading-relaxed text-slate-600">{{ item.description }}</p>
          </section>
        </aside>

        <section class="relative order-2 flex min-h-[420px] items-center justify-center overflow-hidden rounded-3xl border-2 border-slate-200 bg-slate-100/80 lg:min-h-0">
          <div class="absolute inset-0 h-full w-full">
            <ModelAnatomi
              :key="activeModule.id"
              :model-url="activeModule.model_url"
              :hotspots="activeModule.hotspots"
              @organ-clicked="activeAnatomy = $event"
            />
          </div>
          <div class="pointer-events-none absolute bottom-4 right-4 z-10 rounded-full border border-slate-200 bg-white/85 px-4 py-2 text-xs font-bold text-slate-500 shadow-sm backdrop-blur">
            Seret untuk memutar · Klik bagian untuk memilih
          </div>
        </section>

        <aside class="order-3 flex min-h-[320px] flex-col gap-4 overflow-y-auto rounded-3xl border border-slate-200 bg-white p-5 shadow-sm lg:min-h-0">
          <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-rose-500">
            <span class="h-2 w-2 rounded-full bg-rose-400" />
            Informasi bagian
          </div>
          <div v-if="activeAnatomy" class="flex flex-col gap-4">
            <img
              v-if="activeAnatomy.image_url"
              :src="activeAnatomy.image_url"
              :alt="`Gambar ${activeAnatomy.title}`"
              class="h-40 w-full rounded-2xl object-cover"
            >
            <div>
              <h2 class="text-2xl font-extrabold text-slate-900">{{ activeAnatomy.title }}</h2>
              <p v-if="activeAnatomy.latin_name" class="mt-1 text-sm italic text-violet-600">{{ activeAnatomy.latin_name }}</p>
            </div>
            <div>
              <h3 class="mb-1 text-xs font-bold uppercase tracking-wider text-slate-400">Deskripsi bagian</h3>
              <p class="text-sm leading-relaxed text-slate-600">{{ activeAnatomy.description }}</p>
            </div>
          </div>
          <div v-else class="flex flex-1 flex-col items-center justify-center py-8 text-center text-slate-400">
            <InformationCircleIcon class="mb-3 h-10 w-10 text-slate-300" />
            <p class="text-sm font-medium">Belum ada bagian dipilih</p>
            <p class="mt-1 text-xs">Pilih bagian pada model 3D untuk melihat informasinya di sini.</p>
          </div>

          <div v-if="activeAnatomy?.information_rows?.length" class="overflow-x-auto rounded-xl border border-slate-200">
            <table class="w-full text-sm">
              <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                  <th scope="col" class="px-3 py-2 text-left">No</th>
                  <th scope="col" class="px-3 py-2 text-left">Nama</th>
                  <th scope="col" class="px-3 py-2 text-left">Nama Latin</th>
                  <th scope="col" class="px-3 py-2 text-left">Fungsi</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="row in activeAnatomy.information_rows" :key="row.number" class="border-b border-slate-100 last:border-0">
                  <td class="px-3 py-2 text-slate-500">{{ row.number }}</td>
                  <td class="px-3 py-2 font-semibold text-slate-700">{{ row.name }}</td>
                  <td class="px-3 py-2 text-slate-600">{{ row.latin_name || '—' }}</td>
                  <td class="px-3 py-2 text-slate-600">{{ row.function }}</td>
                </tr>
              </tbody>
            </table>
          </div>

          <div v-if="activeAnatomy?.function" class="rounded-2xl border border-teal-100 bg-teal-50 p-4">
            <h3 class="mb-1 text-xs font-bold uppercase tracking-wider text-teal-700">Fungsi utama</h3>
            <p class="text-sm leading-relaxed text-teal-900">{{ activeAnatomy.function }}</p>
          </div>
          <div v-if="activeAnatomy?.fact" class="relative overflow-hidden rounded-2xl bg-slate-900 p-4 text-white">
            <SparklesIcon class="absolute -right-3 -top-3 h-16 w-16 text-white/10" />
            <h3 class="relative z-10 mb-1 flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-teal-400">
              <SparklesIcon class="h-4 w-4" /> Fakta unik
            </h3>
            <p class="relative z-10 text-sm leading-relaxed text-slate-300">{{ activeAnatomy.fact }}</p>
          </div>
        </aside>
      </div>
    </main>
  </AppLayout>
</template>~