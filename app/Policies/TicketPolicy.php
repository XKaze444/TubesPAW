<?php

namespace App\Policies;
use App\Enums\PaymentStatus;
use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('pengguna');
    }

    public function view(User $user, Ticket $ticket): bool
    {
        return $ticket->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('pengguna');
    }

// Edit: pemilik, belum diambil Pekerja, dan belum dibayar
public function update(User $user, Ticket $ticket): bool
{
    return $this->delete($user, $ticket)
        && $ticket->payment_status !== PaymentStatus::Dibayar;
}

// Batal/hapus: pemilik dan belum diambil Pekerja
public function delete(User $user, Ticket $ticket): bool
{
    return $ticket->user_id === $user->id
        && $ticket->status->canEditByUser();
}
    public function pay(User $user, Ticket $ticket): bool
{
    return $ticket->user_id === $user->id;
}
}