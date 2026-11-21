@php
    use Illuminate\Support\Facades\Storage;
    use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

    $getState = $field->getGetCallback();
    $modelPath = $getState('data.model_path', true);

    if (is_array($modelPath)) {
        $modelPath = reset($modelPath) ?: null;
    }

    $modelUrl = match (true) {
        $modelPath instanceof TemporaryUploadedFile => $modelPath->temporaryUrl(),
        is_string($modelPath) && filled($modelPath) => Storage::disk('public')->url($modelPath),
        default => null,
    };
@endphp

<x-dynamic-component
    :component="$getFieldWrapperView()"
    :field="$field"
>
    <div
        data-hotspot-position-picker
        data-model-url="{{ $modelUrl ?? '' }}"
        data-state-path="{{ $getStatePath() }}"
        data-livewire-id="{{ $getLivewire()->getId() }}"
        data-position-x="{{ (float) ($getState('position_x') ?? 0) }}"
        data-position-y="{{ (float) ($getState('position_y') ?? 0) }}"
        data-position-z="{{ (float) ($getState('position_z') ?? 0) }}"
        data-position-space="{{ $getState('position_space') ?? '' }}"
    >
        <div data-hotspot-vue-root wire:ignore></div>
    </div>
</x-dynamic-component>
