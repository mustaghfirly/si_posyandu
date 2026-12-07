@props(['judul' => 'Portal Pengunjung', 'pengunjung' => null])

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $judul }} · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-100 text-gray-900 min-h-screen">
    <header class="bg-teal-900 text-white">
        <div class="max-w-md mx-auto px-5 pt-6 pb-5">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs text-teal-100">Posyandu · Portal Pengunjung</p>
                    <h1 class="text-xl font-bold mt-1">{{ $judul }}</h1>
                </div>

                @if ($pengunjung)
                <form method="POST" action="{{ route('portal.keluar') }}">
                    @csrf
                    <button type="submit" class="text-xs underline text-teal-100 hover:text-white">Keluar</button>
                </form>
                @endif
            </div>

            @if ($pengunjung)
            <p class="text-sm text-teal-100 mt-2">{{ $pengunjung->nama }}</p>
            @endif
        </div>
    </header>

    <main class="max-w-md mx-auto px-4 py-4 pb-10">
        {{ $slot }}
    </main>
</body>

</html>