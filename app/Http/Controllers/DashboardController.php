<?php

namespace App\Http\Controllers;
use App\Enums\PaymentStatus;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    private const RANGES = [
        'today' => 'Hari ini',
        'month' => 'Bulan ini',
        'year' => 'Tahun ini',
    ];

    public function index(Request $request)
    {
        $range = $request->string('range')->toString();

        if (!isset(self::RANGES[$range])) {
            $range = 'month';
        }

        $user = $request->user();
        $isStaff = $user->hasAnyRole(['admin', 'pekerja']);

        $base = Ticket::query();

        if (!$isStaff) {
            $base->where('user_id', $user->id);
        }

        $start = match ($range) {
            'today' => now()->startOfDay(),
            'month' => now()->startOfMonth(),
            'year' => now()->startOfYear(),
        };

        // Tiket pada periode yang dipilih.
        $periodTickets = (clone $base)
            ->where('created_at', '>=', $start)
            ->with('service:id,name')
            ->get(['id', 'service_id', 'status']);

        // Statistik berdasarkan status, dipakai dashboard admin.
        $counts = $periodTickets
            ->groupBy(fn ($ticket) => $ticket->status->value)
            ->map(fn ($tickets) => $tickets->count());

        // Statistik berdasarkan layanan, khusus dashboard pengguna.
        $serviceCounts = collect();

        if (!$isStaff) {
            $serviceCounts = $periodTickets
                ->groupBy(fn ($ticket) => $ticket->service?->name ?? 'Layanan tidak tersedia')
                ->map(fn ($tickets) => $tickets->count())
                ->sortDesc();
        }

        // Daftar tiket terbaru beserta pekerja dan review.
        $tickets = (clone $base)
            ->with([
                'user',
                'cat',
                'service',
                'worker',
                'review',
            ])
            ->latest()
            ->limit(8)
            ->get();

        $labels = collect(TicketStatus::cases())
            ->mapWithKeys(fn ($status) => [
                $status->value => $status->name
            ]);

$ratingTicket = null;


if ($user->hasRole('pengguna') && ! $isStaff) {
    $ratingTicket = Ticket::with(['cat','service', 'worker'])
        ->where('user_id', $user->id)
        ->where('status', TicketStatus::Selesai->value)
        ->where('payment_status', PaymentStatus::Dibayar->value)
        ->whereNotNull('worker_id')
        ->whereNull('review_prompted_at')
        ->doesntHave('review')
        ->latest('completed_at')
        ->first();

    if ($ratingTicket) {
        Ticket::whereKey($ratingTicket->id)->toBase()
            ->update(['review_prompted_at' => now()]);
    }
}

return view('dashboard', [
    'range' => $range,
    'ranges' => self::RANGES,
    'counts' => $counts,
    'total' => $counts->sum(),
    'serviceCounts' => $serviceCounts,
    'tickets' => $tickets,
    'isStaff' => $isStaff,
    'labels' => $labels,
    'ratingTicket' => $ratingTicket,
]);

        return view('dashboard', [
            'range' => $range,
            'ranges' => self::RANGES,
            'counts' => $counts,
            'total' => $counts->sum(),
            'serviceCounts' => $serviceCounts,
            'tickets' => $tickets,
            'isStaff' => $isStaff,
            'labels' => $labels,
        ]);
    }
}
