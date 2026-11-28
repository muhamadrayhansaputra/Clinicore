import * as THREE from 'three'

export const getModelHotspotWorldPosition = (model, hotspot) => {
    const position = new THREE.Vector3(
        Number(hotspot.position_x),
        Number(hotspot.position_y),
        Number(hotspot.position_z),
    )

    if (! [position.x, position.y, position.z].every(Number.isFinite)) {
        return null
    }

    if (hotspot.position_space !== 'gltf-local' && position.lengthSq() === 0) {
        return null
    }

    if (hotspot.position_space !== 'gltf-local') {
        model.updateMatrixWorld(true)

        const bounds = new THREE.Box3().setFromObject(model)
        const localCenter = model.worldToLocal(bounds.getCenter(new THREE.Vector3()))

        position.add(localCenter)
    }

    return model.localToWorld(position)
}
