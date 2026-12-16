<?php

namespace App\Console\Commands;

use App\Enums\ServiceType;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use Illuminate\Console\Command;

class CompleteBoardingTickets extends Command
{
    protected $signature = 'tickets:complete-boarding';
    protected $description = 'Selesaikan tiket penitipan yang sudah melewati tanggal keluar';

public function handle(): int
{
    $tickets = Ticket::with('user')
        ->where('type', ServiceType::Penitipan->value)
        ->whereIn('status', [TicketStatus::Diambil->value, TicketStatus::Dikerjakan->value])
        ->whereDate('check_out_date', '<=', today())
        ->get();

    foreach ($tickets as $ticket) {
        $ticket->update(['status' => TicketStatus::Selesai, 'completed_at' => now()]);
        \App\Services\TicketNotifier::statusChanged($ticket);
    }

    $this->info("{$tickets->count()} tiket penitipan diselesaikan.");

    return self::SUCCESS;
}
}