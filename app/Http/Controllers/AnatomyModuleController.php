<?php

namespace App\Http\Controllers;

use App\Models\AnatomyModule;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class AnatomyModuleController extends Controller
{
    public function __invoke(): Response
    {
        $modules = AnatomyModule::query()
            ->where('is_published', true)
            ->orderBy('title')
            ->orderBy('id')
            ->get(['id', 'title', 'latin_name', 'description', 'model_path', 'image_path', 'information_rows', 'extra_descriptions', 'hotspots'])
            ->map(fn (AnatomyModule $module): array => [
                'id' => $module->id,
                'title' => $module->title,
                'latin_name' => $module->latin_name,
                'description' => $module->description,
                'model_url' => Storage::disk('public')->url($module->model_path),
                'image_url' => $module->image_path
                    ? Storage::disk('public')->url($module->image_path)
                    : null,
                'information_rows' => collect($module->information_rows ?? [])
                    ->values()
                    ->map(fn (array $row, int $index): array => [
                        ...$row,
                        'number' => $index + 1,
                    ])
                    ->all(),
                'extra_descriptions' => collect($module->extra_descriptions ?? [])
                    ->map(fn (array $extraDescription): array => [
                        ...$extraDescription,
                        'image_url' => ! empty($extraDescription['image_path'])
                            ? Storage::disk('public')->url($extraDescription['image_path'])
                            : null,
                    ])
                    ->values()
                    ->all(),
                'hotspots' => collect($module->hotspots ?? [])
                    ->map(fn (array $hotspot): array => [
                        ...$hotspot,
                        'image_url' => ! empty($hotspot['image_path'])
                            ? Storage::disk('public')->url($hotspot['image_path'])
                            : null,
                        'information_rows' => collect($hotspot['information_rows'] ?? [])
                            ->values()
                            ->map(fn (array $row, int $index): array => [
                                ...$row,
                                'number' => $index + 1,
                            ])
                            ->all(),
                    ])
                    ->values()
                    ->all(),
            ]);

        return Inertia::render('Modul', [
            'modules' => $modules,
        ]);
    }
}
