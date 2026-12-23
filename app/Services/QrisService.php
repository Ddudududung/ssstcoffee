<?php

namespace App\Services;

class QrisService
{
    /**
     * shortcut: payment gateway provider is undecided in the PRD, so the QRIS
     * payload is a local placeholder until a real gateway is wired here.
     */
    public function create(string $orderCode, int $amount): string
    {
        return 'SSST-QRIS|' . $orderCode . '|' . $amount;
    }
}
