<?php

namespace Tests\Feature;

use App\Models\AnatomyModule;
use App\Models\User;
use Filament\Pages\Auth\Login;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Livewire\Livewire;
use Tests\TestCase;

class AnatomyModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_page_lists_published_modules_with_hotspot_information(): void
    {
        Storage::fake('public');

        $publishedModule = AnatomyModule::factory()->published()->create([
            'title' => 'Sistem rangka',
            'latin_name' => 'Systema skeletale',
            'model_path' => 'anatomy-models/skeleton.glb',
            'image_path' => 'anatomy-images/skeleton.png',
            'information_rows' => [
                [
                    'name' => 'Tengkorak',
                    'latin_name' => 'Cranium',
                    'function' => 'Melindungi otak.',
                ],
                [
                    'name' => 'Tulang temporal',
                    'latin_name' => 'Os temporale',
                    'function' => 'Melindungi organ pendengaran.',
                ],
            ],
            'extra_descriptions' => [
                [
                    'description' => 'Tulang membentuk kerangka tubuh.',
                    'image_path' => 'anatomy-descriptions/skeleton-structure.png',
                ],
                [
                    'description' => 'Kerangka melindungi organ penting.',
                ],
            ],
            'hotspots' => [
                [
                    'title' => 'Tengkorak',
                    'latin_name' => 'Cranium',
                    'description' => 'Melindungi otak.',
                    'function' => 'Melindungi otak dari benturan.',
                    'fact' => 'Terdiri dari 22 tulang.',
                    'position_x' => 0,
                    'position_y' => 1.8,
                    'position_z' => 0,
                    'image_path' => 'anatomy-hotspots/skull.png',
                    'information_rows' => [
                        [
                            'name' => 'Tengkorak',
                            'latin_name' => 'Cranium',
                            'function' => 'Melindungi otak.',
                        ],
                    ],
                ],
                [
                    'title' => 'Tulang temporal',
                    'latin_name' => 'Os temporale',
                    'description' => 'Bagian dari tengkorak.',
                    'function' => 'Melindungi organ pendengaran.',
                    'position_x' => 0.5,
                    'position_y' => 0.5,
                    'position_z' => 0,
                ],
            ],
        ]);
        AnatomyModule::factory()->create(['title' => 'Modul draft']);

        $response = $this->get('/modul');

        $response->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Modul')
                ->has('modules', 1, fn (Assert $page) => $page
                    ->where('id', $publishedModule->id)
                    ->where('title', 'Sistem rangka')
                    ->where('latin_name', 'Systema skeletale')
                    ->where('description', $publishedModule->description)
                    ->where('image_url', '/storage/anatomy-images/skeleton.png')
                    ->where('information_rows.0.number', 1)
                    ->where('information_rows.0.name', 'Tengkorak')
                    ->where('information_rows.1.number', 2)
                    ->where('information_rows.1.latin_name', 'Os temporale')
                    ->where('extra_descriptions.0.description', 'Tulang membentuk kerangka tubuh.')
                    ->where('extra_descriptions.0.image_url', '/storage/anatomy-descriptions/skeleton-structure.png')
                    ->where('extra_descriptions.1.description', 'Kerangka melindungi organ penting.')
                    ->where('extra_descriptions.1.image_url', null)
                    ->where('hotspots.0.title', 'Tengkorak')
                    ->where('hotspots.0.function', 'Melindungi otak dari benturan.')
                    ->where('hotspots.0.image_url', '/storage/anatomy-hotspots/skull.png')
                    ->where('hotspots.0.information_rows.0.number', 1)
                    ->where('hotspots.0.information_rows.0.name', 'Tengkorak')
                    ->etc()));
    }

    public function test_public_page_renders_without_published_modules(): void
    {
        AnatomyModule::factory()->create();

        $response = $this->get('/modul');

        $response->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Modul')
                ->has('modules', 0));
    }

    public function test_public_page_lists_each_published_3d_module(): void
    {
        $firstModule = AnatomyModule::factory()->published()->create([
            'title' => 'Sistem rangka',
        ]);
        $secondModule = AnatomyModule::factory()->published()->create([
            'title' => 'Sistem otot',
        ]);
        AnatomyModule::factory()->create(['title' => 'Modul draft']);

        $response = $this->get('/modul');

        $response->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Modul')
                ->has('modules', 2)
                ->where('modules.0.id', $secondModule->id)
                ->where('modules.1.id', $firstModule->id));
    }

    public function test_only_the_configured_admin_email_can_access_filament(): void
    {
        config()->set('clinicore.filament_admin_email', 'admin@example.test');
        $admin = User::factory()->create(['email' => 'admin@example.test']);
        $member = User::factory()->create(['email' => 'member@example.test']);

        $this->actingAs($member)->get('/admin')->assertForbidden();
        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    public function test_filament_access_is_denied_when_no_admin_email_is_configured(): void
    {
        config()->set('clinicore.filament_admin_email', null);
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_unverified_configured_admin_email_can_access_filament(): void
    {
        config()->set('clinicore.filament_admin_email', 'admin@example.test');
        $user = User::factory()->unverified()->create(['email' => 'admin@example.test']);

        $this->actingAs($user)->get('/admin')->assertOk();
    }

    public function test_configured_admin_can_authenticate_through_filament_login(): void
    {
        config()->set('clinicore.filament_admin_email', 'admin@example.test');
        $admin = User::factory()->create(['email' => 'admin@example.test']);

        Livewire::test(Login::class)
            ->fillForm([
                'email' => 'admin@example.test',
                'password' => 'password',
            ])
            ->call('authenticate')
            ->assertHasNoFormErrors();

        $this->assertAuthenticatedAs($admin);
    }

    public function test_filament_module_form_renders_direct_hotspot_placement_for_uploaded_models(): void
    {
        config()->set('clinicore.filament_admin_email', 'admin@example.test');
        $admin = User::factory()->create(['email' => 'admin@example.test']);
        Storage::fake('public');
        $module = AnatomyModule::factory()->create();
        Storage::disk('public')->put($module->model_path, 'model');

        $response = $this->actingAs($admin)
            ->get(route('filament.admin.resources.anatomy-modules.edit', $module));

        $response->assertOk()
            ->assertSee('data-hotspot-position-picker')
            ->assertSee('data-model-url="/storage/'.$module->model_path.'"', false)
            ->assertSee('data-hotspot-vue-root')
            ->assertSee('wire:ignore')
            ->assertSee('hotspot-editor')
            ->assertSee('Deskripsi tambahan')
            ->assertDontSee('Posisi X');
    }
}
