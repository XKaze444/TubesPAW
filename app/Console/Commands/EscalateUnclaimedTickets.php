<?php

namespace App\Console\Commands;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Services\TicketNotifier;
use Illuminate\Console\Command;

class EscalateUnclaimedTickets extends Command
{
    protected $signature = 'tickets:escalate-unclaimed';
    protected $description = 'Beri tahu admin tentang tiket yang belum diambil pekerja';

    public function handle(): int
    {
        $limit = now()->subMinutes(config('tickets.escalation_minutes'));

        $tickets = Ticket::where('status', TicketStatus::Menunggu->value)
            ->whereNull('worker_id')
            ->whereNull('escalated_at')
            // Hanya yang sudah dibayar, waktunya dihitung sejak pembayaran
            ->sudahMasuk()
            ->where('paid_at', '<=', $limit)
            ->get();

        $sent = 0;

        foreach ($tickets as $ticket) {
            // Klaim dulu lewat update bersyarat, supaya tidak terkirim dobel kalau command tumpang tindih
            $claimed = Ticket::whereKey($ticket->id)
                ->whereNull('escalated_at')
                ->update(['escalated_at' => now()]);

            if ($claimed) {
                TicketNotifier::escalated($ticket);
                $sent++;
            }
        }

        $this->info("{$sent} tiket dieskalasi.");

        return self::SUCCESS;
    }
}