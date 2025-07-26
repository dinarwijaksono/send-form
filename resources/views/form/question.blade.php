@extends('layout.main')

@section('main-section')
    <section class="bg-base-100 rounded-md border border-slate-200 shadow p-4 mb-4">
        <div class="mb-4 flex justify-end">
            <ul class="menu menu-horizontal rounded-box gap-1">
                <li><button class="btn btn-sm btn-soft btn-success">Pratinjau</button></li>
                <li><button class="btn btn-sm btn-soft btn-success">Copy link response</button></li>
                <li><button class="btn btn-sm btn-soft btn-success">Publish</button></li>
                <li><button class="btn btn-sm btn-soft btn-error">Hapus form</button></li>
            </ul>
        </div>

        <div role="tablist" class="tabs tabs-border tabs-sm justify-center">
            <a role="tab" class="tab tab-active">Pertanyaan</a>
            <a role="tab" class="tab">Jawaban</a>
        </div>
    </section>

    <section class="bg-base-100 rounded-md border border-slate-200 shadow p-4 mb-4">

        <div class="mb-3">
            <input type="text" value="Judul Formulir"
                class="input input-xl border-0 border-b-1 focus:border-b-2 border-slate-200 focus:border-sky-500 focus:bg-slate-50 w-full rounded-none ring-0 outline-0 focus:outline-none focus:ring-0 focus:ring-transparent focus:shadow-none" />
            <p class="text-error italic">Lorem ipsum dolor sit amet consectetur adipisicing.</p>
        </div>

        <div class="mb-3">
            <input type="text" placeholder="Deskripsi"
                class="input border-0 border-b-1 focus:border-b-2 border-slate-200 focus:border-sky-500 focus:bg-slate-50 w-full rounded-none ring-0 outline-0 focus:outline-none focus:ring-0 focus:ring-transparent focus:shadow-none" />
        </div>

    </section>

    <section class="bg-base-100 rounded-md border border-slate-200 shadow p-4 mb-4">

        <div class="flex gap-2">
            <div class="basis-8/12">
                <input type="text" placeholder="Pertanyaan"
                    class="input border-0 border-b-1 focus:border-b-2 border-slate-200 focus:border-sky-500 focus:bg-slate-50 w-full rounded-none ring-0 outline-0 focus:outline-none focus:ring-0 focus:ring-transparent focus:shadow-none" />
            </div>

            <div class="basis-4/12">
                <select
                    class="select w-full ring-0 outline-0 focus:outline-none focus:ring-0 focus:ring-transparent focus:shadow-none">
                    <option>Text</option>
                    <option>Date</option>
                    <option>Dropdown</option>
                </select>
            </div>
        </div>

        <hr class="mt-10 mb-4 border-0 border-b-1 border-slate-200 w-full">

        <div class="flex justify-end gap-4 items-center">
            <button class="btn btn-sm btn-error text-white">Hapus</button>

            <div>
                <label for="required" class="mr-1 text-sm font-semibold">Wajib diisi</label>
                <input type="checkbox" id="required" checked="checked" class="checkbox" />
            </div>

        </div>

    </section>

    <section class="fixed right-3 top-60 bg-base-100 rounded-md border border-slate-200 shadow p-4 mb-4">
        <ul class="menu rounded-box">
            <li class="mb-1"><a href="/" class="btn btn-sm btn-success btn-soft">Home</a></li>
            <li class="mb-1"><button class="btn btn-sm btn-success btn-soft">Buat Pertanyaan</button></li>
            <li class="mb-1"><button class="btn btn-sm btn-success btn-soft">Simpan perubahan</button></li>
        </ul>
    </section>
@endsection
