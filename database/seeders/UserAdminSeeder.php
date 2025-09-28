<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserAdminSeeder extends Seeder
{
    public function run(): void
    {
        // إضافة مستخدم تجريبي
        DB::table('users')->insert([
            'name' => 'Test User',
            'email' => 'user@test.com',
            'password' => Hash::make('12345678'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // إضافة أدمن تجريبي
        DB::table('admins')->insert([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => Hash::make('12345678'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
