@extends('layouts.app')
@section('title', 'My Redemptions')
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">My Redemptions</h1>
            <p class="mt-1 text-sm text-slate-500">Track the fulfillment status of every reward you have redeemed.</p>
        </div>
        <a href="{{ route('rewards.index') }}" class="btn-primary">
            Browse Rewards
        </a>
    </div>

    <div class="card-surface overflow-hidden">
        @if($redemptions->isEmpty())
            <div class="px-6 py-14 text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/></svg>
                </div>
                <h2 class="mt-3 text-sm font-bold text-slate-900">No redemptions yet</h2>
                <p class="mt-1 text-sm text-slate-500">Once you redeem a reward, it will appear here with its status.</p>
                <a href="{{ route('rewards.index') }}" class="btn-primary mt-5">Explore Rewards</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/80 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3.5">Reward</th>
                            <th class="px-6 py-3.5">Points Cost</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Redeemed On</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach($redemptions as $r)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-6 py-4 font-semibold text-slate-900">
                                    {{ $r->reward->name ?? 'Deleted Reward' }}
                                </td>
                                <td class="px-6 py-4 text-slate-600 tabular-nums">
                                    {{ isset($r->reward) ? number_format($r->reward->points_cost) . ' pts' : '—' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($r->status === 'pending')
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 ring-1 ring-amber-600/20">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            Pending Fulfillment
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-600/20">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                                            Fulfilled
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-slate-500 tabular-nums">
                                    {{ $r->created_at->format('d M Y, H:i') }}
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
