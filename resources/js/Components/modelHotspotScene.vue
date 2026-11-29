<script setup>
import { computed, nextTick, onMounted } from 'vue'
import { useTresContext } from '@tresjs/core'
import * as THREE from 'three'
import { getModelHotspotWorldPosition } from '../utils/modelHotspots'

const props = defineProps({
    model: {
        type: Object,
        required: true,
    },
    hotspots: {
        type: Array,
        default: () => [],
    },
})

const emit = defineEmits(['organ-clicked'])
const { camera, controls, sizes } = useTresContext()
const positionedHotspots = computed(() => {
    props.model.updateMatrixWorld(true)

    return props.hotspots.map((hotspot) => ({
        hotspot,
        position: getModelHotspotWorldPosition(props.model, hotspot).toArray(),
    }))
})
const stage = computed(() => {
    const bounds = new THREE.Box3().setFromObject(props.model)

    if (bounds.isEmpty()) {
        return null
    }

    const size = bounds.getSize(new THREE.Vector3())
    const center = bounds.getCenter(new THREE.Vector3())
    const radius = Math.max(Math.max(size.x, size.z) * 0.7, 0.1)
    const height = Math.max(size.y * 0.06, radius * 0.08)
    const capHeight = height * 0.28
    const gap = Math.max(size.y * 0.05, radius * 0.04)
    const top = bounds.min.y - gap

    return {
        basePosition: [center.x, top - ((height - capHeight) / 2), center.z],
        baseRadius: radius,
        baseTopRadius: radius * 0.92,
        baseHeight: height - capHeight,
        capPosition: [center.x, top - (capHeight / 2), center.z],
        capRadius: radius * 0.96,
        capHeight,
    }
})
const markerRadius = computed(() => {
    const bounds = new THREE.Box3().setFromObject(props.model)

    return Math.max(bounds.getSize(new THREE.Vector3()).length() * 0.005, 0.005)
})

const klikHotspot = (event, hotspot) => {
    event.stopPropagation()
    emit('organ-clicked', hotspot)
}

const frameModel = () => {
    props.model.updateMatrixWorld(true)

    const bounds = new THREE.Box3().setFromObject(props.model)

    if (bounds.isEmpty()) {
        return
    }

    const center = bounds.getCenter(new THREE.Vector3())
    const size = bounds.getSize(new THREE.Vector3())
    const radius = Math.max(size.length() * 0.5, 0.1)
    const activeCamera = camera.activeCamera.value

    if (!activeCamera?.isPerspectiveCamera) {
        return
    }

    const verticalFieldOfView = THREE.MathUtils.degToRad(activeCamera.fov / 2)
    const horizontalFieldOfView = Math.atan(
        Math.tan(verticalFieldOfView) * Math.max(sizes.aspectRatio.value, 0.1),
    )
    const limitingFieldOfView = Math.min(verticalFieldOfView, horizontalFieldOfView)
    const distance = (radius / Math.sin(limitingFieldOfView)) * 1.2
    const direction = new THREE.Vector3(1, 0.7, 1).normalize()

    activeCamera.position.copy(center).addScaledVector(direction, distance)
    activeCamera.near = Math.max(distance / 1000, 0.001)
    activeCamera.far = distance + (radius * 10)
    activeCamera.lookAt(center)
    activeCamera.updateProjectionMatrix()

    const orbitControls = controls.value

    if (orbitControls && 'target' in orbitControls) {
        orbitControls.target.copy(center)
        orbitControls.update()
    }
}

onMounted(async () => {
    await nextTick()
    frameModel()
})
</script>

<template>
    <primitive :object="model" />

    <template v-if="stage">
        <TresMesh :position="stage.basePosition">
            <TresCylinderGeometry
                :args="[stage.baseTopRadius, stage.baseRadius, stage.baseHeight, 64]"
            />
            <TresMeshStandardMaterial color="#E4D7C8" :roughness="0.9" />
        </TresMesh>

        <TresMesh :position="stage.capPosition">
            <TresCylinderGeometry
                :args="[stage.capRadius, stage.capRadius, stage.capHeight, 64]"
            />
            <TresMeshStandardMaterial color="#F1E8DC" :roughness="0.85" />
        </TresMesh>
    </template>

    <template v-for="({ hotspot, position }, index) in positionedHotspots" :key="`${index}-${hotspot.title}`">
        <TresMesh
            :position="position"
            :render-order="1000"
            @click="(event) => klikHotspot(event, hotspot)"
        >
            <TresSphereGeometry :args="[markerRadius * 1.4, 20, 20]" />
            <TresMeshBasicMaterial color="#FFFFFF" />
        </TresMesh>

        <TresMesh
            :position="position"
            :render-order="1001"
            @click="(event) => klikHotspot(event, hotspot)"
        >
            <TresSphereGeometry :args="[markerRadius, 20, 20]" />
            <TresMeshBasicMaterial color="#16B8A6" />
        </TresMesh>
    </template>
</template>
