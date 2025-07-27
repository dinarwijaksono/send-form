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

    public function test_do_update_success()
    {
        $newTitle = 'Updated Form Title';
        $newDescription = 'Updated Form Description';

        Livewire::test(FormHeaderEditor::class, ['code' => $this->form->code])
            ->set('title', $newTitle)
            ->set('description', $newDescription)
            ->call('doUpdate')
            ->assertSet('title', $newTitle)
            ->assertSet('description', $newDescription);

        $this->form->refresh();
        $this->assertEquals($newTitle, $this->form->title);
        $this->assertEquals($newDescription, $this->form->description);
    }
}
