@extends('layouts.app')
@section('title', 'Rewards Catalog')
@section('content')
@php $balance = auth()->user()->balance(); @endphp

<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Rewards Catalog</h1>
            <p class="mt-1 text-sm text-slate-500">Redeem your earned points for curated items and perks.</p>
        </div>
        <div class="flex items-center gap-3 rounded-2xl border border-amber-200 bg-amber-50/80 px-4 py-2.5">
            <svg class="h-5 w-5 text-amber-500" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z"/>
            </svg>
            <div>
                <div class="text-[11px] font-semibold uppercase tracking-wider text-amber-700">Your Balance</div>
                <div class="text-base font-extrabold text-amber-900 tabular-nums">{{ number_format($balance) }} pts</div>
            </div>
        </div>
    </div>

    @if($rewards->isEmpty())
        <div class="card-surface px-6 py-16 text-center">
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 12v10H4V12"/><path d="M2 7h20v5H2z"/><path d="M12 22V7"/></svg>
            </div>
            <h2 class="mt-3 text-base font-bold text-slate-900">No rewards available yet</h2>
            <p class="mt-1 text-sm text-slate-500">Check back soon — new rewards are added regularly.</p>
        </div>
    @else
        {{-- Search & Filter Bar --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="relative flex-1 max-w-sm">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                </svg>
                <input type="search"
                       placeholder="Search rewards..."
                       data-filter-input
                       data-filter-target="[data-reward-card]"
                       data-filter-empty="#rewards-empty-filter"
                       class="input-field pl-10">
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="button" data-status-filter="all" class="is-active rounded-xl border border-slate-900 bg-slate-900 px-3.5 py-2 text-xs font-semibold text-white transition cursor-pointer">
                    All
                </button>
                <button type="button" data-status-filter="affordable" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50 cursor-pointer">
                    Ready to Redeem
                </button>
                <button type="button" data-status-filter="out" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50 cursor-pointer">
                    Out of Stock
                </button>
            </div>
        </div>

        {{-- Rewards Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($rewards as $reward)
                @php
                    $canRedeem = $balance >= $reward->points_cost && $reward->stock > 0;
                    $progress  = $reward->points_cost > 0 ? min(100, (int) round(($balance / $reward->points_cost) * 100)) : 100;
                    $filterStatus = $reward->stock <= 0 ? 'out' : ($canRedeem ? 'affordable' : 'locked');
                @endphp
                <div data-reward-card
                     data-filter-text="{{ $reward->name }} {{ $reward->description ?? '' }} {{ $reward->category ?? '' }}"
                     data-filter-status="{{ $filterStatus }}"
                     class="card-surface flex flex-col justify-between p-6 transition hover:shadow-md hover:border-slate-300/80">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $canRedeem ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-100 text-slate-500' }}">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20 12v10H4V12"/><path d="M2 7h20v5H2z"/><path d="M12 22V7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/>
                                </svg>
                            </div>
                            @if($reward->stock > 0)
                                <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-600/15 tabular-nums">
                                    {{ $reward->stock }} in stock
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-rose-50 px-2.5 py-0.5 text-xs font-semibold text-rose-700 ring-1 ring-rose-600/15">
                                    Out of stock
                                </span>
                            @endif
                        </div>

                        <h2 class="mt-4 text-lg font-bold text-slate-900">{{ $reward->name }}</h2>
                        @if(!empty($reward->description))
                            <p class="mt-1 text-sm text-slate-500 line-clamp-2">{{ $reward->description }}</p>
                        @endif

                        <div class="mt-4 flex items-baseline justify-between">
                            <span class="text-2xl font-extrabold text-slate-900 tabular-nums">{{ number_format($reward->points_cost) }}</span>
                            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">points required</span>
                        </div>

                        {{-- Progress Bar --}}
                        <div class="mt-3">
                            <div class="h-2 w-full overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full transition-all {{ $canRedeem ? 'bg-emerald-500' : 'bg-amber-400' }}"
                                     style="width: {{ $progress }}%"></div>
                            </div>
                            <div class="mt-1.5 flex justify-between text-[11px] font-medium text-slate-500 tabular-nums">
                                <span>{{ $progress }}% of goal</span>
                                @if($balance < $reward->points_cost)
                                    <span>{{ number_format($reward->points_cost - $balance) }} pts needed</span>
                                @else
                                    <span class="text-emerald-600 font-semibold">Unlocked</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <form method="POST"
                          action="{{ route('redeem.store', $reward) }}"
                          class="mt-6"
                          @if($canRedeem)
                          data-confirm="Redeem '{{ $reward->name }}' for {{ number_format($reward->points_cost) }} points?"
                          data-confirm-title="Confirm Redemption"
                          data-confirm-label="Redeem Now"
                          data-confirm-tone="primary"
                          @endif>
                        @csrf
                        <button type="submit"
                                class="{{ $canRedeem ? 'btn-primary' : 'btn-secondary' }} w-full cursor-pointer"
                                {{ !$canRedeem ? 'disabled' : '' }}>
                            @if($reward->stock <= 0)
                                Out of Stock
                            @elseif($balance < $reward->points_cost)
                                Need {{ number_format($reward->points_cost - $balance) }} more pts
                            @else
                                Redeem Reward
                            @endif
                        </button>
                    </form>
                </div>
            @endforeach
        </div>

        <div id="rewards-empty-filter" class="hidden card-surface px-6 py-12 text-center">
            <p class="text-sm font-semibold text-slate-700">No rewards match your filter.</p>
            <p class="mt-1 text-xs text-slate-500">Try clearing your search or selecting "All".</p>
        </div>
    @endif
</div>
@endsection
