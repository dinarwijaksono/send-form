<?php

namespace Tests\Feature\Livewire\Form;

use App\Livewire\Form\FormHeaderEditor;
use App\Models\Form;
use Database\Seeders\CreateFormSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Tests\TestCase;

class FormHeaderEditorTest extends TestCase
{
    public $form;

    public function setUp(): void
    {
        parent::setUp();

        $this->seed(CreateFormSeeder::class);
        $this->form = Form::first();
    }

    public function test_renders_successfully()
    {
        Livewire::test(FormHeaderEditor::class, ['code' => $this->form->code])
            ->assertStatus(200);
    }
}
