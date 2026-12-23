<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;

class ExpireOrders extends Command
{
    protected $signature = 'orders:expire';

    protected $description = 'Tandai pesanan QRIS yang lewat batas waktu sebagai kedaluwarsa';

    public function handle(): int
    {
        Order::expireStale();
        $this->info('Pesanan kedaluwarsa diperbarui.');

        return self::SUCCESS;
    }
}
