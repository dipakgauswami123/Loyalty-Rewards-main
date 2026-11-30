@extends('layouts.app')
@section('title', 'Enter Code')
@section('content')
<div class="mx-auto max-w-xl">
    <div class="card-surface overflow-hidden">
        <div class="bg-gradient-to-r from-emerald-600 to-teal-600 px-6 py-7 text-white">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <span class="inline-flex items-center rounded-full bg-white/15 px-2.5 py-0.5 text-xs font-semibold">
                        Claim Points
                    </span>
                    <h1 class="mt-2 text-2xl font-extrabold tracking-tight">Enter Product Code</h1>
                    <p class="mt-1 text-sm text-emerald-50">
                        Type the 10-character secret code printed inside your product box.
                    </p>
                </div>
                <div class="hidden sm:flex h-12 w-12 items-center justify-center rounded-2xl bg-white/15 backdrop-blur-xs">
                    <svg class="h-6 w-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/>
                        <path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="p-6 sm:p-8">
            <form method="POST" action="{{ route('claim.store') }}" class="space-y-5">
                @csrf
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="code" class="block text-sm font-semibold text-slate-700">Secret Code</label>
                        <span class="text-xs text-slate-400 font-mono">Format: XXXXX-XXXXX</span>
                    </div>
                    <input type="text"
                           id="code"
                           name="code"
                           value="{{ old('code') }}"
                           data-code-input
                           placeholder="ABCDE-12345"
                           maxlength="11"
                           autocomplete="off"
                           autofocus
                           required
                           class="input-field py-4 text-center font-mono text-2xl font-bold tracking-[0.22em] uppercase placeholder:text-slate-300 placeholder:font-normal">
                </div>

                <button type="submit" class="btn-primary w-full py-3.5 text-base cursor-pointer">
                    Claim Points
                </button>
            </form>

            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3 border-t border-slate-100 pt-5 text-xs text-slate-500">
                <div class="flex items-start gap-2">
                    <svg class="h-4 w-4 text-emerald-600 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    <span>Each code is single-use and verified against HMAC-SHA256 hashes.</span>
                </div>
                <div class="flex items-start gap-2">
                    <svg class="h-4 w-4 text-amber-500 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                    <span>5 consecutive invalid attempts trigger a 10-minute security cooldown.</span>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5 flex items-center justify-between rounded-2xl border border-slate-200 bg-white px-5 py-4">
        <div>
            <div class="text-xs font-medium text-slate-500">Your current balance</div>
            <div class="text-lg font-extrabold text-slate-900 tabular-nums">{{ number_format(auth()->user()->balance()) }} pts</div>
        </div>
        <a href="{{ route('rewards.index') }}" class="btn-secondary py-2">
            Browse Rewards &rarr;
        </a>
    </div>
</div>
@endsection
