<?php

namespace App\Enums;

enum TicketStatus: string {
    case Menunggu   = 'menunggu';
    case Diambil    = 'diambil';
    case Dikerjakan = 'dikerjakan';
    case Selesai    = 'selesai';
    case Ditolak    = 'ditolak';
    case Dibatalkan = 'dibatalkan';
    case Dieskalasi = 'dieskalasi';

    public function canEditByUser(): bool
    {
        return in_array($this, [self::Menunggu, self::Dieskalasi]);
    }

    public static function steps(): array
{
    return [
        self::Menunggu->value   => 'Menunggu',
        self::Diambil->value    => 'Diambil',
        self::Dikerjakan->value => 'Dikerjakan',
        self::Selesai->value    => 'Selesai',
    ];
}
}


