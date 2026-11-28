<script setup>
import { nextTick, onBeforeUnmount, ref } from 'vue'
import * as THREE from 'three'
import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js'
import { OrbitControls } from 'three/addons/controls/OrbitControls.js'
import { getModelHotspotWorldPosition } from '../utils/modelHotspots'

const props = defineProps({
    modelUrl: {
        type: String,
        default: '',
    },
    position: {
        type: Object,
        default: () => ({ x: 0, y: 0, z: 0 }),
    },
    positionSpace: {
        type: String,
        default: '',
    },
    savePosition: {
        type: Function,
        required: true,
    },
})

const dialog = ref(null)
const canvas = ref(null)
const isOpen = ref(false)
const isLoading = ref(false)
const error = ref('')
const position = ref({ ...props.position })
const positionSpace = ref(props.positionSpace)

let renderer = null
let scene = null
let camera = null
let controls = null
let model = null
let marker = null
let animationFrame = null
let resizeObserver = null
let loadId = 0

const positionLabel = () => ['x', 'y', 'z']
    .map((axis) => `${axis.toUpperCase()}: ${Number(position.value[axis]).toFixed(2)}`)
    .join(' · ')

const hasPosition = () => positionSpace.value === 'gltf-local'
    || ['x', 'y', 'z'].some((axis) => Number(position.value[axis]) !== 0)

const disposeObject = (object) => {
    object.traverse((child) => {
        if (! child.isMesh) {
            return
        }

        child.geometry?.dispose()

        for (const material of Array.isArray(child.material) ? child.material : [child.material]) {
            for (const value of Object.values(material)) {
                if (value?.isTexture) {
                    value.dispose()
                }
            }

            material.dispose()
        }
    })
}

const addMarker = () => {
    if (marker) {
        scene.remove(marker)
        marker.geometry.dispose()
        marker.material.dispose()
    }

    const worldPosition = getModelHotspotWorldPosition(model, {
        position_x: position.value.x,
        position_y: position.value.y,
        position_z: position.value.z,
        position_space: positionSpace.value,
    })

    if (! worldPosition) {
        return
    }

    const bounds = new THREE.Box3().setFromObject(model)
    const radius = Math.max(bounds.getSize(new THREE.Vector3()).length() * 0.005, 0.005)
    marker = new THREE.Mesh(
        new THREE.SphereGeometry(radius, 16, 16),
        new THREE.MeshBasicMaterial({ color: 0x0f766e }),
    )
    marker.position.copy(worldPosition)
    scene.add(marker)
}

const resizeViewer = () => {
    if (! renderer || ! camera || ! canvas.value) {
        return
    }

    const { width, height } = canvas.value.getBoundingClientRect()

    if (! width || ! height) {
        return
    }

    renderer.setSize(width, height, false)
    camera.aspect = width / height
    camera.updateProjectionMatrix()
}

const renderFrame = () => {
    if (! renderer || ! isOpen.value) {
        return
    }

    controls.update()
    renderer.render(scene, camera)
    animationFrame = requestAnimationFrame(renderFrame)
}

const pickPosition = async (event) => {
    if (! model || ! renderer || ! isOpen.value) {
        return
    }

    const bounds = renderer.domElement.getBoundingClientRect()
    const pointer = new THREE.Vector2(
        ((event.clientX - bounds.left) / bounds.width) * 2 - 1,
        -((event.clientY - bounds.top) / bounds.height) * 2 + 1,
    )
    const raycaster = new THREE.Raycaster()

    model.updateWorldMatrix(true, true)
    raycaster.setFromCamera(pointer, camera)

    const [intersection] = raycaster.intersectObject(model, true)

    if (! intersection) {
        return
    }

    const localPosition = model.worldToLocal(intersection.point.clone())
    position.value = {
        x: localPosition.x,
        y: localPosition.y,
        z: localPosition.z,
    }

    try {
        await props.savePosition({ ...position.value, position_space: 'gltf-local' })
    } catch (saveError) {
        console.error('Hotspot position could not be saved:', saveError)
        error.value = 'Posisi hotspot gagal disimpan. Coba pilih titik lagi.'

        return
    }

    positionSpace.value = 'gltf-local'
    addMarker()
}

const destroyViewer = () => {
    loadId++

    if (animationFrame) {
        cancelAnimationFrame(animationFrame)
    }

    resizeObserver?.disconnect()
    controls?.dispose()

    if (renderer && canvas.value) {
        renderer.domElement.removeEventListener('click', pickPosition)
        renderer.dispose()
    }

    if (marker) {
        marker.geometry.dispose()
        marker.material.dispose()
    }

    if (model) {
        disposeObject(model)
    }

    scene?.clear()

    renderer = null
    scene = null
    camera = null
    controls = null
    model = null
    marker = null
    animationFrame = null
    resizeObserver = null
}

const initializeViewer = () => {
    const currentLoadId = ++loadId

    isLoading.value = true
    error.value = ''

    try {
        scene = new THREE.Scene()
        scene.background = new THREE.Color(0xe2e8f0)
        camera = new THREE.PerspectiveCamera(45, 1, 0.01, 1000)
        scene.add(new THREE.AmbientLight(0xffffff, 1.8))

        const light = new THREE.DirectionalLight(0xffffff, 2.2)
        light.position.set(5, 8, 6)
        scene.add(light)

        renderer = new THREE.WebGLRenderer({ canvas: canvas.value, antialias: true })
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2))
        controls = new OrbitControls(camera, renderer.domElement)
        controls.enableDamping = true

        resizeObserver = new ResizeObserver(resizeViewer)
        resizeObserver.observe(canvas.value.parentElement)
        resizeViewer()
        renderer.domElement.addEventListener('click', pickPosition)

        new GLTFLoader().load(
            props.modelUrl,
            (gltf) => {
                if (currentLoadId !== loadId || ! isOpen.value) {
                    disposeObject(gltf.scene)
                    return
                }

                model = gltf.scene
                const bounds = new THREE.Box3().setFromObject(model)
                const center = bounds.getCenter(new THREE.Vector3())
                const radius = Math.max(bounds.getSize(new THREE.Vector3()).length() * 0.5, 0.1)

                model.updateMatrixWorld(true)
                scene.add(model)

                camera.near = Math.max(radius / 1000, 0.001)
                camera.far = radius * 100
                camera.position.copy(center).add(new THREE.Vector3(radius * 1.8, radius * 1.2, radius * 1.8))
                camera.updateProjectionMatrix()
                controls.target.copy(center)
                controls.update()

                addMarker()
                isLoading.value = false
                renderFrame()
            },
            undefined,
            () => {
                if (currentLoadId !== loadId) {
                    return
                }

                isLoading.value = false
                error.value = 'Model 3D gagal dimuat. Periksa file GLB dan coba lagi.'
            },
        )
    } catch {
        isLoading.value = false
        error.value = 'Editor 3D tidak dapat dibuka di browser ini.'
        destroyViewer()
    }
}

const openEditor = async () => {
    if (! props.modelUrl || isOpen.value) {
        return
    }

    isOpen.value = true
    await nextTick()
    dialog.value.showModal()
    await nextTick()
    initializeViewer()
}

const closeEditor = () => {
    dialog.value?.close()
}

const handleDialogClose = () => {
    isOpen.value = false
    destroyViewer()
}

onBeforeUnmount(destroyViewer)
</script>

<template>
    <div class="hotspot-picker">
        <div class="hotspot-picker__actions">
            <button
                type="button"
                :disabled="!modelUrl"
                @click="openEditor"
            >
                Pilih titik pada model
            </button>

            <span v-if="modelUrl && hasPosition()" class="hotspot-picker__position">
                Koordinat saat ini: {{ positionLabel() }}. Simpan formulir untuk menyimpan perubahan.
            </span>
            <span v-else-if="modelUrl" class="hotspot-picker__notice">
                Belum ditempatkan. Klik permukaan model, lalu simpan formulir.
            </span>
            <span v-else class="hotspot-picker__notice">
                Unggah model GLB terlebih dahulu untuk memilih lokasi hotspot.
            </span>
        </div>

        <dialog
            ref="dialog"
            class="hotspot-picker__dialog"
            aria-labelledby="hotspot-position-title"
            @close="handleDialogClose"
            @click.self="closeEditor"
        >
            <header class="hotspot-picker__header">
                <div>
                    <h2 id="hotspot-position-title">Tempatkan hotspot</h2>
                    <p>Klik permukaan model untuk menyimpan posisi. Seret untuk memutar, gulir untuk memperbesar.</p>
                </div>

                <button type="button" class="hotspot-picker__close" @click="closeEditor">
                    Tutup
                </button>
            </header>

            <div class="hotspot-picker__viewport">
                <canvas ref="canvas" aria-label="Model 3D untuk memilih lokasi hotspot" />

                <div v-if="isLoading" class="hotspot-picker__status">
                    Memuat model 3D...
                </div>
                <div v-else-if="error" class="hotspot-picker__status hotspot-picker__status--error" role="alert">
                    {{ error }}
                </div>
            </div>
        </dialog>
    </div>
</template>
