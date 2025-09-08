<?php

namespace Tests\Feature\Service;

use App\Models\Form;
use App\Service\FormService;
use Database\Seeders\CreateFormSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Mockery;
use Tests\TestCase;

class FormServiceTest extends TestCase
{
    protected $formService;

    public function setUp(): void
    {
        parent::setUp();

        $this->formService = app()->make(FormService::class);
    }

    public function test_create_success(): void
    {
        $response = $this->formService->createForm();

        $this->assertInstanceOf(Form::class, $response);
        $this->assertEquals($response->title, 'Formulir Tanpa Judul');
        $this->assertFalse($response->is_public);
    }

    public function test_get_all_form_for_user_success()
    {
        $this->seed(CreateFormSeeder::class);
        $this->seed(CreateFormSeeder::class);
        $this->seed(CreateFormSeeder::class);

        $response = $this->formService->getAllFormForUser();

        $this->assertEquals($response->count(), 3);
    }

    public function test_get_form_by_code_success()
    {
        $this->seed(CreateFormSeeder::class);

        $form = Form::first();
        $response = $this->formService->getFormByCode($form->code);

        $this->assertInstanceOf(Form::class, $response);
        $this->assertEquals($response->code, $form->code);
    }

    public function test_get_form_by_code_not_found()
    {
        $response = $this->formService->getFormByCode('nonexistent-code');

        $this->assertNull($response);
    }

    public function test_set_form_to_public_success()
    {
        $this->seed(CreateFormSeeder::class);

        $form = Form::first();
        $response = $this->formService->setFormToPublic($form->code);

        $this->assertInstanceOf(Form::class, $response);
        $this->assertTrue($response->is_public);
        $this->assertDatabaseHas('forms', [
            'code' => $form->code,
            'is_public' => true
        ]);
    }

    public function test_update_form_success()
    {
        $this->seed(CreateFormSeeder::class);

        $form = Form::first();
        $newTitle = 'Updated Title';
        $newDescription = 'Updated Description';

        $response = $this->formService->updateForm($form->code, $newTitle, $newDescription);

        $this->assertInstanceOf(Form::class, $response);
        $this->assertEquals($response->title, $newTitle);
        $this->assertEquals($response->description, $newDescription);
    }

    public function test_update_form_not_found()
    {
        $response = $this->formService->updateForm('nonexistent-code', 'New Title', 'New Description');

        $this->assertNull($response);
    }

    public function test_delete_form_success()
    {
        $this->seed(CreateFormSeeder::class);

        $form = Form::first();
        $response = $this->formService->deleteForm($form->code);

        $this->assertTrue($response);
        $this->assertNull(Form::where('code', $form->code)->first());
    }

    public function test_delete_form_not_found()
    {
        $response = $this->formService->deleteForm('nonexistent-code');

        $this->assertFalse($response);
    }
}
