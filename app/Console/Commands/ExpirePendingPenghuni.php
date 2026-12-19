<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class ExpirePendingPenghuni extends Command
{
    protected $signature = 'penghuni:expire-pending';

    protected $description = 'Menonaktifkan akun penghuni yang tidak membayar dalam 1x24 jam dan melepaskan kamar yang dipesan';

    public function handle(): int
    {
        $count = 0;

        User::query()
            ->where('role', 'penghuni')
            ->where('status_pendaftaran', 'pending')
            ->whereNotNull('payment_deadline')
            ->where('payment_deadline', '<', now())
            ->each(function (User $user) use (&$count) {
                $user->expireRegistration();
                $count++;
            });

        $this->info("Expired {$count} akun belum bayar.");

        return self::SUCCESS;
    }
}
