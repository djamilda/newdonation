<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donation App</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-emerald-50 text-slate-800 antialiased">
    <div class="flex min-h-screen flex-col">
        <header class="border-b border-emerald-100 bg-white/85 backdrop-blur">
            <nav class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                <a class="text-lg font-semibold tracking-normal text-emerald-800" href="{{ route('campaign.index') }}">
                    Donation App
                </a>
                <div class="flex items-center gap-2">
                    <a href="{{ route('campaign.index') }}" class="rounded-md px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-700">
                        Campaign
                    </a>
                    <a href="{{ route('donation.index') }}" class="rounded-md px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-700">
                        Donasi
                    </a>
                </div>
            </nav>
        </header>

        <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8 sm:px-6 lg:px-8">
            @yield('content')
        </main>

        <footer class="border-t border-emerald-100 bg-white/75">
            <div class="mx-auto flex max-w-6xl flex-col gap-2 px-4 py-5 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
                <p>&copy; {{ date('Y') }} Donation App. Kelola donasi dengan sederhana.</p>
                <p class="text-emerald-700">Dibuat untuk campaign yang berdampak.</p>
            </div>
        </footer>
    </div>
</body>
</html>
