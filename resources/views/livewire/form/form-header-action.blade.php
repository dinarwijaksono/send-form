<section class="bg-base-100 rounded-md shadow p-4 mb-4">
    <div class="mb-4 flex justify-end">
        <ul class="menu menu-horizontal rounded-box gap-1">
            <li><a href="/form/{{ $code }}" target="_blank" class="btn btn-sm btn-soft btn-success">Pratinjau</a>
            </li>
            <li><button class="btn btn-sm btn-soft btn-success">Copy link response</button></li>
            @if ($form->is_public)
                <li><button type="button" class="btn btn-sm btn-soft btn-error">Private</button></li>
            @else
                <li><button type="button" wire:click="doSetFormToPublic"
                        class="btn btn-sm btn-soft btn-success">Publish</button></li>
            @endif

            <li><button type="button" wire:click="doShowConfirmDelete('{{ $code }}')"
                    class="btn btn-sm btn-soft btn-error">Hapus form</button></li>
        </ul>
    </div>

    <div role="tablist" class="tabs tabs-border tabs-sm justify-center">
        <a href="/form/question/{{ $code }}" role="tab" @class(['tab', 'tab-active' => $path == 'question'])>Pertanyaan</a>
        <a href="/form/answer/{{ $code }}" role="tab" @class(['tab', 'tab-active' => $path == 'answer'])>Jawaban</a>
    </div>

    <script src="/sweetalert/sweetalert.js"></script>
    <script>
        window.addEventListener('open-confirm-delete-form', event => {
            Swal.fire({
                title: "Kamu yakin?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Ya, hapus formulir!"
            }).then((result) => {
                if (result.isConfirmed) {
                    Livewire.dispatch('do-delete', {
                        code: event.detail.code
                    })
                }
            });
        })
    </script>
</section>
