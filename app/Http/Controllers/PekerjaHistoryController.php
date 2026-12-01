<?php

namespace App\Http\Controllers;

use App\Enums\TicketStatus;
use App\Models\Ticket;

class PekerjaHistoryController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with(['cat', 'service', 'user'])
            ->where('worker_id', auth()->id())
            ->where('status', TicketStatus::Selesai->value)
            ->latest('completed_at')
            ->paginate(10);

        return view('pekerja.history', compact('tickets'));
    }
}