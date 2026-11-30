@extends('layouts.app')
@section('title', 'Batch Management')
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Batch Management</h1>
            <p class="mt-1 text-sm text-slate-500">Monitor generated code batches, claim progress, and void compromised runs.</p>
        </div>
        <a href="{{ route('admin.batches.create') }}" class="btn-primary">+ New Batch</a>
    </div>

    @if(!$batches->isEmpty())
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="relative flex-1 max-w-sm">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                </svg>
                <input type="search"
                       placeholder="Search batches..."
                       data-filter-input
                       data-filter-target="[data-batch-row]"
                       data-filter-empty="#batches-empty-filter"
                       class="input-field pl-10">
            </div>
            <div class="flex items-center gap-2">
                <button type="button" data-status-filter="all" class="is-active rounded-xl border border-slate-900 bg-slate-900 px-3.5 py-2 text-xs font-semibold text-white transition cursor-pointer">All</button>
                <button type="button" data-status-filter="active" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50 cursor-pointer">Active</button>
                <button type="button" data-status-filter="voided" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50 cursor-pointer">Voided</button>
            </div>
        </div>
    @endif

    <div class="card-surface overflow-hidden">
        @if($batches->isEmpty())
            <div class="px-6 py-14 text-center">
                <h2 class="text-sm font-bold text-slate-900">No batches created yet</h2>
                <p class="mt-1 text-sm text-slate-500">Create your first batch to generate HMAC-protected codes and download them as CSV.</p>
                <a href="{{ route('admin.batches.create') }}" class="btn-primary mt-5">+ Create First Batch</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/80 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3.5">Batch Name</th>
                            <th class="px-6 py-3.5">Pts / Code</th>
                            <th class="px-6 py-3.5">Claim Progress</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach($batches as $batch)
                            @php
                                $pct = $batch->total_codes > 0 ? round(($batch->claimed_codes / $batch->total_codes) * 100) : 0;
                            @endphp
                            <tr data-batch-row
                                data-filter-text="{{ $batch->name }}"
                                data-filter-status="{{ $batch->voided ? 'voided' : 'active' }}"
                                class="hover:bg-slate-50/70 transition">
                                <td class="px-6 py-4 font-semibold text-slate-900">{{ $batch->name }}</td>
                                <td class="px-6 py-4 tabular-nums">
                                    <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-700">{{ $batch->points_per_code }} pts</span>
                                </td>
                                <td class="px-6 py-4 min-w-[180px]">
                                    <div class="flex items-center justify-between text-xs text-slate-600 tabular-nums mb-1">
                                        <span>{{ $batch->claimed_codes }} / {{ $batch->total_codes }}</span>
                                        <span class="font-semibold">{{ $pct }}%</span>
                                    </div>
                                    <div class="h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                                        <div class="h-full rounded-full {{ $batch->voided ? 'bg-slate-300' : 'bg-emerald-500' }}" style="width: {{ $pct }}%"></div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($batch->voided)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700 ring-1 ring-rose-600/15">
                                            <span class="h-1.5 w-1.5 rounded-full bg-rose-600"></span>
                                            Voided
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-600/15">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                                            Active
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    @if(!$batch->voided)
                                        <form method="POST"
                                              action="{{ route('admin.batches.void', $batch) }}"
                                              class="inline"
                                              data-confirm="Voiding '{{ $batch->name }}' will immediately invalidate all unclaimed codes in this batch. This cannot be undone."
                                              data-confirm-title="Void Batch?"
                                              data-confirm-label="Void Batch">
                                            @csrf
                                            <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-600 hover:text-white cursor-pointer">
                                                Void Batch
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-400">Voided</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div id="batches-empty-filter" class="hidden px-6 py-10 text-center text-sm text-slate-500">
                No batches match your search or filter.
            </div>
        @endif
    </div>
</div>
@endsection
