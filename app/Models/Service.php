<?php

namespace App\Models;

use App\Enums\ServiceType;
use App\Enums\TicketStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Service extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'type'      => ServiceType::class,
            'is_active' => 'boolean',
        ];
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    // Jumlah kucing yang menginap di kamar ini pada tanggal tertentu
    public function occupiedOn(Carbon $date): int
    {
        return $this->tickets()
            ->whereIn('status', [
                TicketStatus::Menunggu->value, TicketStatus::Diambil->value,
                TicketStatus::Dikerjakan->value, TicketStatus::Dieskalasi->value,
            ])
            ->whereDate('check_in_date', '<=', $date)
            ->whereDate('check_out_date', '>', $date)
            ->count();
    }

    // null = tanpa batas kapasitas
    public function slotsLeft(?Carbon $date = null): ?int
    {
        if ($this->capacity === null) {
            return null;
        }

        return max(0, $this->capacity - $this->occupiedOn($date ?? today()));
    }
}