<section class="bg-base-100 rounded-md shadow mb-4 border-t-4 border-success">
    <div class="p-4">
        <div class="mb-2">
            <input type="text" wire:model="title" placeholder="Judul Formulir" wire:blur="doUpdate"
                class="input input-xl border-0 border-b-1 focus:border-b-2 border-slate-200 focus:border-sky-500 focus:bg-slate-50 w-full rounded-none ring-0 outline-0 focus:outline-none focus:ring-0 focus:ring-transparent focus:shadow-none" />
            @error('title')
                <p class="text-error italic">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <input type="text" wire:model="description" placeholder="Deskripsi" wire:blur="doUpdate"
                class="input border-0 border-b-1 focus:border-b-2 border-slate-200 focus:border-sky-500 focus:bg-slate-50 w-full rounded-none ring-0 outline-0 focus:outline-none focus:ring-0 focus:ring-transparent focus:shadow-none" />
        </div>
    </div>

    <div class="m-0 p-0 flex h-1 justify-center overflow-hidden">
        <div class="bg-warning h-full animate-ping w-full hidden" wire:loading.class.remove="hidden"></div>
    </div>
</section>
