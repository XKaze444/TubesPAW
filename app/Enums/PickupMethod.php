<?php

namespace App\Enums;

enum PickupMethod: string
{
    case AntarSendiri = 'antar_sendiri';
    case Dijemput     = 'dijemput';

    // Ongkir penjemputan, flat per tiket
    public const PICKUP_FEE = 7500;

    public function fee(): int
    {
        return $this === self::Dijemput ? self::PICKUP_FEE : 0;
    }
}