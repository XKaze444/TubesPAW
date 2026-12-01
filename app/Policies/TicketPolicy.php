<?php

namespace App\Policies;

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

    // Edit dan hapus: hanya pemilik, dan hanya sebelum tiket diambil Pekerja
    public function update(User $user, Ticket $ticket): bool
    {
        return $ticket->user_id === $user->id
            && $ticket->status->canEditByUser();
    }

    public function delete(User $user, Ticket $ticket): bool
    {
        return $this->update($user, $ticket);
    }

    public function pay(User $user, Ticket $ticket): bool
{
    return $ticket->user_id === $user->id;
}
}