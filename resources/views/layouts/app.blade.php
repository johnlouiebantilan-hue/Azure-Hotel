<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') · Hotel Azure</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui'] }, colors: { navy: '#0F2942', azure: '#0284C7', mist: '#F8FAFC' } } } }</script>
    <style type="text/tailwindcss">
        @layer components {
            .btn { @apply inline-flex items-center justify-center rounded-lg bg-azure px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-sky-700; }
            .btn-ghost { @apply inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50; }
            .btn-danger { @apply inline-flex items-center justify-center rounded-lg bg-rose-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-rose-600; }
            .btn-sm { @apply px-3 py-1.5 text-xs; }
            .input { @apply w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm placeholder-slate-400 focus:border-azure focus:bg-white focus:outline-none focus:ring-2 focus:ring-azure/20; }
            .label { @apply mb-1.5 block text-sm font-medium text-slate-600; }
            .card { @apply rounded-2xl border border-slate-100 bg-white p-5 shadow-sm; }
            .th { @apply px-5 py-3 text-left text-xs font-semibold text-slate-500; }
            .td { @apply px-5 py-3.5 text-sm text-slate-600; }
        }
    </style>
</head>
<body class="bg-mist font-sans text-slate-700 antialiased">
<div class="flex min-h-screen">
    <aside class="sticky top-0 hidden h-screen w-60 shrink-0 flex-col border-r border-slate-100 bg-white md:flex">
        <div class="px-7 py-7 text-2xl font-bold tracking-tight text-navy">HOTEL<span class="text-azure">.</span></div>
        <nav class="flex-1 space-y-1 px-4">
            @foreach ([
                ['dashboard', 'Home', 'home', 'dashboard'],
                ['guests.index', 'Guests', 'users', 'guests.*'],
                ['reservations.index', 'Reservations', 'calendar', 'reservations.*'],
                ['rooms.index', 'Rooms', 'building', 'rooms.*'],
                ['housekeeping.index', 'Housekeeping', 'sparkles', 'housekeeping.*'],
            ] as [$route, $label, $icon, $pattern])
                <a href="{{ route($route) }}"
                   class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs($pattern) ? 'bg-azure/10 text-azure' : 'text-slate-500 hover:bg-slate-50' }}">
                    <x-icon :name="$icon" />{{ $label }}
                </a>
            @endforeach
        </nav>
        <div class="border-t border-slate-100 px-7 py-5 text-xs text-slate-400">Hotel Azure · v1.0</div>
    </aside>

    <div class="min-w-0 flex-1">
        <header class="sticky top-0 z-10 flex items-center justify-between gap-4 border-b border-slate-100 bg-white/90 px-6 py-3.5 backdrop-blur">
            <form method="GET" action="{{ route('guests.index') }}" class="relative w-full max-w-sm">
                <x-icon name="search" class="absolute left-3.5 top-2.5 h-4 w-4 text-slate-400" />
                <input name="q" placeholder="Search guests…" class="w-full rounded-full bg-slate-100 py-2 pl-10 pr-4 text-sm focus:outline-none focus:ring-2 focus:ring-azure/20">
            </form>
            <div class="flex items-center gap-4">
                <span class="hidden text-sm text-slate-400 sm:block">{{ now()->format('D, M j Y') }}</span>
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-slate-500"><x-icon name="bell" class="h-4 w-4" /></span>
                <div class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-azure text-xs font-semibold text-white">FD</span>
                    <div class="hidden leading-tight sm:block">
                        <p class="text-sm font-semibold text-navy">Front Desk</p>
                        <p class="text-xs text-slate-400">Staff</p>
                    </div>
                </div>
            </div>
        </header>

        <nav class="flex gap-4 overflow-x-auto border-b border-slate-100 bg-white px-6 py-2 text-sm md:hidden">
            <a href="{{ route('dashboard') }}">Home</a>
            <a href="{{ route('reservations.index') }}">Reservations</a>
            <a href="{{ route('rooms.index') }}">Rooms</a>
            <a href="{{ route('guests.index') }}">Guests</a>
            <a href="{{ route('housekeeping.index') }}">Housekeeping</a>
        </nav>

        <main class="mx-auto max-w-7xl p-6">
            <h1 class="mb-5 text-xl font-semibold text-navy">@yield('title', 'Dashboard')</h1>
            @if (session('success'))
                <div class="mb-4 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-4 rounded-xl bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>