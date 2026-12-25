<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Support\Phone;
use Illuminate\Console\Command;

class CreateAdmin extends Command
{
    protected $signature = 'academy:admin';

    protected $description = 'Create an admin account, or set a new password for an existing admin';

    public function handle(): int
    {
        $phone = Phone::normalize($this->ask('Phone number'));
        if (! $phone) {
            $this->error('Enter a full phone number, for example 0911 234 567.');

            return self::FAILURE;
        }

        $user = User::firstWhere('phone', $phone);
        if ($user && $user->role !== 'admin') {
            $this->error('This number already belongs to a client account.');

            return self::FAILURE;
        }

        $name = $user?->name ?? $this->ask('Name');
        $password = (string) $this->secret('Password (at least 10 characters)');
        if (! $name || mb_strlen($password) < 10 || $password !== $this->secret('Password again')) {
            $this->error('Nothing was saved. A name and two matching passwords of at least 10 characters are needed.');

            return self::FAILURE;
        }

        ($user ?? new User)->forceFill([
            'name' => $name, 'phone' => $phone, 'password' => $password, 'role' => 'admin', 'is_active' => true,
        ])->save();
        $this->info("Admin {$name} can log in with {$phone}.");

        return self::SUCCESS;
    }
}
