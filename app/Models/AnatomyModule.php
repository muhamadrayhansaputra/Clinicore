<?php

namespace App\Models;

use Database\Factories\AnatomyModuleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnatomyModule extends Model
{
    /** @use HasFactory<AnatomyModuleFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'latin_name',
        'slug',
        'description',
        'model_path',
        'image_path',
        'information_rows',
        'extra_descriptions',
        'hotspots',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'hotspots' => 'array',
            'information_rows' => 'array',
            'extra_descriptions' => 'array',
            'is_published' => 'boolean',
        ];
    }
}
