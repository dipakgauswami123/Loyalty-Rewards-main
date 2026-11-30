<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LoyaltyApp') — Loyalty Rewards</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full flex flex-col bg-slate-50 text-slate-900 font-sans">

@if(!View::hasSection('hide_nav'))
<header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/85 backdrop-blur-md">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-4">
            {{-- Brand --}}
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 group shrink-0">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-sm shadow-emerald-600/25 transition-transform group-hover:scale-105">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/>
                        <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                        <path d="M4 22h16"/>
                        <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/>
                        <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/>
                        <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>
                    </svg>
                </span>
                <div class="flex flex-col">
                    <span class="text-base font-extrabold tracking-tight text-slate-900 leading-none">LoyaltyApp</span>
                    <span class="text-[11px] font-medium text-slate-500 leading-tight">Rewards &amp; Perks</span>
                </div>
            </a>

            {{-- Desktop Nav Links --}}
            <nav class="hidden md:flex items-center gap-1" aria-label="Main navigation">
                @auth
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}"
                           class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('admin.batches.index') }}"
                           class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.batches.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            Batches
                        </a>
                        <a href="{{ route('admin.rewards.index') }}"
                           class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.rewards.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            Rewards
                        </a>
                        <a href="{{ route('admin.redemptions.index') }}"
                           class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.redemptions.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            Redemptions
                        </a>
                    @else
                        <a href="{{ route('claim.form') }}"
                           class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('claim.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            Enter Code
                        </a>
                        <a href="{{ route('points.index') }}"
                           class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('points.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            My Points
                        </a>
                        <a href="{{ route('rewards.index') }}"
                           class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('rewards.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            Rewards
                        </a>
                        <a href="{{ route('redemptions.index') }}"
                           class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('redemptions.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            My Redemptions
                        </a>
                    @endif
                @endauth
            </nav>

            {{-- Right Actions --}}
            <div class="hidden md:flex items-center gap-3">
                @auth
                    @if(auth()->user()->is_admin)
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-indigo-200 bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700">
                            <span class="h-1.5 w-1.5 rounded-full bg-indigo-600"></span>
                            Admin
                        </span>
                    @else
                        <a href="{{ route('points.index') }}"
                           class="inline-flex items-center gap-1.5 rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-xs font-bold text-amber-800 transition hover:bg-amber-100 tabular-nums"
                           title="Current points balance">
                            <svg class="h-3.5 w-3.5 text-amber-500" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z"/>
                            </svg>
                            {{ number_format(auth()->user()->balance()) }} pts
                        </a>
                    @endif

                    <div class="flex items-center gap-2 pl-2 border-l border-slate-200">
                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-900 text-xs font-bold text-white uppercase">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <span class="text-sm font-medium text-slate-700 max-w-[140px] truncate">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="ml-1">
                            @csrf
                            <button type="submit"
                                    class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-slate-500 transition hover:bg-rose-50 hover:text-rose-600 cursor-pointer">
                                Logout
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                        Sign in
                    </a>
                    <a href="{{ route('register') }}" class="btn-primary py-2">
                        Get Started
                    </a>
                @endauth
            </div>

            {{-- Mobile Menu Toggle --}}
            <button type="button" id="mobile-menu-toggle" aria-expanded="false" aria-controls="mobile-menu"
                    class="md:hidden inline-flex items-center justify-center rounded-xl p-2 text-slate-600 hover:bg-slate-100 hover:text-slate-900">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        {{-- Mobile Menu --}}
        <div id="mobile-menu" class="hidden md:hidden border-t border-slate-100 py-3 space-y-1">
            @auth
                <div class="flex items-center justify-between px-3 py-2 mb-2 rounded-xl bg-slate-50">
                    <div class="flex items-center gap-2.5">
                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-900 text-xs font-bold text-white uppercase">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-slate-900">{{ auth()->user()->name }}</div>
                            <div class="text-xs text-slate-500">{{ auth()->user()->email }}</div>
                        </div>
                    </div>
                    @if(!auth()->user()->is_admin)
                        <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-bold text-amber-800 tabular-nums">
                            {{ number_format(auth()->user()->balance()) }} pts
                        </span>
                    @endif
                </div>

                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="block rounded-xl px-3 py-2 text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-700 hover:bg-slate-100' }}">Dashboard</a>
                    <a href="{{ route('admin.batches.index') }}" class="block rounded-xl px-3 py-2 text-sm font-medium {{ request()->routeIs('admin.batches.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-700 hover:bg-slate-100' }}">Batches</a>
                    <a href="{{ route('admin.rewards.index') }}" class="block rounded-xl px-3 py-2 text-sm font-medium {{ request()->routeIs('admin.rewards.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-700 hover:bg-slate-100' }}">Rewards</a>
                    <a href="{{ route('admin.redemptions.index') }}" class="block rounded-xl px-3 py-2 text-sm font-medium {{ request()->routeIs('admin.redemptions.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-700 hover:bg-slate-100' }}">Redemptions</a>
                @else
                    <a href="{{ route('claim.form') }}" class="block rounded-xl px-3 py-2 text-sm font-medium {{ request()->routeIs('claim.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-700 hover:bg-slate-100' }}">Enter Code</a>
                    <a href="{{ route('points.index') }}" class="block rounded-xl px-3 py-2 text-sm font-medium {{ request()->routeIs('points.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-700 hover:bg-slate-100' }}">My Points</a>
                    <a href="{{ route('rewards.index') }}" class="block rounded-xl px-3 py-2 text-sm font-medium {{ request()->routeIs('rewards.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-700 hover:bg-slate-100' }}">Rewards</a>
                    <a href="{{ route('redemptions.index') }}" class="block rounded-xl px-3 py-2 text-sm font-medium {{ request()->routeIs('redemptions.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-700 hover:bg-slate-100' }}">My Redemptions</a>
                @endif

                <form method="POST" action="{{ route('logout') }}" class="pt-2 border-t border-slate-100">
                    @csrf
                    <button type="submit" class="w-full text-left rounded-xl px-3 py-2 text-sm font-semibold text-rose-600 hover:bg-rose-50">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Sign in</a>
                <a href="{{ route('register') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold text-emerald-700 bg-emerald-50">Get Started</a>
            @endauth
        </div>
    </div>
</header>

<main class="flex-1 mx-auto w-full max-w-6xl px-4 sm:px-6 lg:px-8 py-8">
    {{-- Flash & Validation Alerts --}}
    @if(session('status'))
        <div data-alert class="mb-6 flex items-start justify-between gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm text-emerald-900 shadow-xs transition-all duration-200">
            <div class="flex items-center gap-2.5">
                <svg class="h-5 w-5 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-medium">{{ session('status') }}</span>
            </div>
            <button type="button" data-dismiss-alert class="text-emerald-600 hover:text-emerald-800 p-0.5 cursor-pointer" aria-label="Dismiss">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div data-alert class="mb-6 flex items-start justify-between gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-sm text-rose-900 shadow-xs transition-all duration-200">
            <div class="flex items-center gap-2.5">
                <svg class="h-5 w-5 text-rose-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
            <button type="button" data-dismiss-alert class="text-rose-600 hover:text-rose-800 p-0.5 cursor-pointer" aria-label="Dismiss">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div data-alert class="mb-6 flex items-start justify-between gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-sm text-rose-900 shadow-xs transition-all duration-200">
            <div class="flex items-start gap-2.5">
                <svg class="h-5 w-5 text-rose-600 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <ul class="space-y-0.5 font-medium">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" data-dismiss-alert class="text-rose-600 hover:text-rose-800 p-0.5 cursor-pointer" aria-label="Dismiss">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    @yield('content')
</main>

<footer class="border-t border-slate-200/80 bg-white py-6 mt-auto">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
        <span>&copy; {{ date('Y') }} LoyaltyApp. Secure code-based rewards platform.</span>
        <span>HMAC-SHA256 Protected &middot; Atomic Ledger</span>
    </div>
</footer>
@else
    @yield('content')
@endif

{{-- Confirmation Modal --}}
<div id="confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs" role="dialog" aria-modal="true" aria-labelledby="confirm-modal-title">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl border border-slate-200">
        <div class="flex items-start gap-3">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-rose-50 text-rose-600">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <div class="flex-1">
                <h3 id="confirm-modal-title" class="text-base font-bold text-slate-900">Confirm Action</h3>
                <p id="confirm-modal-message" class="mt-1 text-sm text-slate-600">Are you sure you want to continue?</p>
            </div>
        </div>
        <div class="mt-6 flex items-center justify-end gap-2.5">
            <button type="button" data-confirm-cancel class="btn-secondary cursor-pointer">Cancel</button>
            <button type="button" id="confirm-modal-submit" class="btn-danger cursor-pointer">Confirm</button>
        </div>
    </div>
</div>

</body>
</html>
