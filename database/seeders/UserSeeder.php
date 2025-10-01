<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
            [
                'email' => 'iletisim@tugrulyildirim.com',
                'username' => 'tugrulyildirim'
            ],
            [
                'name' => 'Tuğrul Yıldırım',
                'email_verified_at' => now(),
                'is_active' => true,
                'is_admin' => true,
                'user_type' => 'super_admin',
                'password' => bcrypt('Y@z1l1m2024!!'),
                'remember_token' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        DB::table('users')->updateOrInsert(
            [
                'email' => 'info@checkersglobal.com',
                'username' => 'miranda'
            ],
            [
                'name' => 'Checkers Global',
                'email_verified_at' => now(),
                'is_active' => true,
                'is_admin' => true,
                'user_type' => 'admin',
                'password' => bcrypt('Ch3ck3rs2025!!'),
                'remember_token' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
