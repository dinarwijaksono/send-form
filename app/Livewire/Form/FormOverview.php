<?php

namespace App\Livewire\Form;

use App\Service\FormService;
use Livewire\Component;

class FormOverview extends Component
{
    public $forms;

    protected FormService $formService;

    public function boot(FormService $formService)
    {
        $this->formService = $formService;
    }

    public function mount()
    {
        $this->forms = $this->formService->getAllFormForUser();
    }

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
