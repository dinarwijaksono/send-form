<?php

namespace App\Livewire\Form;

use App\Service\FormService;
use Livewire\Component;

class FormHeaderEditor extends Component
{
    public $code;

    public $title;
    public $description;

    protected FormService $formService;

    public function boot()
    {
        $this->formService = app()->make(FormService::class);

        $form = $this->formService->getFormByCode($this->code);

        $this->title = $form->title;
        $this->description = $form->description;
    }

    public function render()
    {
        return view('livewire.form.form-header-editor');
    }
}
