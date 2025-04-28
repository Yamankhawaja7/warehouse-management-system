<?php

namespace Database\Seeders;

use App\Enums\AdminRole;
use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run()
    {
        $superAdmin = Admin::firstOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name' => 'super admin',
                'phone' => '+963947676566',
                'password' => Hash::make('12345678'),
                'role' => 'SuperAdmin',
                'status' => true,
                'is_fixed' => true,
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('تم إنشاء حساب السوبر أدمن بنجاح!');
    }
}