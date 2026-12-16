<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Services\TicketNotifier;
class ReviewController extends Controller
{
    public function store(Request $request, Ticket $ticket)
    {
        // Pastikan hanya pengguna yang bisa memberikan review
        abort_unless(
            $request->user()->hasRole('pengguna'),
            403
        );

        // Pastikan tiket milik pengguna yang sedang login
        abort_unless(
            (int) $ticket->user_id === (int) $request->user()->id,
            403
        );

        // Validasi rating dan komentar
        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($ticket, $request, $data) {

            $fresh = Ticket::lockForUpdate()->findOrFail($ticket->id);

            if (! $fresh->canBeReviewed()) {
                throw ValidationException::withMessages([
                    'rating' => 'Tiket ini tidak dapat diberikan ulasan.',
                ]);
            }

            Review::create([
                'ticket_id' => $fresh->id,
                'user_id' => $request->user()->id,
                'worker_id' => $fresh->worker_id,
                'rating' => $data['rating'],
                'comment' => $data['comment'] ?? null,
            ]);
        });

        TicketNotifier::reviewed($ticket->refresh(), (int) $data['rating']);

        return redirect()
            ->route('pengguna.history.index')
            ->with('success', 'Terima kasih! Ulasan berhasil dikirim.');
    }
}
