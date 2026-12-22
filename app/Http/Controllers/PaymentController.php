<?php

namespace App\Http\Controllers;
use App\Enums\TicketStatus;
use App\Enums\PaymentStatus;
use App\Models\Ticket;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use App\Services\TicketNotifier;

class PaymentController extends Controller
{
    public function show(Ticket $ticket)
    {
        Gate::authorize('pay', $ticket);
    
        if (! $ticket->canPay()) {
            return redirect()->route('pengguna.tickets.show', $ticket)
                ->with('error', 'Tiket ini tidak bisa dibayar.');
        }

        $ticket->load(['cat', 'service']);

        return view('pengguna.tickets.pay', compact('ticket'));
    }

public function pay(Ticket $ticket)
{
    Gate::authorize('pay', $ticket);

    $alreadyPaid = false;

    $paid = DB::transaction(function () use ($ticket, &$alreadyPaid) {
        $fresh = Ticket::lockForUpdate()->findOrFail($ticket->id);

        if ($fresh->payment_status === PaymentStatus::Dibayar) {
            $alreadyPaid = true;
            return $fresh;
        }

        abort_unless($fresh->canPay(), 422, 'Tiket ini tidak bisa dibayar.');

        $fresh->update([
            'payment_status' => PaymentStatus::Dibayar,
            'paid_at'        => now(),
        ]);

        return $fresh;
    });
if (! $alreadyPaid) {
    // Tiket baru masuk antrean setelah dibayar
    $paid->worker_id === null
        ? TicketNotifier::newTicket($paid)
        : TicketNotifier::paid($paid);
}
    $target = $paid->status === TicketStatus::Selesai
        ? route('pengguna.history.index', ['jenis' => $paid->isPenitipan() ? 'penitipan' : 'grooming'])
        : route('pengguna.tickets.index');

    return redirect($target)->with(
        'success',
        $alreadyPaid ? 'Tiket ini sudah dibayar sebelumnya.' : 'Pembayaran berhasil. tinggal tunggu pekerja ya~'
    );
}
}