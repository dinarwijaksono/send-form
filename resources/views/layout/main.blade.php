<!doctype html>
<html data-theme="light">

<head>
    <meta charset="utf-8" />
    <title>{{ env('APP_NAME') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @vite('resources/css/app.css')
    @livewireStyles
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

    <main class="flex justify-center py-4 bg-sky-100 min-h-screen">
        <div class="basis-11/12 md:basis-7/12">
            @yield('main-section')
        </div>
    </main>

    @livewireScriptConfig
</body>

</html>
