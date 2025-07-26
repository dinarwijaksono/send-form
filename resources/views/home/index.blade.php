@extends('layout.main')

@section('main-section')
    <section class="bg-base-100 rounded border border-slate-200 shadow p-4 mb-4 flex justify-center">
        <a href="/form/question/code" class="btn btn-sm btn-success text-white w-5/12">Buat formulir</a>
    </section>

    @for ($i = 0; $i < 3; $i++)
        <section class="bg-base-100 rounded border border-slate-200 shadow p-4 mb-4">
            <h1 class="font-semibold">Judul form</h1>

            <div class="flex justify-end gap-2">
                <button class="btn btn-sm btn-success btn-soft">Edit</button>
                <button class="btn btn-sm btn-success btn-soft">Lihat jawaban</button>
            </div>
        </section>
    @endfor
@endsection
