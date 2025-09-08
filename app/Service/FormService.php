<?php

namespace App\Service;

use App\Models\Form;
use Carbon\Carbon;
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

    public function setFormToPublic(string $code): ?Form
    {
        $form = Form::where('code', $code)->first();

        $form->update([
            'is_public' => true,
            'updated_at' => Carbon::now()
        ]);

        Log::info('form set to public sucess');

        return $form;
    }

    public function updateForm(string $code, string $title, $description): ?Form
    {
        $form = Form::where('code', $code)->first();

        if (!$form) {
            Log::warning('form not found for update', [
                'code' => $code
            ]);
            return null;
        }

        $form->update([
            'title' => $title,
            'description' => $description
        ]);

        Log::info('form updated successfully', [
            'code' => $code
        ]);

        return $form;
    }

    public function deleteForm(string $code)
    {
        $form = Form::where('code', $code)->first();

        if (!$form) {
            Log::warning('form not found for deletion', [
                'code' => $code
            ]);
            return false;
        }

        $form->delete();

        Log::info('form deleted successfully', [
            'code' => $code
        ]);

        return true;
    }
}
