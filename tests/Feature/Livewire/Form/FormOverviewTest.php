<?php

namespace Tests\Feature\Livewire\Form;

use App\Livewire\Form\FormOverview;
use App\Models\Form;
use Database\Seeders\CreateFormSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Tests\TestCase;

class FormOverviewTest extends TestCase
{
    public function test_renders_successfully()
    {
        Livewire::test(FormOverview::class)
            ->assertStatus(200);
    }

    public function test_create_form()
    {
        $response = Livewire::test(FormOverview::class)
            ->call('createForm');

        $this->assertDatabaseHas('forms', [
            'title' => 'Formulir Tanpa Judul',
            'is_public' => false
        ]);
        $this->assertDatabaseCount('forms', 1);

        $form = Form::first();

        $response->assertRedirect("/form/question/$form->code");
    }


    public function test_render_with_form_exist()
    {
        $this->seed(CreateFormSeeder::class);
        $this->seed(CreateFormSeeder::class);
        $this->seed(CreateFormSeeder::class);

        Livewire::test(FormOverview::class)
            ->assertStatus(200);
    }
}
