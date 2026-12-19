<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invited Guests Report - {{ $event->title ?: 'Event' }}</title>
    <style>
        @page { margin: 14mm; }
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 11px;
            color: #0f172a;
            margin: 0;
        }
        .header-table {
            width: 100%;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            margin: 0 0 4px 0;
        }
        .subtitle {
            font-size: 10.5px;
            color: #475569;
            margin: 0;
        }
        .summary-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 6px 0;
            margin: 0 -6px 14px -6px;
        }
        .summary-cell {
            width: 25%;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            padding: 8px 10px;
            vertical-align: top;
        }
        .summary-label {
            font-size: 8.5px;
            font-weight: bold;
            text-transform: uppercase;
            color: #64748b;
        }
        .summary-val {
            font-size: 16px;
            font-weight: bold;
            color: #0f172a;
            margin-top: 2px;
        }
        .summary-sub {
            font-size: 9px;
            color: #64748b;
        }
        table.guests {
            width: 100%;
            border-collapse: collapse;
        }
        table.guests th {
            background: #f1f5f9;
            color: #334155;
            font-size: 9px;
            text-transform: uppercase;
            padding: 7px 6px;
            border-top: 1px solid #cbd5e1;
            border-bottom: 1px solid #cbd5e1;
            text-align: left;
        }
        table.guests td {
            padding: 6px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 10px;
            vertical-align: middle;
        }
        .badge {
            display: inline-block;
            padding: 2px 5px;
            border-radius: 3px;
            font-size: 8.5px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .badge-single { background: #f1f5f9; color: #334155; }
        .badge-double { background: #f3e8ff; color: #6b21a8; }
        .badge-attended { background: #dcfce7; color: #166534; }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-declined { background: #fee2e2; color: #991b1b; }
        .box {
            display: inline-block;
            width: 12px;
            height: 12px;
            border: 1px solid #64748b;
            text-align: center;
            line-height: 12px;
            font-size: 9px;
        }
        .footer {
            margin-top: 14px;
            padding-top: 8px;
            border-top: 1px solid #cbd5e1;
            font-size: 9.5px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td style="vertical-align: top;">
                <div class="title">{{ $event->title ?: 'Event' }} — Invited Guests Report</div>
                <p class="subtitle">
                    @if($event->date)
                        Date: {{ \Carbon\Carbon::parse($event->date)->format('d M Y') }}
                    @endif
                    @if($event->venue)
                        | Venue: {{ $event->venue }}
                    @endif
                </p>
            </td>
            <td style="text-align: right; vertical-align: top; font-size: 9.5px; color: #64748b;">
                <div><strong>Generated:</strong> {{ now()->format('d M Y, H:i') }}</div>
                <div><strong>Listed:</strong> {{ $guests->count() }} Guests ({{ $filteredPax }} Pax)</div>
            </td>
        </tr>
    </table>

    <table class="summary-table">
        <tr>
            <td class="summary-cell">
                <div class="summary-label">Total Invited</div>
                <div class="summary-val">{{ $stats['total_guests'] }}</div>
                <div class="summary-sub">{{ $stats['single_count'] }} Single / {{ $stats['double_count'] }} Double</div>
            </td>
            <td class="summary-cell">
                <div class="summary-label">Expected Heads</div>
                <div class="summary-val">{{ $stats['total_pax'] }}</div>
                <div class="summary-sub">Total Pax</div>
            </td>
            <td class="summary-cell">
                <div class="summary-label">Attended</div>
                <div class="summary-val">{{ $stats['attended'] }}</div>
                <div class="summary-sub">{{ $stats['attendance_rate'] }}% Checked-In</div>
            </td>
            <td class="summary-cell">
                <div class="summary-label">Pending / Declined</div>
                <div class="summary-val">{{ $stats['pending'] }} / {{ $stats['declined'] }}</div>
                <div class="summary-sub">Awaiting / Declined</div>
            </td>
        </tr>
    </table>

    <table class="guests">
        <thead>
            <tr>
                <th style="width: 26px;">#</th>
                <th>Guest Name</th>
                <th>Phone</th>
                <th>Card No.</th>
                <th>Pass / Pax</th>
                <th>Table</th>
                <th>Status</th>
                <th style="width: 38px; text-align: center;">Check</th>
            </tr>
        </thead>
        <tbody>
            @forelse($guests as $idx => $guest)
                @php
                    $pax = max(1, (int) ($guest->pax ?: ($guest->guest_type === 'double' ? 2 : 1)));
                    $isDouble = strtolower((string) ($guest->guest_type ?? 'single')) === 'double';
                    $isAttended = $guest->attended || in_array(strtolower((string) $guest->status), ['attended', 'confirmed'], true);
                    $isDeclined = strtolower((string) $guest->status) === 'declined';
                @endphp
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td><strong>{{ $guest->full_name }}</strong></td>
                    <td>{{ $guest->phone }}</td>
                    <td><strong>{{ $guest->invitation_code ?: ($guest->pin_code ?: 'N/A') }}</strong></td>
                    <td>
                        <span class="badge {{ $isDouble ? 'badge-double' : 'badge-single' }}">
                            {{ $isDouble ? 'DOUBLE' : 'SINGLE' }} ({{ $pax }})
                        </span>
                    </td>
                    <td>{{ $guest->table_number ?: '-' }}</td>
                    <td>
                        @if($isAttended)
                            <span class="badge badge-attended">Attended</span>
                        @elseif($isDeclined)
                            <span class="badge badge-declined">Declined</span>
                        @else
                            <span class="badge badge-pending">Pending</span>
                        @endif
                    </td>
                    <td style="text-align: center;">
                        <span class="box">{{ $isAttended ? 'X' : '' }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 20px; color: #64748b;">
                        No invited guests found for this event.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        {{ config('app.name', 'Tukio 360') }} — Official Invited Guests Report | Total Listed: {{ $guests->count() }} Guest(s) ({{ $filteredPax }} Pax)
    </div>
</body>
</html>
