<script setup>
import { TresCanvas } from '@tresjs/core'
import { OrbitControls, useGLTF } from '@tresjs/cientos'
import { computed } from 'vue'
import * as THREE from 'three'
import { getModelHotspotWorldPosition } from '../utils/modelHotspots'
import ModelHotspotScene from './modelHotspotScene.vue'

const emit = defineEmits(['organ-clicked'])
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

const { state, isLoading, error } = useGLTF(props.modelUrl, {
    draco: true,
    decoderPath: '/draco/',
})
const placedHotspots = computed(() => {
    const model = state.value?.scene

    if (! model) {
        return []
    }

    model.updateMatrixWorld(true)

    const bounds = new THREE.Box3().setFromObject(model)

    return props.hotspots.filter((hotspot) => {
        const position = getModelHotspotWorldPosition(model, hotspot)

        return position !== null && bounds.containsPoint(position)
    })
})
const unplacedHotspotsCount = computed(() => props.hotspots.length - placedHotspots.value.length)
</script>

<template>
    <div class="relative h-full w-full">
        <TresCanvas clear-color="#FAF5ED">
            <TresPerspectiveCamera :position="[0, 2, 5]" />
            <OrbitControls make-default enable-damping />

            <TresAmbientLight :intensity="1.5" />
            <TresDirectionalLight :position="[5, 5, 5]" :intensity="2" />

            <ModelHotspotScene
                v-if="state?.scene"
                :model="state.scene"
                :hotspots="placedHotspots"
                @organ-clicked="emit('organ-clicked', $event)"
            />

        </TresCanvas>

        <!-- Loading -->
        <div
            v-if="isLoading"
            class="pointer-events-none absolute inset-0 z-10 flex items-center justify-center bg-slate-100/70 font-bold text-slate-500"
        >
            <span class="animate-pulse">
                Memuat Model 3D Anatomi...
            </span>
        </div>

        <!-- Error -->
        <div
            v-else-if="error"
            role="alert"
            class="absolute inset-0 z-10 flex items-center justify-center bg-slate-100/90 p-6 text-center font-bold text-rose-700"
        >
            Gagal memuat model 3D Anatomi.
        </div>

        <div
            v-if="unplacedHotspotsCount"
            role="status"
            class="pointer-events-none absolute left-4 top-4 z-10 rounded-xl border border-amber-200 bg-white/90 px-4 py-3 text-sm text-amber-800 shadow-sm backdrop-blur"
        >
            {{ unplacedHotspotsCount }} titik hotspot belum berada pada model. Minta admin memilih ulang posisinya.
        </div>

    </div>
</template>