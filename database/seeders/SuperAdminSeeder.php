<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;

class SuperAdminSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $now      = Carbon::now();
        $password = Hash::make('superadmin123');
        $driver   = DB::getDriverName();

        // Using raw SQL as required by the assignment
        if ($driver === 'mysql') {
            DB::statement("
                INSERT INTO users (name, email, password, role, company_id, created_at, updated_at)
                VALUES (?, ?, ?, 'superadmin', NULL, ?, ?)
                ON DUPLICATE KEY UPDATE updated_at = VALUES(updated_at)
            ", ['Super Admin', 'superadmin@example.com', $password, $now, $now]);
        } else {
            // SQLite compatible (for tests)
            DB::statement("
                INSERT OR IGNORE INTO users (name, email, password, role, company_id, created_at, updated_at)
                VALUES (?, ?, ?, 'superadmin', NULL, ?, ?)
            ", ['Super Admin', 'superadmin@example.com', $password, $now, $now]);
        }

        $this->command->info('SuperAdmin created: superadmin@example.com / superadmin123');
    }
}