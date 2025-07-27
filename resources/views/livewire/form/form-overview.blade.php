<div>
    <section class="bg-base-100 rounded border border-slate-200 shadow p-4 mb-4 flex justify-center">
        <button wire:click="createForm()" class="btn btn-sm btn-success text-white w-5/12">Buat
            formulir</button>
    </section>

    @foreach ($forms as $form)
        <section class="bg-base-100 rounded border border-slate-200 shadow p-4 mb-4">
            <h1 class="font-semibold">{{ $form->title }}</h1>

            <div class="flex justify-end gap-2">
                <a href="/form/question/{{ $form->code }}" class="btn btn-sm btn-success btn-soft">Edit</a>
                <a href="/form/answer/{{ $form->code }}" class="btn btn-sm btn-success btn-soft">Lihat jawaban</a>
            </div>
        </section>
    @endforeach
</div>
