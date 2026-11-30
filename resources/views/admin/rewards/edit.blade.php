@extends('layouts.app')
@section('title', 'Edit Reward')
@section('content')
<div class="mx-auto max-w-xl space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Edit Reward</h1>
            <p class="mt-1 text-sm text-slate-500">Update points cost, stock levels, or details for {{ $reward->name }}.</p>
        </div>
        <a href="{{ route('admin.rewards.index') }}" class="btn-secondary">&larr; Back</a>
    </div>

    <div class="card-surface p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.rewards.update', $reward) }}" class="space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Reward Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $reward->name) }}"
                       class="input-field" required autofocus>
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Description <span class="text-xs font-normal text-slate-400">(optional)</span>
                </label>
                <textarea id="description" name="description" rows="3"
                          class="input-field" placeholder="Brief details about this reward...">{{ old('description', $reward->description ?? '') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="points_cost" class="block text-sm font-semibold text-slate-700 mb-1.5">Points Cost</label>
                    <input type="number" id="points_cost" name="points_cost"
                           value="{{ old('points_cost', $reward->points_cost) }}" min="1" class="input-field tabular-nums" required>
                </div>
                <div>
                    <label for="stock" class="block text-sm font-semibold text-slate-700 mb-1.5">Stock</label>
                    <input type="number" id="stock" name="stock"
                           value="{{ old('stock', $reward->stock) }}" min="0" class="input-field tabular-nums" required>
                </div>
            </div>

            <button type="submit" class="btn-primary w-full py-3 cursor-pointer">
                Save Changes
            </button>
        </form>
    </div>
</div>
@endsection
