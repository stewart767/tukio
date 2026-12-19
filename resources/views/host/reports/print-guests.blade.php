<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invited Guests Report - {{ $event->title ?: 'Event' }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 14mm;
        }
        * { box-sizing: border-box; }
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
            color: #0f172a;
            margin: 0;
            padding: 24px;
            background: #f8fafc;
        }
        .sheet {
            max-width: 960px;
            margin: 0 auto;
            background: #ffffff;
            padding: 28px 32px;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
        }
        .toolbar {
            max-width: 960px;
            margin: 0 auto 16px auto;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }
        .toolbar-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 16px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
        }
        .btn-primary { background: #4f46e5; color: #ffffff; }
        .btn-primary:hover { background: #4338ca; }
        .btn-secondary { background: #ffffff; color: #1e293b; border-color: #cbd5e1; }
        .btn-secondary:hover { background: #f1f5f9; }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }
        .header h1 {
            margin: 0 0 6px 0;
            font-size: 22px;
            letter-spacing: -0.02em;
        }
        .header p {
            margin: 2px 0;
            font-size: 12.5px;
            color: #475569;
        }
        .meta-right {
            text-align: right;
            font-size: 11.5px;
            color: #64748b;
            white-space: nowrap;
        }
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 18px;
        }
        .summary-box {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 10px 12px;
            background: #f8fafc;
        }
        .summary-box .label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
        }
        .summary-box .value {
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
            margin-top: 2px;
        }
        .summary-box .sub {
            font-size: 10.5px;
            color: #64748b;
        }
        .filter-note {
            font-size: 11.5px;
            color: #4338ca;
            background: #eef2ff;
            border: 1px solid #c7d2fe;
            padding: 6px 10px;
            border-radius: 8px;
            margin-bottom: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        thead {
            display: table-header-group;
        }
        tr {
            page-break-inside: avoid;
        }
        th, td {
            padding: 8px 7px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            vertical-align: middle;
        }
        th {
            background: #f1f5f9;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 0.04em;
            color: #334155;
            border-top: 1px solid #cbd5e1;
            border-bottom: 1px solid #cbd5e1;
        }
        .mono { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; }
        .badge {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .badge-single { background: #f1f5f9; color: #334155; }
        .badge-double { background: #f3e8ff; color: #6b21a8; }
        .badge-attended { background: #dcfce7; color: #166534; }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-declined { background: #fee2e2; color: #991b1b; }
        .check-box {
            width: 16px;
            height: 16px;
            border: 1.5px solid #94a3b8;
            border-radius: 3px;
            display: inline-block;
            text-align: center;
            line-height: 14px;
            font-size: 11px;
            font-weight: 800;
        }
        .check-box.checked {
            border-color: #16a34a;
            background: #dcfce7;
            color: #166534;
        }
        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            color: #64748b;
        }
        @media print {
            body { background: #ffffff; padding: 0; }
            .no-print { display: none !important; }
            .sheet { max-width: none; box-shadow: none; padding: 0; border-radius: 0; }
            .summary-box { background: #ffffff; }
        }
    </style>
</head>
<body>
    @php
        $queryParams = array_filter($filters ?? [], fn ($v) => $v !== '');
    @endphp

    <div class="toolbar no-print">
        <a href="{{ route('host.reports.index', $queryParams) }}" class="btn btn-secondary">&larr; Back to Reports</a>
        <div class="toolbar-actions">
            <a href="{{ route('host.reports.guests.pdf', $queryParams) }}" class="btn btn-secondary">Download PDF</a>
            <a href="{{ route('host.reports.guests.csv', $queryParams) }}" class="btn btn-secondary">Export CSV</a>
            <button type="button" class="btn btn-primary" onclick="window.print()">Print Report</button>
        </div>
    </div>

    <div class="sheet">
        <div class="header">
            <div>
                <h1>{{ $event->title ?: 'Event' }} — Invited Guests Report</h1>
                <p>
                    @if($event->date)
                        <strong>Date:</strong> {{ \Carbon\Carbon::parse($event->date)->format('l, d M Y') }}
                    @endif
                    @if($event->time)
                        at {{ $event->time }}
                    @endif
                    @if($event->venue)
                        &bull; <strong>Venue:</strong> {{ $event->venue }}
                    @endif
                </p>
            </div>
            <div class="meta-right">
                <div><strong>Printed:</strong> {{ now()->format('d M Y, H:i') }}</div>
                <div><strong>Records:</strong> {{ $guests->count() }} Guests ({{ $filteredPax }} Pax)</div>
            </div>
        </div>

        <div class="summary-grid">
            <div class="summary-box">
                <div class="label">Total Invited</div>
                <div class="value">{{ $stats['total_guests'] }}</div>
                <div class="sub">{{ $stats['single_count'] }} Single &bull; {{ $stats['double_count'] }} Double</div>
            </div>
            <div class="summary-box">
                <div class="label">Expected Heads</div>
                <div class="value">{{ $stats['total_pax'] }}</div>
                <div class="sub">Total Pax Capacity</div>
            </div>
            <div class="summary-box">
                <div class="label">Attended / Checked-In</div>
                <div class="value">{{ $stats['attended'] }}</div>
                <div class="sub">{{ $stats['attendance_rate'] }}% Attendance</div>
            </div>
            <div class="summary-box">
                <div class="label">Pending / Declined</div>
                <div class="value">{{ $stats['pending'] }} / {{ $stats['declined'] }}</div>
                <div class="sub">Pending vs Declined</div>
            </div>
        </div>

        @if(!empty($queryParams))
            <div class="filter-note">
                <strong>Active Filters:</strong>
                @if(!empty($filters['search'])) Search: "{{ $filters['search'] }}" &nbsp; @endif
                @if(!empty($filters['guest_type'])) Pass: {{ strtoupper($filters['guest_type']) }} &nbsp; @endif
                @if(!empty($filters['status'])) Status: {{ ucfirst($filters['status']) }} @endif
            </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th style="width: 34px;">#</th>
                    <th>Guest Name</th>
                    <th>Phone</th>
                    <th>Card No.</th>
                    <th>Pass / Pax</th>
                    <th>Table</th>
                    <th>Status</th>
                    <th style="width: 52px; text-align: center;">Check</th>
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
                        <td class="mono">{{ $guest->phone }}</td>
                        <td class="mono"><strong>{{ $guest->invitation_code ?: ($guest->pin_code ?: 'N/A') }}</strong></td>
                        <td>
                            <span class="badge {{ $isDouble ? 'badge-double' : 'badge-single' }}">
                                {{ $isDouble ? 'DOUBLE' : 'SINGLE' }} ({{ $pax }})
                            </span>
                        </td>
                        <td>{{ $guest->table_number ?: '—' }}</td>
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
                            <span class="check-box {{ $isAttended ? 'checked' : '' }}">{{ $isAttended ? '✓' : '' }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 28px; color: #64748b;">
                            No invited guests found for this event.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="footer">
            <span>{{ config('app.name', 'Tukio 360') }} &mdash; Official Invited Guests Report</span>
            <span>Total Listed: {{ $guests->count() }} Guest(s) &bull; {{ $filteredPax }} Pax</span>
        </div>
    </div>
</body>
</html>
