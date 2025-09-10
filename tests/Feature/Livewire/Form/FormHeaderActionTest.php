<?php

namespace Tests\Feature\Livewire\Form;

use App\Livewire\Form\FormHeaderAction;
use App\Models\Form;
use Database\Seeders\CreateFormSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Tests\TestCase;

class FormHeaderActionTest extends TestCase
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
        Livewire::test(FormHeaderAction::class, ['code' => $this->form->code])
            ->assertStatus(200);
    }

    public function test_set_form_to_public_success()
    {
        Livewire::test(FormHeaderAction::class, ['code' => $this->form->code])
            ->call('doSetFormToPublic')
            ->assertDispatched('do-refresh');

        $this->assertDatabaseHas('forms', [
            'code' => $this->form->code,
            'is_public' => true
        ]);
    }

    public function test_can_show_confirm_delete_modal()
    {
        Livewire::test(FormHeaderAction::class, ['code' => $this->form->code])
            ->call('doShowConfirmDelete')
            ->assertDispatched('open-confirm-delete-form', code: $this->form->code);
    }

    public function test_can_delete_form()
    {
        Livewire::test(FormHeaderAction::class, ['code' => $this->form->code])
            ->call('doDelete', $this->form->code)
            ->assertRedirect('/');

        $this->assertDatabaseMissing('forms', [
            'code' => $this->form->code
        ]);
    }
}
