<section class="bg-base-100 rounded-md shadow p-4 mb-4">
    <div class="mb-4 flex justify-end">
        <ul class="menu menu-horizontal rounded-box gap-1">
            <li><button class="btn btn-sm btn-soft btn-success">Pratinjau</button></li>
            <li><button class="btn btn-sm btn-soft btn-success">Copy link response</button></li>
            <li><button class="btn btn-sm btn-soft btn-success">Publish</button></li>
            <li><button type="button" wire:click="doDelete('{{ $code }}')"
                    class="btn btn-sm btn-soft btn-error">Hapus form</button></li>
        </ul>
    </div>

    <div role="tablist" class="tabs tabs-border tabs-sm justify-center">
        <a href="/form/question/{{ $code }}" role="tab" @class(['tab', 'tab-active' => $path == 'question'])>Pertanyaan</a>
        <a href="/form/answer/{{ $code }}" role="tab" @class(['tab', 'tab-active' => $path == 'answer'])>Jawaban</a>
    </div>
</section>
