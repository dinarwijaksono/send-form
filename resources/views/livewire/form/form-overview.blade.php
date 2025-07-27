<div>
    <section class="bg-base-100 rounded border border-slate-200 shadow p-4 mb-4 flex justify-center">
        <button wire:click="createForm()" class="btn btn-sm btn-success text-white w-5/12">Buat
            formulir</button>
    </section>

    @for ($i = 0; $i < 10; $i++)
        <section class="bg-base-100 rounded border border-slate-200 shadow p-4 mb-4">
            <h1 class="font-semibold">Judul form</h1>

            <div class="flex justify-end gap-2">
                <a href="/form/question" class="btn btn-sm btn-success btn-soft">Edit</a>
                <a href="/form/answer" class="btn btn-sm btn-success btn-soft">Lihat jawaban</a>
            </div>
        </section>
    @endfor
</div>
