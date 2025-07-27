<?php

namespace App\Livewire\Form;

use App\Service\FormService;
use Livewire\Component;

class FormOverview extends Component
{
    public function createForm(FormService $formService)
    {
        $form = $formService->createForm();

        return redirect("/form/question/$form->code");
    }

    public function render()
    {
        return view('livewire.form.form-overview');
    }
}
