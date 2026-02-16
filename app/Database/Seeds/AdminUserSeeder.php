<?php

namespace App\Database\Seeds;

use App\Models\UserModel;
use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        $users = new UserModel();

        $existing = $users->where('role', 'admin')->first();

        if ($existing) {
            return;
        }

        $users->insert([
            'username' => 'Admin',
            'email' => 'admin@gophp.local',
            'role' => 'admin',
            'password_hash' => password_hash('Admin@123', PASSWORD_DEFAULT),
            'gender' => 'other',
            'mobile' => '9876543210',
            'is_active' => 1,
            'terms_accepted_at' => Time::now()->toDateTimeString(),
            'ip_address' => '127.0.0.1',
            'email_verified_at' => Time::now()->toDateTimeString(),
        ]);
    }
}
