@extends('layouts.host')

@section('title', 'Invitation Management')
@section('page-title', 'Digital Invitations')

@section('content')
<div class="space-y-8 animate-fade-in">
    
    <!-- Header Banner -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-xl shadow-slate-200/30 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-1.5">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-100 text-xs font-semibold text-emerald-700">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>WhatsApp Gateway Active</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black font-heading text-slate-900 tracking-tight">Digital Invitations &amp; Cards</h1>
            <p class="text-xs sm:text-sm text-slate-500">Dispatch customized event invitation cards with QR codes directly to guests' WhatsApp.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            @if(($allInvitationsForWhatsapp ?? collect())->count() > 0)
                <button type="button" onclick="openWhatsAppBulkModal()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-lg shadow-emerald-600/25 transition-all">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.23-.382a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                    </svg>
                    <span>Send All to WhatsApp (0662199071)</span>
                </button>
            @endif
            <button type="button" onclick="testWhatsAppConnection()" class="modern-button modern-button-secondary" title="Test Gateway">
                <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.23-.382a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                </svg>
                <span>Test WhatsApp</span>
            </button>
            <a href="{{ route('host.invitations.create') }}" class="modern-button modern-button-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                </svg>
                <span>Send Invitations</span>
            </a>
        </div>
    </div>

    <!-- Dispatch Statistics Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        
        <div class="host-stat-card p-5">
            <div class="flex items-center justify-between">
                <div class="w-11 h-11 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                </div>
                <span class="text-[11px] font-bold text-slate-400 uppercase">Dispatched</span>
            </div>
            <p class="text-2xl sm:text-3xl font-black font-heading text-slate-900 mt-3">{{ $stats['total_sent'] }}</p>
            <p class="text-xs text-slate-500 mt-0.5">Total sent</p>
        </div>

        <div class="host-stat-card p-5">
            <div class="flex items-center justify-between">
                <div class="w-11 h-11 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <span class="text-[11px] font-bold text-emerald-600 uppercase bg-emerald-50 px-2 py-0.5 rounded-full">Delivered</span>
            </div>
            <p class="text-2xl sm:text-3xl font-black font-heading text-slate-900 mt-3">{{ $stats['delivered'] }}</p>
            <p class="text-xs text-slate-500 mt-0.5">Received on device</p>
        </div>

        <div class="host-stat-card p-5">
            <div class="flex items-center justify-between">
                <div class="w-11 h-11 rounded-2xl bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </div>
                <span class="text-[11px] font-bold text-blue-600 uppercase bg-blue-50 px-2 py-0.5 rounded-full">Opened</span>
            </div>
            <p class="text-2xl sm:text-3xl font-black font-heading text-slate-900 mt-3">{{ $stats['opened'] }}</p>
            <p class="text-xs text-slate-500 mt-0.5">Card viewed by guest</p>
        </div>

        <div class="host-stat-card p-5">
            <div class="flex items-center justify-between">
                <div class="w-11 h-11 rounded-2xl bg-rose-50 border border-rose-100 flex items-center justify-center text-rose-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <span class="text-[11px] font-bold text-rose-600 uppercase bg-rose-50 px-2 py-0.5 rounded-full">Failed</span>
            </div>
            <p class="text-2xl sm:text-3xl font-black font-heading text-slate-900 mt-3">{{ $stats['failed'] }}</p>
            <p class="text-xs text-slate-500 mt-0.5">Undelivered attempts</p>
        </div>

    </div>

    <!-- Search & Filter Controls -->
    <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/90 shadow-xl shadow-slate-200/30">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            
            <form id="invitationSearchForm" method="GET" action="{{ route('host.invitations.index') }}" class="flex flex-1 flex-col sm:flex-row items-center gap-3">
                <div class="relative w-full sm:w-80">
                    <input type="text" id="invitationSearchInput" name="search" value="{{ $search ?? request('search') }}"
                           placeholder="Search by recipient, phone, code..." autocomplete="off"
                           class="modern-input pl-10 pr-9" oninput="scheduleInvitationSearch()">
                    <svg id="invitationSearchIcon" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <svg id="invitationSearchSpinner" class="hidden animate-spin absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                    <button type="button" id="invitationSearchClear" onclick="clearInvitationSearch()"
                            class="{{ ($search ?? request('search')) ? '' : 'hidden' }} absolute right-2.5 top-1/2 -translate-y-1/2 p-1 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors"
                            title="Clear search">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <select id="invitationStatusFilter" name="status" class="modern-select w-full sm:w-44" onchange="fetchFilteredInvitations(1)">
                    <option value="" {{ ($status ?? request('status')) === '' ? 'selected' : '' }}>All Statuses</option>
                    <option value="sent" {{ ($status ?? request('status')) === 'sent' ? 'selected' : '' }}>Sent</option>
                    <option value="delivered" {{ ($status ?? request('status')) === 'delivered' ? 'selected' : '' }}>Delivered</option>
                    <option value="opened" {{ ($status ?? request('status')) === 'opened' ? 'selected' : '' }}>Opened</option>
                    <option value="failed" {{ ($status ?? request('status')) === 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
            </form>

            <div class="flex items-center gap-3 shrink-0">
                <a href="{{ route('host.invitations.create') }}" class="modern-button modern-button-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                    <span>Dispatch to More Guests</span>
                </a>
            </div>

        </div>
    </div>

    <!-- Invitations Table -->
    <div id="invitationsTableContainer" class="bg-white rounded-3xl border border-slate-200/90 shadow-xl shadow-slate-200/30 overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-lg font-bold font-heading text-slate-900">Dispatch Log &amp; History</h3>
            <span class="text-xs font-semibold text-slate-400">
                @if(($search ?? '') !== '' || ($status ?? '') !== '')
                    Showing {{ $invitations->count() }} of {{ $invitations->total() }} matching ({{ $stats['total_sent'] }} Total)
                @else
                    Showing {{ $invitations->count() }} of {{ $stats['total_sent'] }} Total Dispatches
                @endif
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100" id="invitationsTable">
                <thead class="bg-slate-50/75">
                    <tr>
                        <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Recipient Guest</th>
                        <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Channel</th>
                        <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Delivery Status</th>
                        <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Sent Time</th>
                        <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Delivered Time</th>
                        <th class="px-6 py-3.5 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($invitations as $invitation)
                        <tr class="hover:bg-slate-50/60 transition-colors invitation-row" data-status="{{ strtolower($invitation->status ?? 'sent') }}">
                            
                            <!-- Guest -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-emerald-50 to-teal-50 border border-emerald-100 flex items-center justify-center text-emerald-700 font-bold text-xs shrink-0">
                                        {{ strtoupper(substr($invitation->guest->full_name ?? 'G', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-slate-900 invitation-guest">{{ $invitation->guest->full_name ?? 'Unknown Guest' }}</div>
                                        <div class="text-[11px] text-slate-400 font-mono invitation-phone">{{ $invitation->guest->phone ?? '' }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- Channel -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold
                                    @if($invitation->type === 'whatsapp') bg-emerald-50 text-emerald-700 border border-emerald-200/60
                                    @else bg-blue-50 text-blue-700 border border-blue-200/60
                                    @endif">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                    <span>{{ ucfirst($invitation->type) }}</span>
                                </span>
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold
                                    @if($invitation->status === 'delivered') bg-emerald-50 text-emerald-700 border border-emerald-200
                                    @elseif($invitation->status === 'opened') bg-blue-50 text-blue-700 border border-blue-200
                                    @elseif($invitation->status === 'failed') bg-rose-50 text-rose-700 border border-rose-200
                                    @else bg-amber-50 text-amber-700 border border-amber-200
                                    @endif">
                                    {{ ucfirst($invitation->status) }}
                                </span>
                            </td>

                            <!-- Sent Time -->
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-slate-600 font-medium">
                                {{ $invitation->sent_at ? $invitation->sent_at->format('M d, Y H:i') : '—' }}
                            </td>

                            <!-- Delivered Time -->
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-slate-600 font-medium">
                                {{ $invitation->delivered_at ? $invitation->delivered_at->format('M d, Y H:i') : '—' }}
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 whitespace-nowrap text-right text-xs font-medium">
                                <div class="inline-flex items-center gap-2">
                                    @php
                                        $rowPhone = preg_replace('/[^0-9]/', '', (string) ($invitation->guest->phone ?? ''));
                                        if (str_starts_with($rowPhone, '0')) {
                                            $rowPhone = '255' . substr($rowPhone, 1);
                                        }
                                        $rowPassType = (strtolower((string) ($invitation->guest->guest_type ?? 'single')) === 'double' || ((int) ($invitation->guest->pax ?? 1)) > 1) ? 'DOUBLE' : 'SINGLE';
                                        $rowCouple = ($event->title ?? 'Harusi Yetu');
                                        $rowCardUrl = $invitation->slug ? route('invitation.show', ['slug' => $invitation->slug]) : url('/');
                                        $rowMsg = "Habari *" . ($invitation->guest->full_name ?? 'Mgeni') . "*!\n\nKaribu sana! Unaalikwa rasmi kushiriki nasi katika sherehe ya harusi ya *{$rowCouple}*.\n\n*Aina ya Kadi:* {$rowPassType}\n\nBonyeza kiungo hiki kufungua na kupakua (download) kadi yako rasmi ya mwaliko yenye QR Code:\n{$rowCardUrl}\n\nKaribu sana!";
                                        $rowWaUrl = 'https://wa.me/' . $rowPhone . '?text=' . rawurlencode($rowMsg);
                                    @endphp
                                    @if(!empty($rowPhone))
                                        <a href="{{ $rowWaUrl }}"
                                           target="_blank"
                                           rel="noopener"
                                           class="p-1.5 rounded-lg text-emerald-600 hover:bg-emerald-50 transition-colors"
                                           title="Send Invitation Link on WhatsApp">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.23-.382a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                            </svg>
                                        </a>
                                    @endif
                                    <a href="{{ route('host.invitations.download', $invitation) }}" class="p-1.5 rounded-lg text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 transition-colors" title="Download Card Image">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('host.invitations.preview', $invitation) }}" target="_blank" class="p-1.5 rounded-lg text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 transition-colors" title="Preview Digital Web Card">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                    @if($invitation->status === 'failed')
                                        <form method="POST" action="{{ route('host.invitations.resend', $invitation) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="p-1.5 rounded-lg text-emerald-600 hover:bg-emerald-50 transition-colors" title="Resend via WhatsApp">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                    <button type="button" onclick="confirmDelete({{ $invitation->id }}, '{{ $invitation->guest->full_name ?? 'Guest' }}', '{{ route('host.invitations.destroy', $invitation) }}')" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors" title="Delete Log">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="max-w-sm mx-auto flex flex-col items-center">
                                    @if(($search ?? '') !== '' || ($status ?? '') !== '')
                                        <div class="w-16 h-16 rounded-3xl bg-slate-100 text-slate-400 flex items-center justify-center mb-4">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                            </svg>
                                        </div>
                                        <h3 class="text-base font-bold text-slate-900 mb-1">No Matching Invitations Found</h3>
                                        <p class="text-xs text-slate-500 mb-5">No invited guest matched "{{ $search ?: $status }}". Try another name, phone number, or code.</p>
                                        <button type="button" onclick="clearInvitationSearch()" class="modern-button modern-button-secondary">
                                            <span>Clear Search</span>
                                        </button>
                                    @else
                                        <div class="w-16 h-16 rounded-3xl bg-indigo-50 text-indigo-500 flex items-center justify-center mb-4">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.902l-5.4 2.7a2.25 2.25 0 01-2.13 0l-5.4-2.7a2.25 2.25 0 01-1.07-1.902V6.75m19.5 0H4.5" />
                                            </svg>
                                        </div>
                                        <h3 class="text-base font-bold text-slate-900 mb-1">No Invitations Sent Yet</h3>
                                        <p class="text-xs text-slate-500 mb-6">Dispatch your first batch of digital WhatsApp cards with custom QR codes.</p>
                                        <a href="{{ route('host.invitations.create') }}" class="modern-button modern-button-primary">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                            </svg>
                                            <span>Dispatch First Invitations</span>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($invitations, 'hasPages') && $invitations->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                {{ $invitations->links() }}
            </div>
        @endif
    </div>

</div>

<!-- WhatsApp Bulk Dispatch Modal (0662199071 / +255662199071) -->
<div id="whatsappBulkModal" class="fixed inset-0 bg-slate-900/65 backdrop-blur-sm overflow-y-auto h-full w-full hidden z-50 flex items-center justify-center p-4">
    <div class="relative max-w-2xl w-full bg-white rounded-3xl shadow-2xl border border-slate-200 overflow-hidden">
        <!-- Header -->
        <div class="px-6 py-5 bg-gradient-to-r from-emerald-600 to-teal-600 text-white flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-widest text-emerald-100">WhatsApp Dispatch Queue</span>
                <h3 class="text-lg font-extrabold font-heading">Send All Invitations via WhatsApp</h3>
                <p class="text-xs text-emerald-100 mt-0.5">Sender Number: <strong class="text-white font-mono">0662199071 (+{{ $whatsappSenderPhone ?? '255662199071' }})</strong></p>
            </div>
            <button type="button" onclick="closeWhatsAppBulkModal()" class="p-2 rounded-xl bg-white/15 hover:bg-white/25 text-white transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="p-6 space-y-5">
            @if(!empty($whatsappApiReady))
                <!-- Automatic API Bulk Send -->
                <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-extrabold text-emerald-900">WhatsApp Cloud / Beem API Connected</p>
                        <p class="text-[11px] text-emerald-700">Automatically send all {{ ($allInvitationsForWhatsapp ?? collect())->count() }} invitations in one click from 0662199071.</p>
                    </div>
                    <form action="{{ route('host.invitations.send-all-whatsapp') }}" method="POST" onsubmit="return confirm('Send all invitations automatically via WhatsApp API (0662199071)?')">
                        @csrf
                        <button type="submit" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm whitespace-nowrap">
                            Auto-Send All via API
                        </button>
                    </form>
                </div>
            @else
                <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-3.5 text-[11px] text-emerald-900 leading-relaxed">
                    <strong>WhatsApp Direct Link Dispatch:</strong> Make sure WhatsApp Web / Desktop is logged in with <strong>0662199071</strong>. Click <strong>"Send Next Guest"</strong> to open each guest's WhatsApp chat with their personalized welcoming message and direct card download link.
                </div>
            @endif

            <!-- Progress & Quick Next Button -->
            <div class="flex flex-wrap items-center justify-between gap-3 bg-slate-50 border border-slate-200 rounded-2xl p-4">
                <div>
                    <p class="text-xs font-bold text-slate-800" id="waQueueProgress">0 of {{ ($allInvitationsForWhatsapp ?? collect())->count() }} sent in this session</p>
                    <p class="text-[11px] text-slate-500">Opens WhatsApp directly to each guest with their welcoming message and card download link.</p>
                </div>
                <button type="button" id="btnWaSendNext" onclick="sendNextWhatsAppGuest()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition-colors shrink-0">
                    <span>Send Next Guest &rarr;</span>
                </button>
            </div>

            <!-- Quick Search inside WhatsApp Queue -->
            <div class="relative">
                <input type="text" id="waQueueSearchInput" placeholder="Search guest in WhatsApp queue by name or phone..."
                       oninput="filterWhatsAppQueue()"
                       class="modern-input pl-10 text-xs">
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

            <!-- Guest List Queue -->
            <div class="max-h-72 overflow-y-auto divide-y divide-slate-100 border border-slate-200 rounded-2xl" id="waQueueList">
                @foreach(($allInvitationsForWhatsapp ?? collect()) as $idx => $item)
                    <div class="px-4 py-3 flex items-center justify-between gap-3 hover:bg-slate-50 transition-colors wa-queue-item"
                         data-index="{{ $idx }}"
                         data-sent="0"
                         data-guest="{{ strtolower($item['guest_name']) }}"
                         data-phone="{{ $item['phone'] }}"
                         data-url="{{ $item['wa_url'] }}">
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-900 truncate">{{ $idx + 1 }}. {{ $item['guest_name'] }} <span class="ml-1 px-1.5 py-0.5 rounded bg-slate-900 text-amber-300 text-[9px] font-black">{{ $item['pass_type'] }}</span></p>
                            <p class="text-[11px] text-slate-500 font-mono">+{{ $item['phone'] }}</p>
                        </div>
                        <button type="button" onclick="sendWhatsAppQueueItem({{ $idx }})" class="wa-item-btn px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold shadow-sm transition-colors shrink-0">
                            Send on WhatsApp
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div id="deleteModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm overflow-y-auto h-full w-full hidden z-50 flex items-center justify-center p-4">
    <div class="relative max-w-md w-full bg-white rounded-3xl p-6 sm:p-8 shadow-2xl border border-slate-200 text-center">
        <div class="w-14 h-14 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mx-auto mb-4">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
        </div>
        <h3 class="text-lg font-bold font-heading text-slate-900 mb-2">Delete Invitation Record</h3>
        <p class="text-xs text-slate-500 mb-6">
            Are you sure you want to delete the dispatch log for <strong id="guestName" class="text-slate-800"></strong>? This record will be permanently removed.
        </p>
        <form id="deleteForm" method="POST" class="flex items-center justify-center gap-3">
            @csrf
            @method('DELETE')
            <button id="deleteCancel" type="button" class="modern-button modern-button-ghost">
                Cancel
            </button>
            <button type="submit" class="modern-button modern-button-danger">
                Delete Log
            </button>
        </form>
    </div>
</div>

<script>
let invitationSearchTimer = null;
let invitationSearchController = null;

function scheduleInvitationSearch() {
    const input = document.getElementById('invitationSearchInput');
    const clearBtn = document.getElementById('invitationSearchClear');
    if (clearBtn && input) {
        clearBtn.classList.toggle('hidden', input.value.trim() === '');
    }

    clearTimeout(invitationSearchTimer);
    invitationSearchTimer = setTimeout(() => {
        fetchFilteredInvitations(1);
    }, 220);
}

function clearInvitationSearch() {
    const input = document.getElementById('invitationSearchInput');
    const statusSelect = document.getElementById('invitationStatusFilter');
    const clearBtn = document.getElementById('invitationSearchClear');
    if (input) input.value = '';
    if (statusSelect) statusSelect.value = '';
    if (clearBtn) clearBtn.classList.add('hidden');
    fetchFilteredInvitations(1);
    if (input) input.focus();
}

function setInvitationSearchLoading(isLoading) {
    const icon = document.getElementById('invitationSearchIcon');
    const spinner = document.getElementById('invitationSearchSpinner');
    if (icon) icon.classList.toggle('hidden', isLoading);
    if (spinner) spinner.classList.toggle('hidden', !isLoading);
}

function fetchFilteredInvitations(page = 1) {
    const searchVal = (document.getElementById('invitationSearchInput')?.value || '').trim();
    const statusVal = (document.getElementById('invitationStatusFilter')?.value || '').trim();

    const url = new URL('{{ route("host.invitations.index") }}', window.location.origin);
    if (searchVal) url.searchParams.set('search', searchVal);
    if (statusVal) url.searchParams.set('status', statusVal);
    if (page > 1) url.searchParams.set('page', page);

    if (invitationSearchController) {
        invitationSearchController.abort();
    }
    invitationSearchController = new AbortController();
    setInvitationSearchLoading(true);

    fetch(url.toString(), {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'text/html',
        },
        signal: invitationSearchController.signal,
    })
    .then(response => {
        if (!response.ok) throw new Error('Invitation search request failed');
        return response.text();
    })
    .then(html => {
        const doc = new DOMParser().parseFromString(html, 'text/html');
        const nextContainer = doc.getElementById('invitationsTableContainer');
        const currentContainer = document.getElementById('invitationsTableContainer');
        if (nextContainer && currentContainer) {
            currentContainer.innerHTML = nextContainer.innerHTML;
        }
        window.history.replaceState({}, '', url.toString());
    })
    .catch(err => {
        if (err.name !== 'AbortError') {
            console.error('Invitation search error:', err);
        }
    })
    .finally(() => {
        setInvitationSearchLoading(false);
    });
}

function filterWhatsAppQueue() {
    const q = (document.getElementById('waQueueSearchInput')?.value || '').trim().toLowerCase();
    document.querySelectorAll('.wa-queue-item').forEach(item => {
        const guest = (item.getAttribute('data-guest') || '').toLowerCase();
        const phone = (item.getAttribute('data-phone') || '').toLowerCase();
        const match = !q || guest.includes(q) || phone.includes(q);
        item.style.display = match ? '' : 'none';
    });
}

function confirmDelete(invitationId, guestName, deleteUrl) {
    const modal = document.getElementById('deleteModal');
    const form = document.getElementById('deleteForm');
    const nameSpan = document.getElementById('guestName');
    
    if (nameSpan) nameSpan.textContent = guestName;
    if (form) form.action = deleteUrl;
    if (modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
}

function hideDeleteModal() {
    const modal = document.getElementById('deleteModal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const invForm = document.getElementById('invitationSearchForm');
    if (invForm) {
        invForm.addEventListener('submit', function(e) {
            e.preventDefault();
            clearTimeout(invitationSearchTimer);
            fetchFilteredInvitations(1);
        });
    }
    const modal = document.getElementById('deleteModal');
    const cancelBtn = document.getElementById('deleteCancel');
    if (cancelBtn) cancelBtn.addEventListener('click', hideDeleteModal);
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) hideDeleteModal();
        });
    }
});

function openWhatsAppBulkModal() {
    const modal = document.getElementById('whatsappBulkModal');
    if (modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
}

function closeWhatsAppBulkModal() {
    const modal = document.getElementById('whatsappBulkModal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
}

function sendWhatsAppQueueItem(index) {
    const item = document.querySelector(`.wa-queue-item[data-index="${index}"]`);
    if (!item) return;
    const url = item.getAttribute('data-url');
    if (url) {
        window.open(url, '_blank', 'noopener');
    }
    item.setAttribute('data-sent', '1');
    const btn = item.querySelector('.wa-item-btn');
    if (btn) {
        btn.textContent = 'Sent ✓';
        btn.classList.remove('bg-emerald-600', 'hover:bg-emerald-700');
        btn.classList.add('bg-slate-800', 'text-emerald-300');
    }
    updateWaQueueProgress();
}

function sendNextWhatsAppGuest() {
    const nextItem = document.querySelector('.wa-queue-item[data-sent="0"]');
    if (!nextItem) {
        alert('All guests in this list have been opened for WhatsApp dispatch!');
        return;
    }
    const idx = parseInt(nextItem.getAttribute('data-index'), 10);
    nextItem.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    sendWhatsAppQueueItem(idx);
}

function updateWaQueueProgress() {
    const total = document.querySelectorAll('.wa-queue-item').length;
    const sent = document.querySelectorAll('.wa-queue-item[data-sent="1"]').length;
    const progressEl = document.getElementById('waQueueProgress');
    if (progressEl) {
        progressEl.textContent = `${sent} of ${total} sent in this session`;
    }
}

function testWhatsAppConnection() {
    fetch('{{ route("host.whatsapp.test") }}', {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
        },
    })
    .then(response => response.json())
    .then(data => {
        alert(data.message || 'WhatsApp Gateway status check completed!');
    })
    .catch(error => {
        alert('Could not connect to WhatsApp gateway. Please check host settings.');
    });
}
</script>
@endsection
