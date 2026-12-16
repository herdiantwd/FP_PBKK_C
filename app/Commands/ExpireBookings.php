<?php

namespace App\Commands;

use App\Services\BookingService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class ExpireBookings extends BaseCommand
{
    protected $group = 'TIKETIN';
    protected $name = 'bookings:expire';
    protected $description = 'Batalkan booking kedaluwarsa dan kembalikan reservasi stok.';

    public function run(array $params)
    {
        $expired = (new BookingService())->expireDue();

        CLI::write('Booking expired: ' . $expired, 'green');
    }
}
