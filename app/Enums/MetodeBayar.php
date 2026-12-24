<?php

namespace App\Enums;

enum MetodeBayar: string
{
    case Tunai = 'tunai';
    case Qris = 'qris';

    public function label(): string
    {
        return $this === self::Tunai ? 'Tunai' : 'QRIS';
    }
}
