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
}
