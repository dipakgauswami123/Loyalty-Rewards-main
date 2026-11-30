@extends('layouts.app')
@section('title', 'Home')
@section('content')
@auth
    @if(auth()->user()->is_admin)
        {{-- Admin Welcome --}}
        <div class="card-surface overflow-hidden">
            <div class="bg-gradient-to-br from-slate-900 via-slate-800 to-emerald-950 px-6 py-10 sm:px-10 text-white">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                    <div>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 px-3 py-1 text-xs font-semibold text-emerald-300 ring-1 ring-emerald-400/30">
                            Administrator Workspace
                        </span>
                        <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold tracking-tight">
                            Welcome back, {{ auth()->user()->name }}
                        </h1>
                        <p class="mt-2 max-w-xl text-sm sm:text-base text-slate-300">
                            Generate secure product code batches, manage your reward inventory, and fulfill customer redemptions from one place.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('admin.dashboard') }}" class="btn-primary">
                            Open Dashboard
                        </a>
                        <a href="{{ route('admin.batches.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/20">
                            + New Batch
                        </a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-100">
                <a href="{{ route('admin.dashboard') }}" class="group p-6 transition hover:bg-slate-50/80">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 group-hover:scale-105 transition">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
                    </div>
                    <h2 class="mt-4 text-sm font-bold text-slate-900">Analytics Dashboard</h2>
                    <p class="mt-1 text-xs text-slate-500">Monitor claim rates, issued points, and top customers.</p>
                </a>
                <a href="{{ route('admin.batches.index') }}" class="group p-6 transition hover:bg-slate-50/80">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 group-hover:scale-105 transition">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
                    </div>
                    <h2 class="mt-4 text-sm font-bold text-slate-900">Code Batches</h2>
                    <p class="mt-1 text-xs text-slate-500">Create batches, export CSVs, or void compromised runs.</p>
                </a>
                <a href="{{ route('admin.rewards.index') }}" class="group p-6 transition hover:bg-slate-50/80">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600 group-hover:scale-105 transition">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 12v10H4V12"/><path d="M2 7h20v5H2z"/><path d="M12 22V7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/></svg>
                    </div>
                    <h2 class="mt-4 text-sm font-bold text-slate-900">Manage Rewards</h2>
                    <p class="mt-1 text-xs text-slate-500">Add new perks, update point costs, and track stock.</p>
                </a>
                <a href="{{ route('admin.redemptions.index') }}" class="group p-6 transition hover:bg-slate-50/80">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-50 text-rose-600 group-hover:scale-105 transition">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                    </div>
                    <h2 class="mt-4 text-sm font-bold text-slate-900">Fulfill Redemptions</h2>
                    <p class="mt-1 text-xs text-slate-500">Review pending customer orders and mark fulfilled.</p>
                </a>
            </div>
        </div>
    @else
        {{-- Customer Welcome --}}
        <div class="space-y-6">
            <div class="card-surface overflow-hidden">
                <div class="bg-gradient-to-br from-emerald-700 via-emerald-600 to-teal-700 px-6 py-10 sm:px-10 text-white">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                        <div>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1 text-xs font-semibold text-white backdrop-blur-xs">
                                Member Portal
                            </span>
                            <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold tracking-tight">
                                Welcome back, {{ auth()->user()->name }}!
                            </h1>
                            <p class="mt-2 max-w-xl text-sm sm:text-base text-emerald-50">
                                Enter secret codes found inside your product boxes to stack up points and unlock exclusive rewards.
                            </p>
                        </div>
                        <div class="rounded-2xl bg-white/15 backdrop-blur-md px-6 py-4 ring-1 ring-white/20 shrink-0">
                            <div class="text-xs font-semibold uppercase tracking-wider text-emerald-100">Available Balance</div>
                            <div class="mt-1 text-3xl font-extrabold tabular-nums">{{ number_format(auth()->user()->balance()) }} <span class="text-base font-semibold">pts</span></div>
                        </div>
                    </div>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('claim.form') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-5 py-2.5 text-sm font-bold text-emerald-700 shadow-sm transition hover:bg-emerald-50">
                            Enter a Code
                        </a>
                        <a href="{{ route('rewards.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/25 bg-white/10 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-white/20">
                            Browse Rewards
                        </a>
                        <a href="{{ route('points.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/25 bg-white/10 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-white/20">
                            Point History
                        </a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <a href="{{ route('claim.form') }}" class="card-surface p-6 transition hover:border-emerald-300 hover:shadow-sm group">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/></svg>
                    </div>
                    <h2 class="mt-4 text-base font-bold text-slate-900 group-hover:text-emerald-700 transition">1. Claim Product Code</h2>
                    <p class="mt-1 text-sm text-slate-500">Enter the 10-character code printed inside your product box to earn instant points.</p>
                </a>
                <a href="{{ route('points.index') }}" class="card-surface p-6 transition hover:border-emerald-300 hover:shadow-sm group">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/></svg>
                    </div>
                    <h2 class="mt-4 text-base font-bold text-slate-900 group-hover:text-emerald-700 transition">2. Track Your Ledger</h2>
                    <p class="mt-1 text-sm text-slate-500">Every point earned and redeemed is recorded in your transparent ledger.</p>
                </a>
                <a href="{{ route('rewards.index') }}" class="card-surface p-6 transition hover:border-emerald-300 hover:shadow-sm group">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 12v10H4V12"/><path d="M2 7h20v5H2z"/><path d="M12 22V7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/></svg>
                    </div>
                    <h2 class="mt-4 text-base font-bold text-slate-900 group-hover:text-emerald-700 transition">3. Redeem Rewards</h2>
                    <p class="mt-1 text-sm text-slate-500">Swap your points for curated rewards and monitor fulfillment status.</p>
                </a>
            </div>
        </div>
    @endif
@else
    {{-- Guest Landing Page --}}
    <div class="space-y-10 py-4">
        <section class="card-surface overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-12">
                <div class="lg:col-span-7 p-8 sm:p-12 flex flex-col justify-center">
                    <span class="inline-flex w-fit items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                        Product Box Loyalty Program
                    </span>
                    <h1 class="mt-4 text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-900 leading-[1.12]">
                        Turn every purchase into <span class="text-emerald-600">real rewards</span>.
                    </h1>
                    <p class="mt-4 text-base text-slate-600 max-w-xl leading-relaxed">
                        Found a secret code inside your product box? Sign in or create a free account to claim points instantly and redeem them for exclusive merchandise and perks.
                    </p>
                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a href="{{ route('register') }}" class="btn-primary px-6 py-3 text-base">
                            Create Free Account
                        </a>
                        <a href="{{ route('login') }}" class="btn-secondary px-6 py-3 text-base">
                            Sign in
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5 bg-gradient-to-br from-slate-900 via-slate-800 to-emerald-900 p-8 sm:p-10 text-white flex flex-col justify-between">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-wider text-emerald-300">Sample Box Code</div>
                        <div class="mt-3 rounded-2xl border border-white/15 bg-white/10 p-5 backdrop-blur-xs">
                            <div class="text-xs text-slate-300">Enter code inside box</div>
                            <div class="mt-2 font-mono text-2xl font-bold tracking-[0.2em] text-white">XK7M9-P4Q2W</div>
                            <div class="mt-4 flex items-center justify-between text-xs text-emerald-300">
                                <span>Single-use HMAC verified</span>
                                <span class="rounded-full bg-emerald-500/20 px-2.5 py-0.5 font-semibold">+10 pts</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 grid grid-cols-3 gap-3 border-t border-white/10 pt-6 text-center">
                        <div>
                            <div class="text-lg font-extrabold">Instant</div>
                            <div class="text-xs text-slate-300">Point Credit</div>
                        </div>
                        <div>
                            <div class="text-lg font-extrabold">Atomic</div>
                            <div class="text-xs text-slate-300">Ledger</div>
                        </div>
                        <div>
                            <div class="text-lg font-extrabold">Secure</div>
                            <div class="text-xs text-slate-300">SHA-256</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="card-surface p-6">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 font-bold text-sm">01</div>
                <h2 class="mt-4 text-base font-bold text-slate-900">Unbox &amp; Find Your Code</h2>
                <p class="mt-1.5 text-sm text-slate-600">Look for the 10-character code card inside participating product packages.</p>
            </div>
            <div class="card-surface p-6">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600 font-bold text-sm">02</div>
                <h2 class="mt-4 text-base font-bold text-slate-900">Claim Points Instantly</h2>
                <p class="mt-1.5 text-sm text-slate-600">Submit your code once to credit your immutable points ledger immediately.</p>
            </div>
            <div class="card-surface p-6">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 font-bold text-sm">03</div>
                <h2 class="mt-4 text-base font-bold text-slate-900">Redeem &amp; Track</h2>
                <p class="mt-1.5 text-sm text-slate-600">Pick rewards from the live catalog and track fulfillment from pending to delivered.</p>
            </div>
        </section>
    </div>
@endauth
@endsection
