@extends('layouts.app')
@section('title', 'My Points')
@section('content')
@php
    $totalEarned = $entries->where('delta', '>', 0)->sum('delta');
    $totalSpent  = abs($entries->where('delta', '<', 0)->sum('delta'));
@endphp

<div class="space-y-6">
    {{-- Balance Hero --}}
    <div class="rounded-2xl bg-gradient-to-br from-slate-900 via-slate-800 to-emerald-950 p-6 sm:p-8 text-white shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-emerald-300">Available Points Balance</div>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-4xl sm:text-5xl font-extrabold tabular-nums">{{ number_format($balance) }}</span>
                    <span class="text-base font-semibold text-slate-300">pts</span>
                </div>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('claim.form') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/20">
                    + Enter Code
                </a>
                <a href="{{ route('rewards.index') }}" class="btn-primary">
                    Redeem Rewards &rarr;
                </a>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-2 sm:grid-cols-3 gap-4 border-t border-white/10 pt-5">
            <div>
                <div class="text-xs text-slate-400">Total Earned</div>
                <div class="mt-0.5 text-lg font-bold text-emerald-400 tabular-nums">+{{ number_format($totalEarned) }} pts</div>
            </div>
            <div>
                <div class="text-xs text-slate-400">Total Redeemed</div>
                <div class="mt-0.5 text-lg font-bold text-rose-300 tabular-nums">-{{ number_format($totalSpent) }} pts</div>
            </div>
            <div class="col-span-2 sm:col-span-1">
                <div class="text-xs text-slate-400">Ledger Transactions</div>
                <div class="mt-0.5 text-lg font-bold text-white tabular-nums">{{ $entries->count() }}</div>
            </div>
        </div>
    </div>

    {{-- Ledger Table --}}
    <div class="card-surface overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-100 px-6 py-4">
            <div>
                <h1 class="text-lg font-bold text-slate-900">Point History</h1>
                <p class="text-xs text-slate-500">Immutable record of all earned and redeemed points</p>
            </div>
        </div>

        @if($entries->isEmpty())
            <div class="px-6 py-14 text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
                </div>
                <h2 class="mt-3 text-sm font-bold text-slate-900">No point activity yet</h2>
                <p class="mt-1 text-sm text-slate-500">Claim a product box code to earn your first points.</p>
                <a href="{{ route('claim.form') }}" class="btn-primary mt-5">Enter a Code</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/80 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3.5">Date &amp; Time</th>
                            <th class="px-6 py-3.5">Activity</th>
                            <th class="px-6 py-3.5 text-right">Points</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach($entries as $e)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-6 py-4 whitespace-nowrap text-slate-600 tabular-nums">
                                    {{ $e->created_at->format('d M Y, H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($e->reason === 'claim')
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-600/15">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                                            Code Claimed
                                        </span>
                                    @elseif($e->reason === 'redeem')
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700 ring-1 ring-rose-600/15">
                                            <span class="h-1.5 w-1.5 rounded-full bg-rose-600"></span>
                                            Reward Redeemed
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-indigo-600/15">
                                            <span class="h-1.5 w-1.5 rounded-full bg-indigo-600"></span>
                                            {{ ucfirst($e->reason) }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right font-bold tabular-nums {{ $e->delta > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ $e->delta > 0 ? '+' : '' }}{{ number_format($e->delta) }} pts
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
