@extends('layouts.app')
@section('title', 'Create Batch')
@section('content')
<div class="mx-auto max-w-xl space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Create New Batch</h1>
            <p class="mt-1 text-sm text-slate-500">Generate unique single-use codes and export them to CSV.</p>
        </div>
        <a href="{{ route('admin.batches.index') }}" class="btn-secondary">&larr; Back</a>
    </div>

    <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900 flex items-start gap-3">
        <svg class="h-5 w-5 text-amber-600 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
        <div>
            <span class="font-bold">Important:</span> Plaintext codes are <span class="underline font-semibold">only shown once</span> in the downloaded CSV. Only HMAC-SHA256 hashes are stored in the database, so save the CSV file immediately.
        </div>
    </div>

    <div class="card-surface p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.batches.store') }}" class="space-y-5">
            @csrf
            <div>
                <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Batch Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       class="input-field" placeholder="e.g. Winter 2026 Production Run" required autofocus>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="points_per_code" class="block text-sm font-semibold text-slate-700 mb-1.5">Points per Code</label>
                    <input type="number" id="points_per_code" name="points_per_code"
                           value="{{ old('points_per_code', 10) }}" min="1" class="input-field tabular-nums" required>
                </div>
                <div>
                    <label for="quantity" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Number of Codes <span class="text-xs font-normal text-slate-400">(max 1,000)</span>
                    </label>
                    <input type="number" id="quantity" name="quantity"
                           value="{{ old('quantity', 50) }}" min="1" max="1000" class="input-field tabular-nums" required>
                </div>
            </div>

            <button type="submit" class="btn-primary w-full py-3 cursor-pointer">
                Generate Codes &amp; Download CSV
            </button>
        </form>
    </div>
</div>
@endsection
