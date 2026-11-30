<script setup>
import { ref, shallowRef } from 'vue'
import { CubeIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
  modelUrl: {
    type: String,
    required: true,
  },
  hotspots: {
    type: Array,
    default: () => [],
  },
})

const emit = defineEmits(['organ-clicked'])
const modelComponent = shallowRef(null)
const isLoading = ref(false)
const loadError = ref('')

async function loadModel() {
  if (isLoading.value || modelComponent.value) {
    return
  }

  isLoading.value = true
  loadError.value = ''

  try {
    const component = await import('./skeletonModel.vue')
    modelComponent.value = component.default
  } catch (error) {
    console.error('Gagal memuat komponen model anatomi.', error)
    loadError.value = 'Model belum bisa dimuat. Silakan coba lagi.'
  } finally {
    isLoading.value = false
  }
}
</script>

<template>
  <div class="absolute inset-0">
    <component
      :is="modelComponent"
      v-if="modelComponent"
      :key="props.modelUrl"
      :model-url="props.modelUrl"
      :hotspots="props.hotspots"
      @organ-clicked="emit('organ-clicked', $event)"
    />

    <div
      v-else-if="isLoading || loadError"
      class="absolute inset-0 z-10 flex flex-col items-center justify-center gap-3 bg-[#F3ECE0]/90 p-6 text-center"
      role="status"
      aria-live="polite"
    >
      <CubeIcon class="h-8 w-8 text-[#C85A4A]" />
      <p class="text-sm font-semibold text-[#2B241E]">
        {{ loadError || 'Menyiapkan model 3D...' }}
      </p>
      <button
        v-if="loadError"
        type="button"
        class="rounded-full border border-[#DFD5C7] bg-[#FFFDFB] px-4 py-2 text-xs font-semibold text-[#2B241E] hover:border-[#E07A6B]"
        @click="loadModel"
      >
        Coba lagi
      </button>
    </div>

    <button
      v-else
      type="button"
      aria-label="Muat preview model anatomi 3D"
      class="absolute inset-0 z-10 flex min-h-full flex-col items-center justify-center gap-4 p-6 text-center transition-colors hover:bg-white/30 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-6px] focus-visible:outline-[#C85A4A]"
      @click="loadModel"
    >
      <span class="flex h-16 w-16 items-center justify-center rounded-full border border-[#E5DDD0] bg-[#FFFDFB]/90 text-[#C85A4A] shadow-sm">
        <CubeIcon class="h-7 w-7" />
      </span>
      <span class="text-sm font-semibold text-[#2B241E]">Muat model 3D</span>
      <span class="text-xs text-[#7A6F64]">Klik untuk melihat anatomi interaktif</span>
    </button>
  </div>
</template>
