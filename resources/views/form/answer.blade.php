@extends('layout.main')

@section('main-section')
    <section class="bg-base-100 rounded-md shadow p-4 mb-4">
        <div class="mb-4 flex justify-end">
            <ul class="menu menu-horizontal rounded-box gap-1">
                <li><button class="btn btn-sm btn-soft btn-success">Download csv</button></li>
                <li><button class="btn btn-sm btn-soft btn-success">Pratinjau</button></li>
                <li><button class="btn btn-sm btn-soft btn-success">Copy link response</button></li>
                <li><button class="btn btn-sm btn-soft btn-success">Publish</button></li>
                <li><button class="btn btn-sm btn-soft btn-error">Hapus form</button></li>
            </ul>
        </div>

        <div role="tablist" class="tabs tabs-border tabs-sm justify-center">
            <a href="/form/question/code-001" role="tab" class="tab">Pertanyaan</a>
            <a href="/form/answer/code-001" role="tab" class="tab tab-active">Jawaban</a>
        </div>

    </section>

    <section class="bg-base-100 border-b-4 border-success rounded-md shadow p-4 mb-4">
        <div class="mb-8">
            <h1 class="text-2xl mb-2">Judul Formulir</h1>

            <p class="text-sm">Lorem ipsum dolor sit amet consectetur adipisicing elit. Iusto, facere.</p>
        </div>

        <div role="tablist" class="tabs tabs-border tabs-sm justify-center">
            <button role="tab" class="tab tab-active">Rincian</button>
            <button role="tab" class="tab">Pertanyaan</button>
            <button role="tab" class="tab">Individu</button>
        </div>

        <hr class="mt-4 mb-4 border-0 border-b-1 border-slate-200 w-full">

        <div class="flex justify-baseline gap-2">
            <div class="basis-5/12">
                <select
                    class="select w-full ring-0 outline-0 focus:outline-none focus:ring-0 focus:ring-transparent focus:shadow-none">
                    <option>Text</option>
                    <option>Date</option>
                    <option>Dropdown</option>
                </select>
            </div>

            <div class="basis-5/12 flex justify-center items-center">
                <div class="join">
                    <button class="join-item btn btn-sm">«</button>
                    <button class="join-item btn btn-sm">Halaman 22 dari 40</button>
                    <button class="join-item btn btn-sm">»</button>
                </div>
            </div>

            <div class="basis-2/12 flex justify-end items-center">
                <button class="btn btn-sm btn-success text-white">Pilih</button>
            </div>
        </div>

    </section>

    <section class="bg-base-100 rounded-md shadow p-4 mb-4">

        <h2 class="text-xl mb-2">Pertanyaan</h2>
        <p class="text-sm mb-4">1.000 jawaban</p>

        <div class="max-h-50 overflow-scroll">
            @for ($i = 0; $i < 100; $i++)
                <div class="rounded text-sm bg-base-300 p-2 mb-2">jawaban 1</div>
            @endfor
        </div>

    </section>
@endsection
