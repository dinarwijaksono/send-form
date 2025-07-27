<?php

namespace App\Livewire\Form;

use App\Http\Requests\StoreFormRequest;
use App\Service\FormService;
use Livewire\Component;

class FormHeaderEditor extends Component
{
    public $code;

    public $form;

    public $title;
    public $description;

    protected FormService $formService;

    public function boot()
    {
        $this->formService = app()->make(FormService::class);

        $this->form = $this->formService->getFormByCode($this->code);
    }

    public function mount()
    {
        $this->title = $this->form->title;
        $this->description = $this->form->description;
    }

    public function getRules()
    {
        return (new StoreFormRequest())->rules();
    }

    public function getListeners()
    {
        return [
            'do-update' => 'doUpdate',
            'do-refresh' => 'boot',
        ];
    }

    public function doUpdate()
    {
        $this->validate();

        $form = $this->formService->updateForm($this->code, $this->title, $this->description);

        if ($form) {
            $this->dispatch('do-refresh');
        }
    }

    public function render()
    {
        return view('livewire.form.form-header-editor');
    }
}
