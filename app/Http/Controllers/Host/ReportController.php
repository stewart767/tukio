<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Guest;
use App\Models\Invitation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ReportController extends Controller
{
    /**
     * Resolve the authenticated host's configured event.
     */
    protected function resolveHostEvent(): ?Event
    {
        $host = Auth::guard('host')->user() ?? Auth::user();
        if (!$host) {
            return null;
        }

        return Event::where('host_id', $host->id)->first();
    }

    /**
     * Build a filtered Guest query for the host's event.
     */
    protected function buildFilteredGuestQuery(Event $event, Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $status = strtolower(trim((string) $request->input('status', '')));
        $guestType = strtolower(trim((string) $request->input('guest_type', '')));

        $query = Guest::where('event_id', $event->id)->with('invitation');

        if ($search !== '') {
            $phoneDigits = ltrim(preg_replace('/[^0-9]/', '', $search), '0');
            $query->where(function ($q) use ($search, $phoneDigits) {
                $like = '%' . $search . '%';
                $q->where('full_name', 'like', $like)
                  ->orWhere('phone', 'like', $like)
                  ->orWhere('invitation_code', 'like', $like)
                  ->orWhere('pin_code', 'like', $like)
                  ->orWhere('table_number', 'like', $like);

                if ($phoneDigits !== '' && strlen($phoneDigits) >= 3) {
                    $q->orWhere('phone', 'like', '%' . $phoneDigits . '%');
                }
            });
        }

        if ($status !== '') {
            if ($status === 'confirmed' || $status === 'attended') {
                $query->where(function ($q) {
                    $q->whereIn('status', ['attended', 'confirmed'])
                      ->orWhere('attended', true);
                });
            } elseif ($status === 'pending') {
                $query->whereIn('status', ['active', 'pending'])
                      ->where(function ($q) {
                          $q->whereNull('attended')->orWhere('attended', false);
                      });
            } elseif ($status === 'declined') {
                $query->where('status', 'declined');
            }
        }

        if (in_array($guestType, ['single', 'double'], true)) {
            $query->where('guest_type', $guestType);
        }

        return $query->orderBy('full_name');
    }

    /**
     * Compute real event guest & invitation summary statistics.
     */
    protected function computeStats(Event $event): array
    {
        $allGuests = Guest::where('event_id', $event->id)->get();
        $totalGuests = $allGuests->count();
        $totalPax = $allGuests->sum(fn ($g) => max(1, (int) ($g->pax ?: ($g->guest_type === 'double' ? 2 : 1))));
        $singleCount = $allGuests->filter(fn ($g) => strtolower((string) ($g->guest_type ?? 'single')) !== 'double')->count();
        $doubleCount = $allGuests->filter(fn ($g) => strtolower((string) ($g->guest_type ?? 'single')) === 'double')->count();
        $attendedCount = $allGuests->filter(fn ($g) => (bool) $g->attended || in_array(strtolower((string) $g->status), ['attended', 'confirmed'], true))->count();
        $declinedCount = $allGuests->filter(fn ($g) => strtolower((string) $g->status) === 'declined')->count();
        $pendingCount = max(0, $totalGuests - $attendedCount - $declinedCount);

        $invitationsTotal = Invitation::where('event_id', $event->id)->count();
        $invitationsDelivered = Invitation::where('event_id', $event->id)->where(function ($q) {
            $q->where('status', 'delivered')->orWhereNotNull('delivered_at');
        })->count();
        $invitationsOpened = Invitation::where('event_id', $event->id)->where(function ($q) {
            $q->where('status', 'opened')->orWhereNotNull('opened_at');
        })->count();

        return [
            'total_guests' => $totalGuests,
            'total_pax' => $totalPax,
            'single_count' => $singleCount,
            'double_count' => $doubleCount,
            'attended' => $attendedCount,
            'pending' => $pendingCount,
            'declined' => $declinedCount,
            'invitations_sent' => $invitationsTotal,
            'invitations_delivered' => $invitationsDelivered,
            'invitations_opened' => $invitationsOpened,
            'attendance_rate' => $totalGuests > 0 ? round(($attendedCount / $totalGuests) * 100, 1) : 0,
        ];
    }

    /**
     * Display the Host Reports & Invited Guests Analytics page.
     */
    public function index(Request $request)
    {
        $event = $this->resolveHostEvent();

        if (!$event) {
            return redirect()->route('host.event-config')->with('error', 'Please configure your event first before viewing reports.');
        }

        $search = trim((string) $request->input('search', ''));
        $status = strtolower(trim((string) $request->input('status', '')));
        $guestType = strtolower(trim((string) $request->input('guest_type', '')));

        $guests = $this->buildFilteredGuestQuery($event, $request)->paginate(25)->withQueryString();
        $stats = $this->computeStats($event);

        return view('host.reports.index', compact('event', 'guests', 'stats', 'search', 'status', 'guestType'));
    }

    /**
     * Render a clean, print-ready A4 report of all invited guests for the event.
     */
    public function printGuests(Request $request)
    {
        $event = $this->resolveHostEvent();

        if (!$event) {
            return redirect()->route('host.event-config')->with('error', 'Please configure your event first.');
        }

        $guests = $this->buildFilteredGuestQuery($event, $request)->get();
        $stats = $this->computeStats($event);
        $filteredPax = $guests->sum(fn ($g) => max(1, (int) ($g->pax ?: ($g->guest_type === 'double' ? 2 : 1))));

        $filters = [
            'search' => trim((string) $request->input('search', '')),
            'status' => strtolower(trim((string) $request->input('status', ''))),
            'guest_type' => strtolower(trim((string) $request->input('guest_type', ''))),
        ];

        return view('host.reports.print-guests', compact('event', 'guests', 'stats', 'filteredPax', 'filters'));
    }

    /**
     * Download a PDF report of all invited guests for the event.
     */
    public function exportPdf(Request $request)
    {
        $event = $this->resolveHostEvent();

        if (!$event) {
            return redirect()->route('host.event-config')->with('error', 'Please configure your event first.');
        }

        $guests = $this->buildFilteredGuestQuery($event, $request)->get();
        $stats = $this->computeStats($event);
        $filteredPax = $guests->sum(fn ($g) => max(1, (int) ($g->pax ?: ($g->guest_type === 'double' ? 2 : 1))));

        $filters = [
            'search' => trim((string) $request->input('search', '')),
            'status' => strtolower(trim((string) $request->input('status', ''))),
            'guest_type' => strtolower(trim((string) $request->input('guest_type', ''))),
        ];

        $pdf = Pdf::loadView('host.reports.pdf-guests', compact('event', 'guests', 'stats', 'filteredPax', 'filters'))
            ->setPaper('a4', 'portrait');

        $filename = 'invited-guests-report-' . Str::slug($event->title ?: 'event') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Download a CSV report (Excel-compatible) of all invited guests.
     */
    public function exportCsv(Request $request)
    {
        $event = $this->resolveHostEvent();

        if (!$event) {
            return redirect()->route('host.event-config')->with('error', 'Please configure your event first.');
        }

        $guests = $this->buildFilteredGuestQuery($event, $request)->get();
        $filename = 'invited-guests-report-' . Str::slug($event->title ?: 'event') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($guests) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for proper Excel display
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['#', 'Full Name', 'Phone', 'Card No.', 'Pass Type', 'Pax', 'Table', 'Invitation Status', 'Attendance Status']);

            foreach ($guests as $idx => $guest) {
                $pax = max(1, (int) ($guest->pax ?: ($guest->guest_type === 'double' ? 2 : 1)));
                $invStatus = $guest->invitation?->status ? ucfirst($guest->invitation->status) : 'Not Sent';
                $attStatus = ($guest->attended || in_array(strtolower((string) $guest->status), ['attended', 'confirmed'], true))
                    ? 'Attended'
                    : (strtolower((string) $guest->status) === 'declined' ? 'Declined' : 'Pending');

                fputcsv($handle, [
                    $idx + 1,
                    $guest->full_name,
                    $guest->phone,
                    $guest->invitation_code ?: ($guest->pin_code ?: 'N/A'),
                    strtoupper($guest->guest_type ?: 'single'),
                    $pax,
                    $guest->table_number ?: '-',
                    $invStatus,
                    $attStatus,
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
