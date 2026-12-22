<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use App\Enums\PaymentStatus;
use App\Enums\PickupMethod;
use App\Enums\ServiceType;
use App\Enums\TicketStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use App\Services\TicketNotifier;


class TodoController extends Controller
{
    // samakan dengan nilai enum status di tabel tickets
    private const MENUNGGU   = 'menunggu';
private const DIKERJAKAN = 'dikerjakan';
private const DIAMBIL    = 'diambil';
public function index(Request $request)
{
    $isAdmin = auth()->user()->hasRole('admin');

    $status  = TicketStatus::tryFrom((string) $request->query('status'));
    $type    = ServiceType::tryFrom((string) $request->query('jenis'));
    $metode  = PickupMethod::tryFrom((string) $request->query('metode'));
    $payment = PaymentStatus::tryFrom((string) $request->query('pembayaran'));
    $search  = trim((string) $request->query('search'));
    $tanggalMulai = $request->query('tanggal_mulai');
    $tanggalMulai = $request->query('tanggal_mulai');
    $tanggalAkhir = $request->query('tanggal_akhir');

    $request->validate([
        'tanggal_mulai' => ['nullable', 'date'],
        'tanggal_akhir' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
    ]);

    // Urutan hanya untuk admin. Kosong = urutan bawaan (prioritas status)
    $sort = $isAdmin && in_array($request->query('urutkan'), [
    'terbaru',
    'terlama',
    'kucing_az',
    'kucing_za',
    ], true)
    ? $request->query('urutkan')
    : null;

    // Filter pekerja: id pekerja, atau "none" untuk tiket yang belum punya pekerja
    $workers      = User::role('pekerja')->orderBy('name')->get(['id', 'name']);
    $pekerjaParam = (string) $request->query('pekerja');
    $pekerja      = null;

    if ($pekerjaParam === 'none') {
        $pekerja = 'none';
    } elseif (ctype_digit($pekerjaParam) && $workers->contains('id', (int) $pekerjaParam)) {
        $pekerja = $pekerjaParam;
    }

    $tickets = Ticket::with(['user', 'cat', 'service', 'worker'])
        ->sudahMasuk()
        // Pekerja hanya melihat tiket yang masih aktif, admin melihat semuanya
        ->when(! $isAdmin, fn ($q) => $q->whereIn('status', [
            self::MENUNGGU, self::DIAMBIL, self::DIKERJAKAN,
        ]))
        ->when($status, fn ($q, $v) => $q->where('status', $v->value))
        ->when($type, fn ($q, $v) => $q->where('type', $v->value))
        ->when($metode, fn ($q, $v) => $q->where('pickup_method', $v->value))
        ->when($payment, fn ($q, $v) => $q->where('payment_status', $v->value))
        ->when($tanggalMulai, fn ($q) =>
            $q->whereDate('created_at', '>=', $tanggalMulai)
        )
        ->when($tanggalAkhir, fn ($q) =>
            $q->whereDate('created_at', '<=', $tanggalAkhir)
        )
        ->when($pekerja === 'none', fn ($q) => $q->whereNull('worker_id'))
        ->when($pekerja !== null && $pekerja !== 'none', fn ($q) => $q->where('worker_id', (int) $pekerja))
        ->when($search !== '', function ($q) use ($search) {
            $like = '%' . $search . '%';

            $q->where(function ($w) use ($like) {
                $w->where('code', 'like', $like)
                  ->orWhere('contact_name', 'like', $like)
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $like))
                  ->orWhereHas('cat', fn ($k) => $k->where('name', 'like', $like));
            });
        })
        // Bawaan: yang perlu ditangani lebih dulu tampil di atas, lalu yang paling lama
        // Urutan bawaan berdasarkan prioritas status
        ->when($sort === null, fn ($q) => $q->orderByRaw("CASE status
            WHEN 'menunggu' THEN 1
            WHEN 'diambil' THEN 2
            WHEN 'dikerjakan' THEN 3
            WHEN 'dieskalasi' THEN 4
            ELSE 5 END"))

        // Sorting berdasarkan nama kucing
        ->when($sort === 'kucing_az', fn ($q) =>
            $q->orderBy(
                \App\Models\Cat::select('name')
                    ->whereColumn('cats.id', 'tickets.cat_id'),
                'asc'
            )
        )
        ->when($sort === 'kucing_za', fn ($q) =>
            $q->orderBy(
                \App\Models\Cat::select('name')
                    ->whereColumn('cats.id', 'tickets.cat_id'),
                'desc'
            )
        )

        // Sorting berdasarkan waktu tiket
        ->when($sort === 'terbaru', fn ($q) =>
            $q->orderBy('created_at', 'desc')->orderBy('id', 'desc')
        )
        ->when($sort === 'terlama', fn ($q) =>
            $q->orderBy('created_at', 'asc')->orderBy('id', 'asc')
        )

        ->paginate(10)
        ->withQueryString();

    // Opsi filter status: hanya status yang dipakai. Pekerja hanya melihat status aktif.
    $statusOptions = $isAdmin
        ? [
            TicketStatus::Menunggu,
            TicketStatus::Diambil,
            TicketStatus::Dikerjakan,
            TicketStatus::Selesai,
            TicketStatus::Ditolak,
            TicketStatus::Dieskalasi,
        ]
        : [TicketStatus::Menunggu, TicketStatus::Diambil, TicketStatus::Dikerjakan];

    return view('todo', [
        'tickets'       => $tickets,
        'statusOptions' => $statusOptions,
        'workers'       => $workers,
        'filters'       => [
            'status'     => $status?->value,
            'jenis'      => $type?->value,
            'metode'     => $metode?->value,
            'pembayaran' => $payment?->value,
            'pekerja'    => $pekerja,
            'search'     => $search,
            'urutkan'    => $sort,
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_akhir' => $tanggalAkhir,
        ],
    ]);
}

    public function take(Request $request, Ticket $ticket)
    {
        // Update dengan syarat status masih "menunggu", supaya dua pekerja
        // yang menekan tombol bersamaan tidak mengambil tiket yang sama.
        // Tiket "Dijemput": pekerja menjemput kucingnya dulu, statusnya Diambil.
        // Tiket "Antar sendiri": kucing sudah di petshop, langsung Dikerjakan.
        $dijemput = $ticket->pickup_method === PickupMethod::Dijemput;

        $attrs = [
            'status'     => $dijemput ? self::DIAMBIL : self::DIKERJAKAN,
            'worker_id'  => $request->user()->id,
            'taken_at'   => now(),
            'updated_at' => now(),
        ];

        if (! $dijemput) {
            $attrs['started_at'] = now();
        }

        $updated = Ticket::whereKey($ticket->id)
            ->where('status', self::MENUNGGU)
            ->where('payment_status', PaymentStatus::Dibayar->value)
            ->whereNull('worker_id')
            ->update($attrs);

        if (! $updated) {
            return back()->with('status', "Tiket {$ticket->code} belum dibayar atau sudah diambil pekerja lain.");
        }
TicketNotifier::statusChanged($ticket->refresh(), $request->user());
        return back()->with('status', $dijemput
            ? "Tiket {$ticket->code} diambil, statusnya sekarang Diambil. Jemput kucingnya, lalu ubah ke Dikerjakan setelah tiba di petshop."
            : "Tiket {$ticket->code} diambil, statusnya sekarang Sedang Dikerjakan.");
    }

    public function assign(Request $request, Ticket $ticket)
{
    $data = $request->validate([
        'worker_id' => ['required', 'integer'],
    ], [
        'worker_id.required' => 'Pilih pekerja dulu.',
    ]);

    $worker = User::role('pekerja')->findOrFail($data['worker_id']);

    // Sama seperti take(): dijemput -> Diambil, antar sendiri -> Dikerjakan
    $dijemput = $ticket->pickup_method === PickupMethod::Dijemput;

    $attrs = [
        'status'     => $dijemput ? self::DIAMBIL : self::DIKERJAKAN,
        'worker_id'  => $worker->id,
        'taken_at'   => now(),
        'updated_at' => now(),
    ];

    if (! $dijemput) {
        $attrs['started_at'] = now();
    }

    // Update bersyarat: gagal kalau tiket keburu diambil pekerja lain
    $updated = Ticket::whereKey($ticket->id)
        ->where('status', self::MENUNGGU)
        ->where('payment_status', PaymentStatus::Dibayar->value)
        ->whereNull('worker_id')
        ->update($attrs);

    if (! $updated) {
        return back()->with('status', "Tiket {$ticket->code} belum dibayar, sudah diambil, atau statusnya berubah.");
    }

    $ticket->refresh();

    TicketNotifier::statusChanged($ticket, $request->user()); // kabari pemilik tiket
    TicketNotifier::assigned($ticket);                         // kabari pekerja

    return back()->with('status', "Tiket {$ticket->code} ditugaskan ke {$worker->name}.");
}


public function edit(Ticket $ticket)
    {
        abort_unless($ticket->sudahMasuk(), 404);
        $this->abortIfLocked($ticket);

        $ticket->load(['user', 'cat', 'service', 'worker']);

        return view('todo.edit', [
            'ticket'   => $ticket,
            'workers'  => User::role('pekerja')->orderBy('name')->get(),
            'statuses' => $this->statusOptions($ticket),
        ]);
    }

    public function update(Request $request, Ticket $ticket)
    {
        abort_unless($ticket->sudahMasuk(), 404);
        $this->abortIfLocked($ticket);

        $allowed = collect($this->statusOptions($ticket))->map(fn ($s) => $s->value)->all();

        $data = $request->validate([
            'status'    => ['required', Rule::in($allowed)],
            'worker_id' => [
                Rule::requiredIf(in_array($request->input('status'), ['diambil', 'dikerjakan', 'selesai'], true)),
                'nullable',
                function ($attribute, $value, $fail) {
                    if ($value && ! User::role('pekerja')->whereKey($value)->exists()) {
                        $fail('Pekerja yang dipilih tidak valid.');
                    }
                },
            ],
            'notes'            => ['nullable', 'string', 'max:1000'],
            'rejection_reason' => ['required_if:status,ditolak', 'nullable', 'string', 'max:500'],
        ], [
            'status.in'                    => 'Status yang dipilih tidak valid.',
            'worker_id.required'           => 'Pilih pekerja untuk status ini.',
            'rejection_reason.required_if' => 'Alasan penolakan wajib diisi.',
        ]);

        $new = TicketStatus::from($data['status']);

        $attrs = [
            'status'           => $new,
            'worker_id'        => $data['worker_id'] ?? null,
            'notes'            => $data['notes'] ?? null,
            'taken_at'         => $ticket->taken_at,
            'started_at'       => $ticket->started_at,
            'completed_at'     => null,
            'rejection_reason' => null,
            'rejected_at'      => null,
            'rejected_by'      => null,
        ];

        if ($new === TicketStatus::Menunggu) {
            $attrs['worker_id']  = null;
            $attrs['taken_at']   = null;
            $attrs['started_at'] = null;
        }

        if (in_array($new, [TicketStatus::Diambil, TicketStatus::Dikerjakan, TicketStatus::Selesai], true)) {
            $attrs['taken_at'] = $ticket->taken_at ?? now();
        }

        if ($new === TicketStatus::Diambil) {
            $attrs['started_at'] = null;
        }

        if (in_array($new, [TicketStatus::Dikerjakan, TicketStatus::Selesai], true)) {
            $attrs['started_at'] = $ticket->started_at ?? now();
        }

        if ($new === TicketStatus::Selesai) {
            $attrs['completed_at'] = $ticket->completed_at ?? now();
        }

        if ($new === TicketStatus::Ditolak) {
            $attrs['rejection_reason'] = $data['rejection_reason'];
            $attrs['rejected_at']      = now();
            $attrs['rejected_by']      = $request->user()->id;
        }

        $ticket->update($attrs);

if ($ticket->wasChanged('status')) {
    TicketNotifier::statusChanged($ticket, $request->user());
}

        return redirect()->route('todo.index')
            ->with('status', "Tiket {$ticket->code} diperbarui.");
    }

    // Tiket yang sudah selesai atau ditolak tidak boleh diedit lagi
    private function abortIfLocked(Ticket $ticket): void
    {
        abort_if(
            in_array($ticket->status, [TicketStatus::Selesai, TicketStatus::Ditolak], true),
            403,
            'Tiket yang sudah selesai atau ditolak tidak dapat diedit.'
        );
    }

    // Status yang boleh dipilih admin di form edit (+ status tiket saat ini)
    private function statusOptions(Ticket $ticket): array
    {
        $options = [
            TicketStatus::Menunggu,
            TicketStatus::Diambil,
            TicketStatus::Dikerjakan,
            TicketStatus::Selesai,
            TicketStatus::Ditolak,
        ];

        // "Diambil" hanya berlaku untuk tiket yang dijemput
        if ($ticket->pickup_method !== PickupMethod::Dijemput) {
            $options = array_values(array_filter($options, fn ($s) => $s !== TicketStatus::Diambil));
        }

        if (! in_array($ticket->status, $options, true)) {
            array_unshift($options, $ticket->status);
        }

        return $options;
    }

    public function destroy(Ticket $ticket)
    {
        abort_unless($ticket->sudahMasuk(), 404);
        $ticket->delete();

        return back()->with('status', "Tiket {$ticket->code} dihapus.");
    }

public function show(Ticket $ticket)
{
    abort_unless($ticket->sudahMasuk(), 404);

    $ticket->load(['user', 'cat', 'service', 'worker']);

    $workers = collect();

    if (auth()->user()->hasRole('admin')) {
        $busy = Ticket::whereIn('status', [self::DIAMBIL, self::DIKERJAKAN])
            ->whereNotNull('worker_id')
            ->selectRaw('worker_id, count(*) as total')
            ->groupBy('worker_id')
            ->pluck('total', 'worker_id');

        $workers = User::role('pekerja')->orderBy('name')->get(['id', 'name'])
            ->each(fn ($w) => $w->active_tickets = $busy[$w->id] ?? 0)
            ->sortBy('active_tickets')
            ->values();
    }

    return view('todo.show-groom', compact('ticket', 'workers'));
}

public function updateStatus(Request $request, Ticket $ticket)
{
    $data = $request->validate([
        'status' => ['required', Rule::in([
            TicketStatus::Dikerjakan->value,
            TicketStatus::Selesai->value,
            TicketStatus::Ditolak->value,
        ])],
        'rejection_reason' => ['required_if:status,' . TicketStatus::Ditolak->value, 'nullable', 'string', 'max:500'],
    ], [
        'rejection_reason.required_if' => 'Alasan pembatalan wajib diisi.',
    ]);

    $updated = DB::transaction(function () use ($ticket, $data) {
        $fresh = Ticket::lockForUpdate()->findOrFail($ticket->id);

        abort_unless($fresh->worker_id === auth()->id(), 403, 'Tiket ini bukan tiketmu.');
        abort_unless(
            in_array($fresh->status, [TicketStatus::Diambil, TicketStatus::Dikerjakan], true),
            422,
            'Status tiket ini sudah tidak bisa diubah.'
        );

        $new = TicketStatus::from($data['status']);

        if ($new === TicketStatus::Selesai && $fresh->status === TicketStatus::Diambil) {
            throw ValidationException::withMessages([
                'status' => 'Kucing masih dalam penjemputan. Ubah ke Dikerjakan dulu sebelum diselesaikan.',
            ]);
        }

        if ($new === TicketStatus::Selesai && $fresh->isPenitipan() && $fresh->check_out_date->gt(today())) {
            throw ValidationException::withMessages([
                'status' => 'Penitipan baru bisa diselesaikan pada atau setelah tanggal keluar.',
            ]);
        }

        $fresh->update(match ($new) {
            TicketStatus::Dikerjakan => [
                'status'     => $new,
                'started_at' => $fresh->started_at ?? now(),
            ],
            TicketStatus::Selesai => [
                'status'       => $new,
                'completed_at' => now(),
            ],
            TicketStatus::Ditolak => [
                'status'           => $new,
                'rejection_reason' => $data['rejection_reason'],
                'rejected_at'      => now(),
                'rejected_by'      => auth()->id(),
            ],
        });
        return $fresh;
    });
    TicketNotifier::statusChanged($updated, $request->user());

    return back()->with('status', 'Status tiket diperbarui.');
}

}