<?php

namespace App\Service;

use App\Models\Form;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class FormService
{
    public function createForm(): Form
    {
        $code = Str::random(20);

        $form = Form::create([
            'code' => $code,
            'title' => 'Formulir Tanpa Judul',
            'is_public' => false
        ]);

        Log::info('form created success', [
            'code' => $code
        ]);

        return $form;
    }

    public function getAllFormForUser()
    {
        $forms = Form::latest()->get();

        Log::info('get all form success');

        return $forms;
    }

    public function getFormByCode(string $code): ?Form
    {
        $form = Form::where('code', $code)->first();

        if (!$form) {
            Log::warning('form not found', [
                'code' => $code
            ]);
            return null;
        }

        Log::info('get form by code success', [
            'code' => $code
        ]);

        return $form;
    }
}
