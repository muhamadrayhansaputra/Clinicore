import { createApp } from 'vue'
import HotspotPositionPicker from './HotspotPositionPicker.vue'

const mountedEditors = new Map()
const selector = '[data-hotspot-position-picker]'

const getEditorStateKey = (element) => [
    element.dataset.modelUrl || '',
    element.dataset.positionX || '',
    element.dataset.positionY || '',
    element.dataset.positionZ || '',
    element.dataset.positionSpace || '',
].join('|')

const mountEditor = (element) => {
    const modelUrl = element.dataset.modelUrl || ''
    const stateKey = getEditorStateKey(element)
    const currentEditor = mountedEditors.get(element)
    const root = element.querySelector('[data-hotspot-vue-root]')

    if (! root) {
        return
    }

    if (currentEditor?.stateKey === stateKey) {
        return
    }

    currentEditor?.app.unmount()
    currentEditor?.observer.disconnect()

    const app = createApp(HotspotPositionPicker, {
        modelUrl,
        position: {
            x: Number(element.dataset.positionX || 0),
            y: Number(element.dataset.positionY || 0),
            z: Number(element.dataset.positionZ || 0),
        },
        positionSpace: element.dataset.positionSpace || '',
        savePosition: async (position) => {
            const wire = window.Livewire?.find(element.dataset.livewireId)

            if (! wire) {
                throw new Error('Hotspot position could not be saved because its Livewire form is unavailable.')
            }

            const statePath = element.dataset.statePath.replace(/\.hotspot_picker$/, '')

            for (const axis of ['x', 'y', 'z']) {
                await wire.set(
                    `${statePath}.position_${axis}`,
                    position[axis],
                    false,
                )
            }

            await wire.set(
                `${statePath}.position_space`,
                position.position_space,
                false,
            )
        },
    })

    app.config.errorHandler = (error) => {
        console.error('Hotspot editor failed:', error)
    }

    app.mount(root)

    const observer = new MutationObserver(() => {
        if (getEditorStateKey(element) !== mountedEditors.get(element)?.stateKey) {
            mountEditor(element)
        }
    })

    observer.observe(element, {
        attributes: true,
        attributeFilter: [
            'data-model-url',
            'data-position-x',
            'data-position-y',
            'data-position-z',
            'data-position-space',
        ],
    })

    mountedEditors.set(element, { app, stateKey, observer })
}

const mountEditors = (root = document) => {
    if (root instanceof Element && root.matches(selector)) {
        mountEditor(root)
    }

    root.querySelectorAll?.(selector).forEach(mountEditor)

    for (const [element, editor] of mountedEditors) {
        if (! element.isConnected) {
            editor.observer.disconnect()
            editor.app.unmount()
            mountedEditors.delete(element)
        }
    }
}

mountEditors()

const observer = new MutationObserver((mutations) => {
    for (const mutation of mutations) {
        if (mutation.type === 'attributes' && mutation.target.matches(selector)) {
            mountEditor(mutation.target)
        }

        mutation.addedNodes.forEach((node) => {
            if (node instanceof Element) {
                mountEditors(node)
            }
        })
    }

    mountEditors()
})

observer.observe(document.body, {
    attributes: true,
    attributeFilter: ['data-model-url'],
    childList: true,
    subtree: true,
})
