<?php

namespace App\Livewire\Form;

use Livewire\Component;

class FormHeaderAction extends Component
{
    public $code;
    public $path;

    public function boot()
    {
        $this->path = isset($_SERVER['REQUEST_URI']) ? explode('/', $_SERVER['REQUEST_URI'])[2] : '';
    }

    public function getListeners()
    {
        return [
            'do-delete' => 'doDelete',
        ];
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
