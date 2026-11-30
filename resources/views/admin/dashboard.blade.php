@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('content')
<div class="space-y-6">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Admin Dashboard</h1>
            <p class="mt-1 text-sm text-slate-500">Live overview of code batches, points circulation, and fulfillment.</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('admin.batches.create') }}" class="btn-primary">+ New Batch</a>
            <a href="{{ route('admin.rewards.create') }}" class="btn-secondary">+ Add Reward</a>
        </div>
    </div>

    {{-- KPI Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="card-surface p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Codes Generated</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-slate-600">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/></svg>
                </span>
            </div>
            <div class="mt-3 text-3xl font-extrabold text-slate-900 tabular-nums">{{ number_format($totalCodes) }}</div>
            <div class="mt-1 text-xs text-slate-500 tabular-nums">{{ number_format($totalClaimed) }} claimed ({{ $claimRate }}%)</div>
        </div>

        <div class="card-surface p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Points Issued</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </span>
            </div>
            <div class="mt-3 text-3xl font-extrabold text-emerald-600 tabular-nums">{{ number_format($pointsIssued) }}</div>
            <div class="mt-1 text-xs text-slate-500 tabular-nums">{{ number_format(abs($pointsRedeemed)) }} pts redeemed</div>
        </div>

        <div class="card-surface p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Customers</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </span>
            </div>
            <div class="mt-3 text-3xl font-extrabold text-slate-900 tabular-nums">{{ number_format($customersCount) }}</div>
            <div class="mt-1 text-xs text-slate-500">Registered members</div>
        </div>

        <a href="{{ route('admin.redemptions.index') }}" class="card-surface p-5 transition hover:border-rose-300 hover:shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pending Orders</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg {{ $pendingRedemptions > 0 ? 'bg-rose-50 text-rose-600' : 'bg-slate-100 text-slate-500' }}">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                </span>
            </div>
            <div class="mt-3 text-3xl font-extrabold tabular-nums {{ $pendingRedemptions > 0 ? 'text-rose-600' : 'text-slate-900' }}">{{ number_format($pendingRedemptions) }}</div>
            <div class="mt-1 text-xs font-medium text-emerald-600">Review fulfillment queue &rarr;</div>
        </a>
    </div>

    {{-- Claim Rate Progress Bar --}}
    <div class="card-surface p-6">
        <div class="flex items-center justify-between text-sm">
            <span class="font-bold text-slate-900">Overall Code Claim Rate</span>
            <span class="font-bold text-emerald-600 tabular-nums">{{ $claimRate }}%</span>
        </div>
        <div class="mt-3 h-3 w-full overflow-hidden rounded-full bg-slate-100">
            <div class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-teal-500 transition-all"
                 style="width: {{ min(100, max(0, $claimRate)) }}%"></div>
        </div>
        <div class="mt-2 flex justify-between text-xs text-slate-500 tabular-nums">
            <span>{{ number_format($totalClaimed) }} codes claimed</span>
            <span>{{ number_format(max(0, $totalCodes - $totalClaimed)) }} codes unclaimed</span>
        </div>
    </div>

    {{-- Top 5 Customers --}}
    <div class="card-surface overflow-hidden">
        <div class="border-b border-slate-100 px-6 py-4">
            <h2 class="text-base font-bold text-slate-900">Top 5 Customers</h2>
            <p class="text-xs text-slate-500">Ranked by total points earned from claimed codes</p>
        </div>

        @if($topCustomers->isEmpty())
            <div class="px-6 py-12 text-center text-sm text-slate-500">
                No customer activity recorded yet.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/80 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3.5 w-16">Rank</th>
                            <th class="px-6 py-3.5">Customer</th>
                            <th class="px-6 py-3.5">Email</th>
                            <th class="px-6 py-3.5 text-right">Points Claimed</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach($topCustomers as $i => $u)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-6 py-4">
                                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-full text-xs font-bold {{ $i === 0 ? 'bg-amber-100 text-amber-800' : ($i === 1 ? 'bg-slate-200 text-slate-700' : 'bg-slate-100 text-slate-600') }}">
                                        {{ $i + 1 }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-semibold text-slate-900">{{ $u->name }}</td>
                                <td class="px-6 py-4 text-slate-500">{{ $u->email }}</td>
                                <td class="px-6 py-4 text-right font-bold text-emerald-600 tabular-nums">
                                    {{ number_format($u->points_claimed ?? 0) }} pts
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
