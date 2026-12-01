<?php

namespace App\Http\Controllers;

use App\Enums\PaymentStatus;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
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
            'tickets'     => $this->transaksiBase($dari, $sampai)->with(['user', 'service'])->orderBy('paid_at')->get(),
            'summary'     => $this->transaksiSummary($dari, $sampai),
            'dari'        => $dari,
            'sampai'      => $sampai,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-transaksi-' . $dari->format('Ymd') . '-' . $sampai->format('Ymd') . '.pdf');
    }

    // ---------- Laporan tiket ----------

    public function tiket(Request $request)
    {
        [$dari, $sampai] = $this->range($request);
        $status = TicketStatus::tryFrom((string) $request->query('status'));

        return view('laporan.tiket', [
            'tickets'       => $this->tiketBase($dari, $sampai)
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
            'tickets'     => $this->tiketBase($dari, $sampai)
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

        return $pdf->download('laporan-tiket-' . $dari->format('Ymd') . '-' . $sampai->format('Ymd') . '.pdf');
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

        $dari   = isset($data['dari']) ? Carbon::parse($data['dari'])->startOfDay() : now()->startOfMonth();
        $sampai = isset($data['sampai']) ? Carbon::parse($data['sampai'])->endOfDay() : now()->endOfDay();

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
            ->selectRaw("COUNT(*) as jumlah,
                COALESCE(SUM(total_price), 0) as total,
                COALESCE(SUM(pickup_fee), 0) as ongkir,
                COALESCE(SUM(CASE WHEN type = 'grooming' THEN total_price ELSE 0 END), 0) as grooming,
                COALESCE(SUM(CASE WHEN type = 'penitipan' THEN total_price ELSE 0 END), 0) as penitipan")
            ->first();
    }

    // Laporan tiket dihitung dari tanggal tiket dibuat
    private function tiketBase(Carbon $dari, Carbon $sampai)
    {
        return Ticket::query()->whereBetween('created_at', [$dari, $sampai]);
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
