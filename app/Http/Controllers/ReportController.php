<?php

namespace App\Http\Controllers;


use App\Enums\PaymentStatus;
use App\Enums\TicketStatus;
use App\Models\Review;
use App\Models\Ticket;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    private const TIKET_HEADINGS = [
        'Kode', 'Dibuat', 'Pemilik', 'Kucing', 'Jenis',
        'Metode', 'Status', 'Pembayaran', 'Pekerja', 'Total (Rp)',
    ];

    public function index()
    {
        return view('laporan.index');
    }

    // ---------- Laporan transaksi ----------

    public function transaksi(Request $request)
    {
        [$dari, $sampai] = $this->range($request);

        return view('laporan.transaksi', [
            'tickets' => $this->transaksiBase($dari, $sampai)
                ->with(['user', 'service'])
                ->orderBy('paid_at')
                ->paginate(15)
                ->withQueryString(),
            'summary' => $this->transaksiSummary($dari, $sampai),
            'dari'    => $dari,
            'sampai'  => $sampai,
        ]);
    }

    public function transaksiPdf(Request $request)
    {
        [$dari, $sampai] = $this->range($request);

        $pdf = Pdf::loadView('laporan.pdf.transaksi', [
            'tickets'     => $this->transaksiBase($dari, $sampai)
                ->with(['user', 'service'])
                ->orderBy('paid_at')
                ->get(),
            'summary'     => $this->transaksiSummary($dari, $sampai),
            'dari'        => $dari,
            'sampai'      => $sampai,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download(
            'laporan-transaksi-' .
            $dari->format('Ymd') . '-' .
            $sampai->format('Ymd') . '.pdf'
        );
    }

    // ---------- Export transaksi CSV ----------

    public function transaksiCsv(Request $request): StreamedResponse
    {
        [$dari, $sampai] = $this->range($request);

        $query = $this->transaksiBase($dari, $sampai)
            ->with(['user', 'service'])
            ->orderBy('paid_at');

        $nama = 'laporan-transaksi-' .
            $dari->format('Ymd') . '-' .
            $sampai->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');

            // BOM agar Excel membaca UTF-8 dengan benar
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'Kode',
                'Tanggal Bayar',
                'Pemilik',
                'Jenis',
                'Layanan',
                'Harga Layanan',
                'Ongkir',
                'Total',
            ]);

            $query->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $t) {
                    $total = (int) ($t->total_price ?? 0);
                    $ongkir = (int) ($t->pickup_fee ?? 0);

                    fputcsv($out, [
                        $t->code,
                        optional($t->paid_at)->format('d/m/Y H:i'),
                        $t->user->name ?? '-',
                        $t->type->name ?? '-',
                        $t->service->name ?? '-',
                        $total - $ongkir,
                        $ongkir,
                        $total,
                    ]);
                }
            });

            fclose($out);
        }, $nama, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    // ---------- Laporan tiket ----------

    public function tiket(Request $request)
    {
        [$dari, $sampai] = $this->range($request);
        $status = TicketStatus::tryFrom((string) $request->query('status'));

        return view('laporan.tiket', [
            'tickets' => $this->tiketBase($dari, $sampai)
                ->when($status, fn ($q, $v) => $q->where('status', $v->value))
                ->with(['user', 'cat', 'service', 'worker'])
                ->latest()
                ->paginate(15)
                ->withQueryString(),
            'perStatus'     => $this->tiketPerStatus($dari, $sampai),
            'statusOptions' => $this->statusOptions(),
            'status'        => $status?->value,
            'dari'          => $dari,
            'sampai'        => $sampai,
        ]);
    }

    public function tiketPdf(Request $request)
    {
        [$dari, $sampai] = $this->range($request);
        $status = TicketStatus::tryFrom((string) $request->query('status'));

        $pdf = Pdf::loadView('laporan.pdf.tiket', [
            'tickets' => $this->tiketBase($dari, $sampai)
                ->when($status, fn ($q, $v) => $q->where('status', $v->value))
                ->with(['user', 'cat', 'service', 'worker'])
                ->latest()
                ->get(),
            'perStatus'   => $this->tiketPerStatus($dari, $sampai),
            'status'      => $status,
            'dari'        => $dari,
            'sampai'      => $sampai,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download(
            'laporan-tiket-' .
            $dari->format('Ymd') . '-' .
            $sampai->format('Ymd') . '.pdf'
        );
    }

    // ---------- Export tiket CSV ----------

    public function tiketCsv(Request $request): StreamedResponse
    {
        [$dari, $sampai] = $this->range($request);
        $query = $this->tiketRows($request, $dari, $sampai);

        $nama = 'laporan-tiket-' .
            $dari->format('Ymd') . '-' .
            $sampai->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');

            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, self::TIKET_HEADINGS);

            $query->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $t) {
                    fputcsv($out, $this->tiketRow($t));
                }
            });

            fclose($out);
        }, $nama, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function tiketRow($t): array
    {
        return [
            $t->code,
            optional($t->created_at)->format('d/m/Y H:i'),
            $t->user->name ?? '-',
            $t->cat->name ?? '-',
            $t->type->name ?? '-',
            $t->isDijemput() ? 'Dijemput' : 'Antar sendiri',
            $t->status->name,
            $t->payment_status->label(),
            $t->worker?->name ?? '-',
            (int) ($t->total_price ?? 0),
        ];
    }

    private function tiketRows(Request $request, Carbon $dari, Carbon $sampai)
    {
        $status = TicketStatus::tryFrom((string) $request->query('status'));

        return $this->tiketBase($dari, $sampai)
            ->when($status, fn ($q, $v) => $q->where('status', $v->value))
            ->with(['user', 'cat', 'service', 'worker'])
            ->latest();
    }

    // ---------- Laporan kinerja pekerja ----------

    public function kinerja(Request $request)
    {
        [$dari, $sampai] = $this->range($request);

        if ($dari->gt($sampai)) {
            return back()->withErrors([
                'sampai' => 'Tanggal sampai tidak boleh sebelum tanggal dari.',
            ])->withInput();
        }

        return view('laporan.kinerja', array_merge(
            $this->kinerjaData($dari, $sampai),
            [
                'dari'   => $dari,
                'sampai' => $sampai,
            ]
        ));
    }

    public function kinerjaPdf(Request $request)
    {
        [$dari, $sampai] = $this->range($request);

        if ($dari->gt($sampai)) {
            return back()->withErrors([
                'sampai' => 'Tanggal sampai tidak boleh sebelum tanggal dari.',
            ]);
        }

        $data = $this->kinerjaData($dari, $sampai);

        $pdf = Pdf::loadView('laporan.pdf.kinerja', array_merge(
            $data,
            [
                'dari'        => $dari,
                'sampai'      => $sampai,
                'generatedAt' => now(),
            ]
        ))->setPaper('a4', 'landscape');

        return $pdf->download(
            'laporan-kinerja-pekerja-' .
            $dari->format('Ymd') . '-' .
            $sampai->format('Ymd') . '.pdf'
        );
    }

    private function kinerjaData(Carbon $dari, Carbon $sampai): array
    {
        // Ambil semua pengguna dengan role pekerja
        $workers = User::role('pekerja')
            ->orderBy('name')
            ->get(['id', 'name']);

        // Hitung tiket selesai setiap pekerja
        $completedTickets = Ticket::query()
            ->whereIn('worker_id', $workers->pluck('id'))
            ->where('status', TicketStatus::Selesai->value)
            ->whereBetween('completed_at', [$dari, $sampai])
            ->selectRaw('worker_id, COUNT(*) as total')
            ->groupBy('worker_id')
            ->pluck('total', 'worker_id');

        // Hitung ulasan setiap pekerja
        $reviewStats = Review::query()
            ->whereIn('worker_id', $workers->pluck('id'))
            ->whereBetween('created_at', [$dari, $sampai])
            ->selectRaw('
                worker_id,
                COUNT(*) as total_reviews,
                SUM(rating) as total_rating,
                AVG(rating) as average_rating
            ')
            ->groupBy('worker_id')
            ->get()
            ->keyBy('worker_id');

        // Gabungkan data pekerja, tiket, dan rating
        $performances = $workers->map(function ($worker) use ($completedTickets, $reviewStats) {
            $review = $reviewStats->get($worker->id);

            return [
                'id'                => $worker->id,
                'name'              => $worker->name,
                'completed_tickets' => (int) ($completedTickets->get($worker->id, 0)),
                'total_reviews'     => (int) ($review?->total_reviews ?? 0),
                'total_rating'      => (int) ($review?->total_rating ?? 0),
                'average_rating'    => $review ? round((float) $review->average_rating, 2) : null,
            ];
        });

        // Urutkan berdasarkan rating tertinggi
        $performances = $performances
            ->sortByDesc(fn ($worker) => $worker['average_rating'] ?? -1)
            ->values();

        $totalReviews = $performances->sum('total_reviews');

        $summary = [
            'total_workers'     => $workers->count(),
            'completed_tickets' => $performances->sum('completed_tickets'),
            'total_reviews'     => $totalReviews,
            'average_rating'    => $totalReviews > 0
                ? round($performances->sum('total_rating') / $totalReviews, 2)
                : null,
        ];

        return compact('performances', 'summary');
    }

    // ---------- Helper ----------

    // Default periode: awal bulan ini sampai hari ini
    private function range(Request $request): array
    {
        $data = $request->validate([
            'dari'   => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ], [
            'sampai.after_or_equal' => 'Tanggal sampai tidak boleh sebelum tanggal dari.',
        ]);

        $dari = isset($data['dari'])
            ? Carbon::parse($data['dari'])->startOfDay()
            : now()->startOfMonth();

        $sampai = isset($data['sampai'])
            ? Carbon::parse($data['sampai'])->endOfDay()
            : now()->endOfDay();

        return [$dari, $sampai];
    }

    // Transaksi = tiket yang sudah dibayar, dihitung dari tanggal bayar
    private function transaksiBase(Carbon $dari, Carbon $sampai)
    {
        return Ticket::query()
            ->where('payment_status', PaymentStatus::Dibayar->value)
            ->whereBetween('paid_at', [$dari, $sampai]);
    }

    private function transaksiSummary(Carbon $dari, Carbon $sampai): object
    {
        return $this->transaksiBase($dari, $sampai)
            ->toBase()
            ->selectRaw("
                COUNT(*) as jumlah,
                COALESCE(SUM(total_price), 0) as total,
                COALESCE(SUM(pickup_fee), 0) as ongkir,
                COALESCE(SUM(CASE WHEN type = 'grooming' THEN total_price ELSE 0 END), 0) as grooming,
                COALESCE(SUM(CASE WHEN type = 'penitipan' THEN total_price ELSE 0 END), 0) as penitipan
            ")
            ->first();
    }

    // Laporan tiket dihitung dari tanggal tiket dibuat
    private function tiketBase(Carbon $dari, Carbon $sampai)
    {
        return Ticket::query()
            ->whereBetween('created_at', [$dari, $sampai]);
    }

    private function tiketPerStatus(Carbon $dari, Carbon $sampai)
    {
        return $this->tiketBase($dari, $sampai)
            ->toBase()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
    }

    private function statusOptions(): array
    {
        return [
            TicketStatus::Menunggu,
            TicketStatus::Diambil,
            TicketStatus::Dikerjakan,
            TicketStatus::Selesai,
            TicketStatus::Ditolak,
            TicketStatus::Dieskalasi,
        ];
    }
}
