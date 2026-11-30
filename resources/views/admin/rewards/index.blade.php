@extends('layouts.app')
@section('title', 'Manage Rewards')
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Manage Rewards</h1>
            <p class="mt-1 text-sm text-slate-500">Create, edit, and manage stock for items in the customer catalog.</p>
        </div>
        <a href="{{ route('admin.rewards.create') }}" class="btn-primary">+ Add Reward</a>
    </div>

    @if(!$rewards->isEmpty())
        <div class="relative max-w-sm">
            <svg class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
            </svg>
            <input type="search"
                   placeholder="Search rewards..."
                   data-filter-input
                   data-filter-target="[data-admin-reward-row]"
                   data-filter-empty="#admin-rewards-empty-filter"
                   class="input-field pl-10">
        </div>
    @endif

    <div class="card-surface overflow-hidden">
        @if($rewards->isEmpty())
            <div class="px-6 py-14 text-center">
                <h2 class="text-sm font-bold text-slate-900">No rewards yet</h2>
                <p class="mt-1 text-sm text-slate-500">Add your first reward so customers can start redeeming their points.</p>
                <a href="{{ route('admin.rewards.create') }}" class="btn-primary mt-5">+ Add Reward</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/80 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3.5">Reward</th>
                            <th class="px-6 py-3.5">Points Cost</th>
                            <th class="px-6 py-3.5">Stock</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach($rewards as $reward)
                            <tr data-admin-reward-row
                                data-filter-text="{{ $reward->name }} {{ $reward->description ?? '' }}"
                                class="hover:bg-slate-50/70 transition">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-slate-900">{{ $reward->name }}</div>
                                    @if(!empty($reward->description))
                                        <div class="text-xs text-slate-500 mt-0.5">{{ $reward->description }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 tabular-nums font-semibold text-slate-700">
                                    {{ number_format($reward->points_cost) }} pts
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap tabular-nums">
                                    @if($reward->stock > 0)
                                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-600/15">
                                            {{ $reward->stock }} available
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-rose-50 px-2.5 py-0.5 text-xs font-semibold text-rose-700 ring-1 ring-rose-600/15">
                                            Out of stock
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.rewards.edit', $reward) }}"
                                           class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                                            Edit
                                        </a>
                                        <form method="POST"
                                              action="{{ route('admin.rewards.destroy', $reward) }}"
                                              class="inline"
                                              data-confirm="Delete reward '{{ $reward->name }}'? This action cannot be undone."
                                              data-confirm-title="Delete Reward?"
                                              data-confirm-label="Delete">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-600 hover:text-white cursor-pointer">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div id="admin-rewards-empty-filter" class="hidden px-6 py-10 text-center text-sm text-slate-500">
                No rewards match your search.
            </div>
        @endif
    </div>
</div>
@endsection
