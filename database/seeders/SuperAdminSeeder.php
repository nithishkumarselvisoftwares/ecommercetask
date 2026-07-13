<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'nithishkumar@admin.com')],
            [
                'name' => env('ADMIN_NAME', 'Super Admin'),
                'phone_number' => env('ADMIN_PHONE_NUMBER', '9876543210'),
                'password' => Hash::make(env('ADMIN_PASSWORD', 'Admin@123')),
                'role' => User::ROLE_SUPER_ADMIN,
                'account_status' => User::STATUS_ACTIVE,
                'email_verified_at' => now(),
            ],
        );
    }
}
