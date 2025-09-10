<?php

namespace App\Livewire\Form;

use App\Service\FormService;
use Livewire\Component;

class FormHeaderAction extends Component
{
    public $code;
    public $path;

    protected $formService;

    public $form;

    public function boot()
    {
        $this->path = isset($_SERVER['REQUEST_URI']) ? explode('/', $_SERVER['REQUEST_URI'])[2] : '';

        $this->formService = app()->make(FormService::class);

        $this->form = $this->formService->getFormByCode($this->code);
    }

    public function getListeners()
    {
        return [
            'do-delete' => 'doDelete',
            'do-refresh' => 'boot'
        ];
    }

    public function doSetFormToPublic()
    {
        $this->formService->setFormToPublic($this->code);

        $this->dispatch('do-refresh')->self();
    }

    public function doShowConfirmDelete()
    {
        $this->dispatch('open-confirm-delete-form', code: $this->code);
    }

    public function doDelete(string $code)
    {
        $formService = app()->make(\App\Service\FormService::class);
        $formService->deleteForm($code);

        return redirect('/');
    }

    public function render()
    {
        return view('livewire.form.form-header-action');
    }
}
