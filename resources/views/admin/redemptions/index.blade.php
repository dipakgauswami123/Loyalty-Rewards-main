@extends('layouts.app')
@section('title', 'Redemptions')
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">All Redemptions</h1>
            <p class="mt-1 text-sm text-slate-500">Review customer reward requests and mark pending orders as fulfilled.</p>
        </div>
    </div>

    @if(!$redemptions->isEmpty())
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="relative flex-1 max-w-sm">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                </svg>
                <input type="search"
                       placeholder="Search customer or reward..."
                       data-filter-input
                       data-filter-target="[data-redemption-row]"
                       data-filter-empty="#redemptions-empty-filter"
                       class="input-field pl-10">
            </div>

            <div class="flex items-center gap-2">
                <button type="button" data-status-filter="all" class="is-active rounded-xl border border-slate-900 bg-slate-900 px-3.5 py-2 text-xs font-semibold text-white transition cursor-pointer">All</button>
                <button type="button" data-status-filter="pending" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50 cursor-pointer">Pending</button>
                <button type="button" data-status-filter="fulfilled" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50 cursor-pointer">Fulfilled</button>
            </div>
        </div>
    @endif

    <div class="card-surface overflow-hidden">
        @if($redemptions->isEmpty())
            <div class="px-6 py-14 text-center">
                <h2 class="text-sm font-bold text-slate-900">No redemptions recorded yet</h2>
                <p class="mt-1 text-sm text-slate-500">Customer reward redemptions will appear here once submitted.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/80 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3.5">Customer</th>
                            <th class="px-6 py-3.5">Reward</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5">Date</th>
                            <th class="px-6 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach($redemptions as $r)
                            <tr data-redemption-row
                                data-filter-text="{{ $r->user->name }} {{ $r->user->email }} {{ $r->reward->name ?? '' }}"
                                data-filter-status="{{ $r->status }}"
                                class="hover:bg-slate-50/70 transition">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-slate-900">{{ $r->user->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $r->user->email }}</div>
                                </td>
                                <td class="px-6 py-4 font-medium text-slate-800">
                                    {{ $r->reward->name ?? 'Deleted Reward' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($r->status === 'pending')
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 ring-1 ring-amber-600/20">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            Pending
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-600/20">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                                            Fulfilled
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-slate-500 tabular-nums">
                                    {{ $r->created_at->format('d M Y, H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    @if($r->status === 'pending')
                                        <form method="POST"
                                              action="{{ route('admin.redemptions.fulfill', $r) }}"
                                              class="inline"
                                              data-confirm="Mark {{ $r->user->name }}'s redemption of '{{ $r->reward->name ?? 'reward' }}' as fulfilled?"
                                              data-confirm-title="Fulfill Redemption"
                                              data-confirm-label="Mark Fulfilled"
                                              data-confirm-tone="primary">
                                            @csrf
                                            <button type="submit" class="btn-primary py-1.5 px-3 text-xs cursor-pointer">
                                                Mark Fulfilled
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-400">Completed</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div id="redemptions-empty-filter" class="hidden px-6 py-10 text-center text-sm text-slate-500">
                No redemptions match your search or filter.
            </div>
        @endif
    </div>
</div>
@endsection
