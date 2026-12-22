<?php

namespace App\Http\Controllers;

use App\Enums\PaymentStatus;
use App\Enums\PickupMethod;
use App\Enums\ServiceType;
use App\Enums\TicketStatus;
use App\Http\Requests\GroomingTicketRequest;
use App\Models\Service;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use App\Http\Requests\BoardingTicketRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use App\Services\TicketNotifier;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Ticket::class);

        // Tiket Ditolak dan Dibatalkan adanya di Riwayat, jadi tidak ada di pilihan status
        $statusOptions = [
            TicketStatus::Menunggu,
            TicketStatus::Diambil,
            TicketStatus::Dikerjakan,
            TicketStatus::Selesai,
            TicketStatus::Dieskalasi,
        ];

        $status  = TicketStatus::tryFrom((string) $request->query('status'));
        $status  = in_array($status, $statusOptions, true) ? $status : null;
        $type    = ServiceType::tryFrom((string) $request->query('jenis'));
        $payment = PaymentStatus::tryFrom((string) $request->query('pembayaran'));
        $search  = trim((string) $request->query('search'));
        $sort    = $request->query('urutkan') === 'terlama' ? 'terlama' : null; // kosong = terbaru

        $tickets = Ticket::with(['cat', 'service', 'worker'])
            ->where('user_id', auth()->id())
            ->berjalan()
            ->sudahMasuk()
            ->when($status, fn ($q, $v) => $q->where('status', $v->value))
            ->when($type, fn ($q, $v) => $q->where('type', $v->value))
            ->when($payment, fn ($q, $v) => $q->where('payment_status', $v->value))
            ->when($search !== '', function ($q) use ($search) {
                $like = '%' . $search . '%';

                $q->where(function ($w) use ($like) {
                    $w->where('code', 'like', $like)
                      ->orWhereHas('cat', fn ($k) => $k->where('name', 'like', $like))
                      ->orWhereHas('service', fn ($s) => $s->where('name', 'like', $like));
                });
            })
            ->orderBy('created_at', $sort === 'terlama' ? 'asc' : 'desc')
            ->orderBy('id', $sort === 'terlama' ? 'asc' : 'desc')
            ->paginate(10)
            ->withQueryString();

        // Belum dibayar: ditampilkan terpisah, belum masuk daftar tiket
        $unpaidTickets = Ticket::with(['cat', 'service'])
            ->where('user_id', auth()->id())
            ->berjalan()
            ->belumMasuk()
            ->latest()
            ->get();

        return view('pengguna.tickets.index', [
            'unpaidTickets' => $unpaidTickets,
            'tickets'       => $tickets,
            'statusOptions' => $statusOptions,
            'filters'       => [
                'status'     => $status?->value,
                'jenis'      => $type?->value,
                'pembayaran' => $payment?->value,
                'search'     => $search,
                'urutkan'    => $sort,
            ],
        ]);
    }

    public function create()
    {
        Gate::authorize('create', Ticket::class);

        return view('pengguna.tickets.create', $this->formData());
    }


public function store(GroomingTicketRequest $request)
{
    Gate::authorize('create', Ticket::class);

    $data = $request->validated();
    $service = Service::findOrFail($data['service_id']);
    $fee = PickupMethod::from($data['pickup_method'])->fee();

    $ticket = Ticket::create([
        
        ...$data,
        'code' => 'TKT-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
        'user_id' => auth()->id(),
        'type' => ServiceType::Grooming,
        'status' => TicketStatus::Menunggu,
        'payment_status' => PaymentStatus::BelumBayar,
        'price_snapshot' => $service->price,
        'pickup_fee' => $fee,
        'total_price' => $service->price + $fee,
        
    ]);

    return redirect()->route('pengguna.tickets.pay', $ticket)
        ->with('success', 'Tiket grooming berhasil dibuat. Silakan lanjut bayar.');
}


    public function show(Ticket $ticket)
    {
        Gate::authorize('view', $ticket);

        $ticket->load(['cat', 'service', 'worker']);

        return view('pengguna.tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket)
    {
        Gate::authorize('update', $ticket);

        return view('pengguna.tickets.edit', $this->formData() + ['ticket' => $ticket]);
    }

    public function update(GroomingTicketRequest $request, Ticket $ticket)
    {
        Gate::authorize('update', $ticket);
if ($ticket->isPenitipan()) {
    return redirect()->route('pengguna.tickets.show', $ticket)
        ->with('error', 'Edit tiket penitipan belum tersedia.');
}
        $data = $request->validated();

        DB::transaction(function () use ($ticket, $data) {
            // Kunci baris, supaya kalau Pekerja ambil tiket di saat yang sama, edit ditolak
            $fresh = Ticket::lockForUpdate()->findOrFail($ticket->id);
            abort_unless($fresh->status->canEditByUser(), 403, 'Tiket sudah diambil Pekerja.');
            abort_if($fresh->payment_status === PaymentStatus::Dibayar, 403, 'Tiket sudah dibayar dan tidak bisa diubah.');

            // Hitung ulang total: harga layanan + ongkir (kalau metode diganti ke/dari "Dijemput")
            $serviceId = (int) $data['service_id'];
            $price     = $fresh->service_id === $serviceId
                ? $fresh->price_snapshot
                : Service::findOrFail($serviceId)->price;
            $fee       = PickupMethod::from($data['pickup_method'])->fee();

            $data['price_snapshot'] = $price;
            $data['pickup_fee']     = $fee;
            $data['total_price']    = $price + $fee;

            $fresh->update($data);
        });

        return redirect()->route('pengguna.tickets.show', $ticket)
            ->with('success', 'Tiket berhasil diperbarui.');
    }


public function cancel(Ticket $ticket)
{
    Gate::authorize('delete', $ticket);

    DB::transaction(function () use ($ticket) {
        $fresh = Ticket::lockForUpdate()->findOrFail($ticket->id);

        abort_unless(
            $fresh->status->canEditByUser(),
            403,
            'Tiket sudah diambil Pekerja.'
        );

        $fresh->update([
            'status' => TicketStatus::Dibatalkan,
        ]);
    });

if ($ticket->refresh()->sudahMasuk()) {
    TicketNotifier::cancelled($ticket);
}

    return redirect()->route('pengguna.tickets.index')
        ->with('success', 'Tiket berhasil dibatalkan.');
}


    public function destroy(Ticket $ticket)
    {
        Gate::authorize('delete', $ticket);

        $ticket->delete(); // soft delete

        return redirect()->route('pengguna.tickets.index')
            ->with('success', 'Tiket berhasil dihapus.');
    }

private function formData(ServiceType $type = ServiceType::Grooming): array
{
    return [
        'cats'     => auth()->user()->cats,
        'services' => Service::where('type', $type->value)->where('is_active', true)->get(),
    ];
}

    public function createBoarding()
{
    Gate::authorize('create', Ticket::class);

    return view('pengguna.tickets.create-boarding', $this->formData(ServiceType::Penitipan));
}


public function storeBoarding(BoardingTicketRequest $request)
{
    Gate::authorize('create', Ticket::class);

    $data = $request->validated();

    $ticket = DB::transaction(function () use ($data) {
        // Kunci layanan untuk mencegah pemesanan bersamaan melebihi kapasitas.
        $service = Service::lockForUpdate()->findOrFail($data['service_id']);

        $fee = PickupMethod::from($data['pickup_method'])->fee();
        $in = Carbon::parse($data['check_in_date'])->startOfDay();
        $out = Carbon::parse($data['check_out_date'])->startOfDay();
        $days = (int) $in->diffInDays($out);

        if ($service->capacity !== null &&
            $this->peakLoad($service, $in, $out) >= $service->capacity) {
            throw ValidationException::withMessages([
                'check_in_date' => 'Kapasitas penitipan penuh di sebagian tanggal tersebut.',
            ]);
        }

        return Ticket::create([
            ...$data,
            'code' => $this->newCode(),
            'user_id' => auth()->id(),
            'type' => ServiceType::Penitipan,
            'status' => TicketStatus::Menunggu,
            'payment_status' => PaymentStatus::BelumBayar,
            'total_days' => $days,
            'price_snapshot' => $service->price,
            'pickup_fee' => $fee,
            'total_price' => ($days * $service->price) + $fee,
        ]);
    });

    return redirect()->route('pengguna.tickets.pay', $ticket)
        ->with('success', 'Tiket penitipan berhasil dibuat. Silakan lanjut bayar.');
}


// Jumlah kucing terbanyak yang menginap pada satu hari mana pun di rentang [in, out)
private function peakLoad(Service $service, Carbon $in, Carbon $out): int
{
    $bookings = Ticket::where('service_id', $service->id)
        ->whereIn('status', [
            TicketStatus::Menunggu->value, TicketStatus::Diambil->value,
            TicketStatus::Dikerjakan->value, TicketStatus::Dieskalasi->value,
        ])
        ->where('check_in_date', '<', $out->toDateString())
        ->where('check_out_date', '>', $in->toDateString())
        ->get(['check_in_date', 'check_out_date']);

    $peak = 0;
    for ($day = $in->copy(); $day->lt($out); $day->addDay()) {
        $count = $bookings->filter(
            fn ($b) => $b->check_in_date->lte($day) && $b->check_out_date->gt($day)
        )->count();
        $peak = max($peak, $count);
    }

    return $peak;
}

private function newCode(): string
{
    return 'GOY-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
}
}