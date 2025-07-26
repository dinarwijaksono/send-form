<!doctype html>
<html data-theme="light">

<head>
    <meta charset="utf-8" />
    <title>{{ env('APP_NAME') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" /> @vite('resources/css/app.css')
</head>

<body>

    <main class="flex justify-center py-4 bg-sky-100 min-h-screen">
        <div class="basis-11/12 md:basis-7/12">

            <section class="bg-base-100 border-b-4 border-success rounded-md shadow p-4 mb-4">
                <div class="mb-2">
                    <h1 class="text-2xl mb-2">Judul Formulir</h1>

                    <p class="text-sm">Lorem ipsum dolor sit amet consectetur adipisicing elit. Iusto, facere.</p>

                    <hr class="mt-10 mb-4 border-0 border-b-1 border-slate-200 w-full">

                    <p class="text-sm text-error font-medium italic">* Menunjukan pertanyaan wajib diisi.</p>
                </div>
            </section>

            <section class="bg-base-100 rounded-md shadow p-4 mb-4">
                <h2 class="text-xl mb-4">Pertanyaan <span class="text-error">*</span></h2>

                <div class="w-full">
                    <input type="text" placeholder="Pertanyaan"
                        class="input border-0 border-b-1 focus:border-b-2 border-slate-200 focus:border-sky-500 focus:bg-slate-50 w-full rounded-none ring-0 outline-0 focus:outline-none focus:ring-0 focus:ring-transparent focus:shadow-none" />
                </div>
            </section>

            <section class="bg-base-100 rounded-md shadow p-4 mb-4 border border-error">
                <h2 class="text-xl mb-4">Pertanyaan <span class="text-error">*</span></h2>

                <div class="w-full mb-4">
                    <input type="text" placeholder="Pertanyaan"
                        class="input border-0 border-b-1 focus:border-b-2 border-slate-200 focus:border-sky-500 focus:bg-slate-50 w-full rounded-none ring-0 outline-0 focus:outline-none focus:ring-0 focus:ring-transparent focus:shadow-none" />
                </div>

                <p class="text-sm text-error font-semibold italic">Pertanyaan ini wajib diisi</p>
            </section>

            <div class="flex justify-between gap-1">
                <div class="basis-2/12">
                    <button class="btn btn-success text-white w-full">Kirim</button>
                </div>

                <div class="basis-auto">
                    <button class="btn btn-success btn-soft hover:text-white no-underline w-full">Kosongkan
                        formulir</button>
                </div>
            </div>

        </div>
    </main>

</body>

</html>
