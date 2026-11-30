@extends('layouts.app')
@section('title', 'Add Reward')
@section('content')
<div class="mx-auto max-w-xl space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Add Reward</h1>
            <p class="mt-1 text-sm text-slate-500">Create a new item in the customer rewards catalog.</p>
        </div>
        <a href="{{ route('admin.rewards.index') }}" class="btn-secondary">&larr; Back</a>
    </div>

    <div class="card-surface p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.rewards.store') }}" class="space-y-5">
            @csrf
            <div>
                <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Reward Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       class="input-field" placeholder="e.g. Insulated Coffee Mug" required autofocus>
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Description <span class="text-xs font-normal text-slate-400">(optional)</span>
                </label>
                <textarea id="description" name="description" rows="3"
                          class="input-field" placeholder="Brief details about this reward...">{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="points_cost" class="block text-sm font-semibold text-slate-700 mb-1.5">Points Cost</label>
                    <input type="number" id="points_cost" name="points_cost"
                           value="{{ old('points_cost', 30) }}" min="1" class="input-field tabular-nums" required>
                </div>
                <div>
                    <label for="stock" class="block text-sm font-semibold text-slate-700 mb-1.5">Initial Stock</label>
                    <input type="number" id="stock" name="stock"
                           value="{{ old('stock', 10) }}" min="0" class="input-field tabular-nums" required>
                </div>
            </div>

            <button type="submit" class="btn-primary w-full py-3 cursor-pointer">
                Create Reward
            </button>
        </form>
    </div>
</div>
@endsection
