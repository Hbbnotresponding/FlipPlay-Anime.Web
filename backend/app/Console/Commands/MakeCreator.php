<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeCreator extends Command
{
    protected $signature = 'flipplay:make-creator {email}';

    protected $description = 'Promosikan akun terdaftar menjadi creator FlipPlay';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();
        if ($user === null) {
            $this->error('Akun tidak ditemukan. Daftarkan akun terlebih dahulu.');

            return self::FAILURE;
        }

        $user->update(['role' => 'creator']);
        $this->info("{$user->email} sekarang memiliki role creator.");

        return self::SUCCESS;
    }
}
