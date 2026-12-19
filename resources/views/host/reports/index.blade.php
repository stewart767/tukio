@extends('layouts.host')

@section('title', 'Invited Guests Report')
@section('page-title', 'Invited Guests Report')

@section('content')
@php
    $queryParams = array_filter([
        'search' => $search ?? '',
        'status' => $status ?? '',
        'guest_type' => $guestType ?? '',
    ], fn ($v) => $v !== '');
@endphp

<div class="space-y-8 animate-fade-in max-w-7xl mx-auto">

    <!-- Top Header Bar -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-xl shadow-slate-200/30 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="space-y-1.5">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 border border-indigo-100 text-xs font-semibold text-indigo-700">
                <span>Official Event Guest Report</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black font-heading text-slate-900 tracking-tight">
                {{ $event->title ?: 'Event' }} — Invited Guests
            </h1>
            <p class="text-xs sm:text-sm text-slate-500">
                @if($event->date)
                    <strong>Date:</strong> {{ \Carbon\Carbon::parse($event->date)->format('d M Y') }}
                @endif
                @if($event->venue)
                    &bull; <strong>Venue:</strong> {{ $event->venue }}
                @endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="{{ route('host.reports.guests.print', $queryParams) }}" target="_blank" rel="noopener"
               class="modern-button modern-button-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Print Report</span>
            </a>

            <a href="{{ route('host.reports.guests.pdf', $queryParams) }}"
               class="modern-button modern-button-secondary">
                <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>Download PDF</span>
            </a>

            <a href="{{ route('host.reports.guests.csv', $queryParams) }}"
               class="modern-button modern-button-secondary">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                <span>Export CSV</span>
            </a>
        </div>
    </div>

    <!-- Real Key Metrics Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        <div class="host-stat-card p-5">
            <div class="flex items-center justify-between">
                <div class="w-11 h-11 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <span class="text-[11px] font-bold text-slate-400 uppercase">Invited</span>
            </div>
            <p class="text-3xl font-black font-heading text-slate-900 mt-3">{{ $stats['total_guests'] }}</p>
            <p class="text-xs text-slate-500 mt-1">
                {{ $stats['single_count'] }} Single &bull; {{ $stats['double_count'] }} Double
            </p>
        </div>

        <div class="host-stat-card p-5">
            <div class="flex items-center justify-between">
                <div class="w-11 h-11 rounded-2xl bg-purple-50 border border-purple-100 flex items-center justify-center text-purple-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197" />
                    </svg>
                </div>
                <span class="text-[11px] font-bold text-purple-600 uppercase bg-purple-50 px-2 py-0.5 rounded-full">Expected</span>
            </div>
            <p class="text-3xl font-black font-heading text-slate-900 mt-3">{{ $stats['total_pax'] }}</p>
            <p class="text-xs text-slate-500 mt-1">Total Expected Heads (Pax)</p>
        </div>

        <div class="host-stat-card p-5">
            <div class="flex items-center justify-between">
                <div class="w-11 h-11 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <span class="text-[11px] font-bold text-emerald-600 uppercase bg-emerald-50 px-2 py-0.5 rounded-full">Attended</span>
            </div>
            <p class="text-3xl font-black font-heading text-slate-900 mt-3">{{ $stats['attended'] }}</p>
            <p class="text-xs text-emerald-600 font-semibold mt-1">{{ $stats['attendance_rate'] }}% Check-in Rate</p>
        </div>

        <div class="host-stat-card p-5">
            <div class="flex items-center justify-between">
                <div class="w-11 h-11 rounded-2xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <span class="text-[11px] font-bold text-amber-600 uppercase bg-amber-50 px-2 py-0.5 rounded-full">Pending</span>
            </div>
            <p class="text-3xl font-black font-heading text-slate-900 mt-3">{{ $stats['pending'] }}</p>
            <p class="text-xs text-slate-500 mt-1">{{ $stats['declined'] }} Declined &bull; {{ $stats['invitations_sent'] }} Cards Issued</p>
        </div>
    </div>

    <!-- Filter Controls -->
    <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/90 shadow-xl shadow-slate-200/30">
        <form method="GET" action="{{ route('host.reports.index') }}" class="flex flex-col sm:flex-row flex-wrap items-center gap-3">
            <div class="relative flex-1 min-w-[220px] w-full sm:w-auto">
                <input type="text" name="search" value="{{ $search ?? '' }}"
                       placeholder="Search guest name, phone, card no., table..."
                       class="modern-input pl-10">
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

            <select name="guest_type" class="modern-select w-full sm:w-40" onchange="this.form.submit()">
                <option value="" {{ ($guestType ?? '') === '' ? 'selected' : '' }}>All Pass Types</option>
                <option value="single" {{ ($guestType ?? '') === 'single' ? 'selected' : '' }}>Single</option>
                <option value="double" {{ ($guestType ?? '') === 'double' ? 'selected' : '' }}>Double</option>
            </select>

            <select name="status" class="modern-select w-full sm:w-44" onchange="this.form.submit()">
                <option value="" {{ ($status ?? '') === '' ? 'selected' : '' }}>All Statuses</option>
                <option value="attended" {{ in_array($status ?? '', ['attended', 'confirmed'], true) ? 'selected' : '' }}>Attended / Confirmed</option>
                <option value="pending" {{ ($status ?? '') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="declined" {{ ($status ?? '') === 'declined' ? 'selected' : '' }}>Declined</option>
            </select>

            <button type="submit" class="modern-button modern-button-primary w-full sm:w-auto">Filter</button>

            @if(($search ?? '') !== '' || ($status ?? '') !== '' || ($guestType ?? '') !== '')
                <a href="{{ route('host.reports.index') }}" class="modern-button modern-button-ghost w-full sm:w-auto">Reset</a>
            @endif
        </form>
    </div>

    <!-- Invited Guests Report Table -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xl shadow-slate-200/30 overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h3 class="text-lg font-bold font-heading text-slate-900">Invited Guests List</h3>
                <p class="text-xs text-slate-500">Print or export buttons above will include all {{ $guests->total() }} matching guest(s).</p>
            </div>
            <span class="text-xs font-semibold text-slate-400">
                Showing {{ $guests->count() }} of {{ $guests->total() }} guests
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th class="px-5 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">#</th>
                        <th class="px-5 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Guest Name</th>
                        <th class="px-5 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Phone</th>
                        <th class="px-5 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Card No.</th>
                        <th class="px-5 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Pass / Pax</th>
                        <th class="px-5 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Table</th>
                        <th class="px-5 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($guests as $index => $guest)
                        @php
                            $rowNo = ($guests->currentPage() - 1) * $guests->perPage() + $index + 1;
                            $pax = max(1, (int) ($guest->pax ?: ($guest->guest_type === 'double' ? 2 : 1)));
                            $isAttended = $guest->attended || in_array(strtolower((string) $guest->status), ['attended', 'confirmed'], true);
                            $isDeclined = strtolower((string) $guest->status) === 'declined';
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-5 py-3.5 whitespace-nowrap text-xs font-semibold text-slate-400">{{ $rowNo }}</td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-sm font-bold text-slate-900">{{ $guest->full_name }}</td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-xs font-mono text-slate-600">{{ $guest->phone }}</td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg bg-indigo-50 border border-indigo-100 font-mono text-xs font-bold text-indigo-700">
                                    {{ $guest->invitation_code ?: ($guest->pin_code ?: 'N/A') }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold
                                    {{ ($guest->guest_type ?? 'single') === 'double' ? 'bg-purple-50 text-purple-700 border border-purple-200/60' : 'bg-slate-100 text-slate-700 border border-slate-200' }}">
                                    {{ strtoupper($guest->guest_type ?? 'single') }} ({{ $pax }})
                                </span>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-xs text-slate-600 font-medium">{{ $guest->table_number ?: '—' }}</td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                @if($isAttended)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Attended</span>
                                @elseif($isDeclined)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">Declined</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">Pending</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-14 text-center text-sm text-slate-500">
                                No invited guests found for the selected filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($guests, 'hasPages') && $guests->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                {{ $guests->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
