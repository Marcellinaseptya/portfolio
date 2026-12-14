<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    private const ADMIN_NAME = 'Portfolio Admin';
    private const ADMIN_EMAIL = 'admin@portfolio.local';
    private const ADMIN_PASSWORD = 'Portofolio!2026Marcellina#Admin';

    public function run(): void
    {
        $existingAdmin = User::where('is_admin', true)->first();
        if ($existingAdmin && strcasecmp($existingAdmin->email, self::ADMIN_EMAIL) !== 0) {
            throw new RuntimeException('An admin account already exists. Update that account instead of creating another admin.');
        }

        User::updateOrCreate(['email' => self::ADMIN_EMAIL], [
            'name' => self::ADMIN_NAME,
            'password' => Hash::make(self::ADMIN_PASSWORD),
            'is_admin' => true,
        ]);
    }
}
