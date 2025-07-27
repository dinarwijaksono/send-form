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
}
