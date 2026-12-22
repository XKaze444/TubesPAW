<?php

namespace App\Models;
use App\Enums\PaymentStatus;
use App\Enums\PickupMethod;
use App\Enums\ServiceType;
use App\Enums\TicketStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;


class Ticket extends Model
{
    use SoftDeletes;

// Ticket.php
protected $guarded = ['id'];

protected function casts(): array
{
    return [
        'status'         => TicketStatus::class,
        'payment_status' => PaymentStatus::class,
        'type'           => ServiceType::class,
        'pickup_method'  => PickupMethod::class,
        'check_in_date'  => 'date',
        'check_out_date' => 'date',
        'paid_at'        => 'datetime',
        'taken_at'       => 'datetime',
        'started_at'     => 'datetime',
        'completed_at'   => 'datetime',
        'escalated_at'   => 'datetime',
        'rejected_at'    => 'datetime',
    ];
}

public function isPenitipan(): bool
{
    return $this->type === ServiceType::Penitipan;
}

public function canPay(): bool
{
    return $this->payment_status === PaymentStatus::BelumBayar
        && ! in_array($this->status, [TicketStatus::Ditolak, TicketStatus::Dibatalkan]);
}

// Tiket baru "masuk" (kelihatan staff) setelah dibayar. Tiket lama yang belum
// dibayar tapi sudah dipegang pekerja tetap dianggap masuk supaya tidak nyangkut.
public function sudahMasuk(): bool
{
    return $this->payment_status === PaymentStatus::Dibayar || $this->worker_id !== null;
}

public function scopeSudahMasuk(Builder $query): Builder
{
    return $query->where(function (Builder $q) {
        $q->where('payment_status', PaymentStatus::Dibayar->value)
          ->orWhereNotNull('worker_id');
    });
}

public function scopeBelumMasuk(Builder $query): Builder
{
    return $query->where('payment_status', PaymentStatus::BelumBayar->value)
        ->whereNull('worker_id');
}

public function scopeHistory(Builder $query): Builder
{
    return $query->where(function (Builder $q) {
        $q->where(fn (Builder $w) => $w
                ->where('payment_status', PaymentStatus::Dibayar->value)
                ->where('status', TicketStatus::Selesai->value))
          ->orWhereIn('status', [TicketStatus::Ditolak->value, TicketStatus::Dibatalkan->value]);
    });
}

public function scopeBerjalan(Builder $query): Builder
{
    return $query->whereNotIn('status', [TicketStatus::Ditolak->value, TicketStatus::Dibatalkan->value])
        ->where(function (Builder $q) {
            $q->where('payment_status', '!=', PaymentStatus::Dibayar->value)
              ->orWhere('status', '!=', TicketStatus::Selesai->value);
        });
}

public function user()    { return $this->belongsTo(User::class)->withTrashed(); }
public function worker()  { return $this->belongsTo(User::class, 'worker_id')->withTrashed(); }
public function cat()     { return $this->belongsTo(Cat::class); }
public function service() { return $this->belongsTo(Service::class); }

public function review()
{
    return $this->hasOne(Review::class);
}

public function canBeReviewed(): bool
{
    return $this->status === TicketStatus::Selesai
        && $this->payment_status === PaymentStatus::Dibayar
        && $this->worker_id !== null
        && $this->review === null;
}

// Langkah "Diambil" hanya ada untuk tiket yang dijemput pekerja
public function steps(): array
{
    $steps = TicketStatus::steps();

    if ($this->pickup_method !== PickupMethod::Dijemput) {
        unset($steps[TicketStatus::Diambil->value]);
    }

    return $steps;
}

public function step(): int
{
    $index = array_search($this->status->value, array_keys($this->steps()), true);

    return $index === false ? 0 : $index + 1;
}

public function isDijemput(): bool
{
    return $this->pickup_method === PickupMethod::Dijemput;
}
}