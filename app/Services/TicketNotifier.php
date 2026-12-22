<?php

namespace App\Services;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;
use App\Notifications\TicketActivity;
use Illuminate\Support\Facades\Notification;

class TicketNotifier
{
    // Tiket baru dibayar -> admin + semua pekerja
    public static function newTicket(Ticket $ticket): void
    {
        self::send(
            self::staff(['admin', 'pekerja']),
            $ticket,
            'Tiket baru',
            "Tiket {$ticket->code} sudah dibayar dan menunggu pekerja.",
            except: $ticket->user,
        );
    }

    // Pembayaran untuk tiket yang sudah dipegang pekerja -> admin + pekerja itu
    public static function paid(Ticket $ticket): void
    {
        self::send(
            self::staff(['admin'])->push($ticket->worker),
            $ticket,
            'Pembayaran diterima',
            "Tiket {$ticket->code} sudah dibayar.",
            except: $ticket->user,
        );
    }

    // Pengguna membatalkan tiket -> admin
    public static function cancelled(Ticket $ticket): void
    {
        self::send(
            self::staff(['admin']),
            $ticket,
            'Tiket dibatalkan',
            "Tiket {$ticket->code} dibatalkan oleh pemiliknya.",
            except: $ticket->user,
        );
    }

    // Status berubah -> pemilik tiket; admin ikut tahu kalau yang mengubah pekerja
    public static function statusChanged(Ticket $ticket, ?User $actor = null): void
    {
        $ownerMessage = match ($ticket->status) {
            TicketStatus::Menunggu   => "Tiket {$ticket->code} kembali menunggu pekerja.",
            TicketStatus::Diambil    => "Pekerja sedang menjemput kucingmu (tiket {$ticket->code}).",
            TicketStatus::Dikerjakan => "Tiket {$ticket->code} sedang dikerjakan.",
            TicketStatus::Selesai    => "Tiket {$ticket->code} sudah selesai.",
            TicketStatus::Ditolak    => "Tiket {$ticket->code} ditolak"
                . ($ticket->rejection_reason ? ": {$ticket->rejection_reason}" : '.'),
            default => null,
        };

        if ($ownerMessage === null) {
            return;
        }

        self::send([$ticket->user], $ticket, 'Status tiket diperbarui', $ownerMessage, except: $actor);

        if ($actor?->hasRole('pekerja')) {
            self::send(
                self::staff(['admin']),
                $ticket,
                'Status tiket diperbarui',
                "{$actor->name} mengubah tiket {$ticket->code} menjadi {$ticket->status->name}.",
            );
        }
    }

    // Pengguna memberi ulasan -> pekerja yang mengerjakan
    public static function reviewed(Ticket $ticket, int $rating): void
    {
        self::send(
            [$ticket->worker],
            $ticket,
            'Ulasan baru',
            "Kamu dapat ulasan {$rating}/5 untuk tiket {$ticket->code}.",
        );
    }
// Tiket menunggu terlalu lama -> admin
public static function escalated(Ticket $ticket): void
{
    $minutes = max(1, (int) ($ticket->paid_at ?? $ticket->created_at)->diffInMinutes(now()));

    self::send(
        self::staff(['admin']),
        $ticket,
        'Tiket belum diambil',
        "Sudah {$minutes} menit, tiket {$ticket->code} belum diambil. Tugaskan pekerja sekarang.",
    );
}

// Admin menugaskan pekerja -> pekerja yang dipilih
public static function assigned(Ticket $ticket): void
{
    self::send(
        [$ticket->worker],
        $ticket,
        'Kamu ditugaskan',
        "Admin menugaskan tiket {$ticket->code} kepadamu.",
    );
}
    private static function staff(array $roles)
    {
        return User::role($roles)->get();
    }

    private static function send(iterable $recipients, Ticket $ticket, string $title, string $message, ?User $except = null): void
    {
        $users = collect($recipients)
            ->filter()
            ->unique('id')
            ->reject(fn (User $u) => $except && $u->id === $except->id);

        if ($users->isNotEmpty()) {
            Notification::send($users, new TicketActivity($ticket, $title, $message));
        }
    }
}