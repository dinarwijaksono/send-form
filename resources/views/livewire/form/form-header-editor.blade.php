<section class="bg-base-100 rounded-md border-b-4 border-success shadow p-4 mb-4">

    <div class="mb-3">
        <input type="text" wire:model="title" placeholder="Judul Formulir"
            class="input input-xl border-0 border-b-1 focus:border-b-2 border-slate-200 focus:border-sky-500 focus:bg-slate-50 w-full rounded-none ring-0 outline-0 focus:outline-none focus:ring-0 focus:ring-transparent focus:shadow-none" />
        @error('title')
            <p class="text-error italic">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-3">
        <input type="text" wire:model="description" placeholder="Deskripsi"
            class="input border-0 border-b-1 focus:border-b-2 border-slate-200 focus:border-sky-500 focus:bg-slate-50 w-full rounded-none ring-0 outline-0 focus:outline-none focus:ring-0 focus:ring-transparent focus:shadow-none" />
    </div>

</section>
