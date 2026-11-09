<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Wash extends Model
{
    protected $table = 'wash';

    public const MENUNGGU = 'menunggu';
    public const DICUCI = 'dicuci';
    public const SIAP = 'siap';
    public const DITOLAK = 'ditolak';

    // status, worker_id, dan rejection_reason sengaja tidak fillable:
    // hanya boleh diubah dari sisi server oleh pekerja atau admin.
    protected $fillable = ['user_id', 'catatan'];

    public static function labels(): array
    {
        return [
            self::MENUNGGU => 'Menunggu',
            self::DICUCI => 'Sedang Dicuci',
            self::SIAP => 'Siap Diambil',
            self::DITOLAK => 'Ditolak',
        ];
    }

    /** Tiga tahap yang tampil di status bar (Ditolak tidak termasuk). */
    public static function steps(): array
    {
        return array_slice(self::labels(), 0, 3, true);
    }

    public function label(): string
    {
        return self::labels()[$this->status] ?? $this->status;
    }

    /** 1 sampai 3 sesuai tahap, 0 untuk Ditolak. */
    public function step(): int
    {
        return match ($this->status) {
            self::MENUNGGU => 1,
            self::DICUCI => 2,
            self::SIAP => 3,
            default => 0,
        };
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function worker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'worker_id');
    }
}