<!doctype html>
<html data-theme="light">

<head>
    <meta charset="utf-8" />
    <title>{{ env('APP_NAME') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" /> @vite('resources/css/app.css')
</head>

<body>

    <navbar class="navbar bg-green-500 shadow-sm text-white">
        <div class="flex-1">
            <a class="btn btn-ghost text-xl">{{ env('APP_NAME') }}</a>
        </div>

        <div class="flex-none">
            <ul class="menu menu-horizontal px-1">
                <li><a>Link</a></li>
                <li>
                    <details>
                        <summary>Parent</summary>
                        <ul class="bg-base-100 rounded-t-none p-2 text-black">
                            <li><a>Link 1</a></li>
                            <li><a>Link 2</a></li>
                        </ul>
                    </details>
                </li>
            </ul>
        </div>
    </navbar>

    <main class="flex justify-center py-4 bg-base-300 min-h-screen">

        <div class="basis-8/12">

            <section class="bg-base-100 rounded border border-slate-200 shadow p-4 mb-4 flex justify-center">
                <a href="/" class="btn btn-sm btn-success text-white w-5/12">Buat formulir</a>
            </section>

            @for ($i = 0; $i < 10; $i++)
                <section class="bg-base-100 rounded border border-slate-200 shadow p-4 mb-4">
                    <h1 class="font-semibold">Judul form</h1>

                    <div class="flex justify-end gap-2">
                        <button class="btn btn-sm btn-primary btn-soft">Lihat jawaban</button>
                        <button class="btn btn-sm btn-warning btn-soft">Edit</button>
                        <button class="btn btn-sm btn-error text-white">Hapus</button>
                    </div>
                </section>
            @endfor

        </div>

    </main>

</body>

</html>
