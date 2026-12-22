<?php

namespace App\Http\Controllers;

use App\Enums\PaymentStatus;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    private const RANGES = [
        'today' => 'Hari ini',
        'month' => 'Bulan ini',
        'year'  => 'Tahun ini',
    ];

    public function index(Request $request)
    {
        $range = $request->string('range')->toString();

        if (!isset(self::RANGES[$range])) {
            $range = 'month';
        }

        $user = $request->user();

        $isStaff = $user->hasAnyRole(['admin', 'pekerja']);
        $isAdmin = $user->hasRole('admin');

        $base = Ticket::query();

        if (!$isStaff) {
            $base->where('user_id', $user->id);
        } else {
            $base->sudahMasuk();
        }

        $now = now();

        $start = match ($range) {
            'today' => $now->copy()->startOfDay(),
            'month' => $now->copy()->startOfMonth(),
            'year'  => $now->copy()->startOfYear(),
        };

        // Tiket pada periode yang dipilih
        $periodTickets = (clone $base)
            ->where('created_at', '>=', $start)
            ->with('service:id,name')
            ->get(['id', 'service_id', 'status']);

        // Statistik berdasarkan status
        $counts = $periodTickets
            ->groupBy(fn ($ticket) => $ticket->status->value)
            ->map(fn ($tickets) => $tickets->count());

        // Statistik layanan khusus pengguna
        $serviceCounts = collect();

        if (!$isStaff) {
            $serviceCounts = $periodTickets
                ->groupBy(
                    fn ($ticket) => $ticket->service?->name
                        ?? 'Layanan tidak tersedia'
                )
                ->map(fn ($tickets) => $tickets->count())
                ->sortDesc();
        }

        // Daftar tiket terbaru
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
                $status->value => $status->name,
            ]);

        // Review dan rating otomatis untuk pengguna
        $ratingTicket = null;

        if ($user->hasRole('pengguna') && !$isStaff) {

            $ratingTicket = Ticket::with([
                'cat',
                'service',
                'worker',
            ])
                ->where('user_id', $user->id)
                ->where('status', TicketStatus::Selesai->value)
                ->where('payment_status', PaymentStatus::Dibayar->value)
                ->whereNotNull('worker_id')
                ->whereNull('review_prompted_at')
                ->doesntHave('review')
                ->latest('completed_at')
                ->first();

            if ($ratingTicket) {

                Ticket::whereKey($ratingTicket->id)
                    ->toBase()
                    ->update([
                        'review_prompted_at' => now(),
                    ]);
            }
        }

        // Statistik pendapatan khusus admin
        $revenue = $isAdmin
            ? $this->revenueStatistics($range, $start, $now)
            : null;

        return view('dashboard', [
            'range' => $range,
            'ranges' => self::RANGES,
            'counts' => $counts,
            'total' => $counts->sum(),
            'serviceCounts' => $serviceCounts,
            'tickets' => $tickets,
            'isStaff' => $isStaff,
            'isAdmin' => $isAdmin,
            'labels' => $labels,
            'ratingTicket' => $ratingTicket,
            'revenue' => $revenue,
        ]);
    }

    // ---------- Statistik Pendapatan ----------

    private function revenueStatistics(
        string $range,
        Carbon $start,
        Carbon $end
    ): array {

        // Ambil transaksi yang sudah dibayar
        $paidTickets = Ticket::query()
            ->where('payment_status', PaymentStatus::Dibayar->value)
            ->whereBetween('paid_at', [$start, $end])
            ->get(['paid_at', 'total_price']);

        // Format pengelompokan berdasarkan periode
        $format = match ($range) {
            'today' => 'Y-m-d H',
            'month' => 'Y-m-d',
            'year'  => 'Y-m',
        };

        // Kelompokkan transaksi berdasarkan tanggal pembayaran
        $groupedRevenue = $paidTickets
            ->groupBy(
                fn ($ticket) => $ticket->paid_at->format($format)
            )
            ->map(
                fn ($group) => $group->sum('total_price')
            );

        $chartLabels = [];
        $chartValues = [];

        $cursor = $start->copy();

        // Buat data grafik, termasuk periode tanpa transaksi
        while ($cursor->lte($end)) {

            $key = $cursor->format($format);

            $chartLabels[] = match ($range) {
                'today' => $cursor->format('H:00'),
                'month' => $cursor->format('d/m'),
                'year'  => $cursor->locale('id')->translatedFormat('M'),
            };

            $chartValues[] = (float) (
                $groupedRevenue->get($key, 0)
            );

            match ($range) {
                'today' => $cursor->addHour(),
                'month' => $cursor->addDay(),
                'year'  => $cursor->addMonth(),
            };
        }

        // Total pendapatan
        $totalRevenue = $paidTickets->sum('total_price');

        // Jumlah periode yang telah berjalan
        $periodCount = max(count($chartValues), 1);

        // Rata-rata pendapatan
        $averageRevenue = $totalRevenue / $periodCount;

        $averageLabel = match ($range) {
            'today' => 'Rata-rata per Jam',
            'month' => 'Rata-rata Harian',
            'year'  => 'Rata-rata Bulanan',
        };

        return [

            'total' => $totalRevenue,

            'average' => round($averageRevenue, 2),

            'transactions' => $paidTickets->count(),

            'labels' => $chartLabels,

            'values' => $chartValues,

            'average_line' => array_fill(
                0,
                count($chartValues),
                round($averageRevenue, 2)
            ),

            'average_label' => $averageLabel,
        ];
    }
}