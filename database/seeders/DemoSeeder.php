<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Company;
use App\Models\ShortUrl;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');

        // ─────────────────────────────────────────────
        // 1. SuperAdmin (already exists from SuperAdminSeeder)
        // ─────────────────────────────────────────────
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name'       => 'Super Admin',
                'password'   => Hash::make('superadmin123'),
                'role'       => Role::SuperAdmin,
                'company_id' => null,
            ]
        );
        $this->command->info("✅ SuperAdmin: superadmin@example.com / superadmin123");

        // ─────────────────────────────────────────────
        // 2. Companies
        // ─────────────────────────────────────────────
        $sembark = Company::firstOrCreate(
            ['email' => 'hello@sembark.com'],
            ['name' => 'Sembark Tech']
        );

        $acme = Company::firstOrCreate(
            ['email' => 'info@acmecorp.com'],
            ['name' => 'Acme Corp']
        );

        $this->command->info("✅ Companies: Sembark Tech, Acme Corp");

        // ─────────────────────────────────────────────
        // 3. Sembark Tech — Admin
        // ─────────────────────────────────────────────
        $sembarkAdmin = User::firstOrCreate(
            ['email' => 'admin@sembark.com'],
            [
                'name'       => 'Sembark Admin',
                'password'   => $password,
                'role'       => Role::Admin,
                'company_id' => $sembark->id,
            ]
        );
        $this->command->info("✅ Sembark Admin: admin@sembark.com / password123");

        // ─────────────────────────────────────────────
        // 4. Sembark Tech — Member
        // ─────────────────────────────────────────────
        $sembarkMember = User::firstOrCreate(
            ['email' => 'member@sembark.com'],
            [
                'name'       => 'Sembark Member',
                'password'   => $password,
                'role'       => Role::Member,
                'company_id' => $sembark->id,
            ]
        );
        $this->command->info("✅ Sembark Member: member@sembark.com / password123");

        // ─────────────────────────────────────────────
        // 5. Sembark Tech — Sales
        // ─────────────────────────────────────────────
        $sembarkSales = User::firstOrCreate(
            ['email' => 'sales@sembark.com'],
            [
                'name'       => 'Sembark Sales',
                'password'   => $password,
                'role'       => Role::Sales,
                'company_id' => $sembark->id,
            ]
        );
        $this->command->info("✅ Sembark Sales: sales@sembark.com / password123");

        // ─────────────────────────────────────────────
        // 6. Sembark Tech — Manager
        // ─────────────────────────────────────────────
        $sembarkManager = User::firstOrCreate(
            ['email' => 'manager@sembark.com'],
            [
                'name'       => 'Sembark Manager',
                'password'   => $password,
                'role'       => Role::Manager,
                'company_id' => $sembark->id,
            ]
        );
        $this->command->info("✅ Sembark Manager: manager@sembark.com / password123");

        // ─────────────────────────────────────────────
        // 7. Acme Corp — Admin
        // ─────────────────────────────────────────────
        $acmeAdmin = User::firstOrCreate(
            ['email' => 'admin@acmecorp.com'],
            [
                'name'       => 'Acme Admin',
                'password'   => $password,
                'role'       => Role::Admin,
                'company_id' => $acme->id,
            ]
        );
        $this->command->info("✅ Acme Admin: admin@acmecorp.com / password123");

        // ─────────────────────────────────────────────
        // 8. Acme Corp — Member
        // ─────────────────────────────────────────────
        $acmeMember = User::firstOrCreate(
            ['email' => 'member@acmecorp.com'],
            [
                'name'       => 'Acme Member',
                'password'   => $password,
                'role'       => Role::Member,
                'company_id' => $acme->id,
            ]
        );
        $this->command->info("✅ Acme Member: member@acmecorp.com / password123");

        // ─────────────────────────────────────────────
        // 9. Sample Short URLs for Sembark
        // ─────────────────────────────────────────────
        $sembarkUrls = [
            ['user' => $sembarkMember, 'url' => 'https://sembark.com/travel-software/features/best-itinerary-builder'],
            ['user' => $sembarkMember, 'url' => 'https://sembark.com/pricing'],
            ['user' => $sembarkMember, 'url' => 'https://www.google.com/search?q=laravel+url+shortener'],
            ['user' => $sembarkSales,  'url' => 'https://sembark.com/travel-software/features/booking-engine'],
            ['user' => $sembarkSales,  'url' => 'https://sembark.com/contact'],
            ['user' => $sembarkManager,'url' => 'https://sembark.com/travel-software/features/trip-planner'],
            ['user' => $sembarkManager,'url' => 'https://github.com/laravel/laravel'],
        ];

        foreach ($sembarkUrls as $item) {
            ShortUrl::firstOrCreate(
                ['long_url' => $item['url'], 'user_id' => $item['user']->id],
                [
                    'company_id' => $sembark->id,
                    'short_code' => Str::random(6),
                    'hits'       => rand(0, 150),
                ]
            );
        }

        // ─────────────────────────────────────────────
        // 10. Sample Short URLs for Acme
        // ─────────────────────────────────────────────
        $acmeUrls = [
            ['user' => $acmeMember, 'url' => 'https://example.com/product/widget-pro'],
            ['user' => $acmeMember, 'url' => 'https://example.com/blog/how-to-use-widgets'],
            ['user' => $acmeMember, 'url' => 'https://stackoverflow.com/questions/tagged/laravel'],
        ];

        foreach ($acmeUrls as $item) {
            ShortUrl::firstOrCreate(
                ['long_url' => $item['url'], 'user_id' => $item['user']->id],
                [
                    'company_id' => $acme->id,
                    'short_code' => Str::random(6),
                    'hits'       => rand(0, 80),
                ]
            );
        }

        $this->command->info("✅ Sample Short URLs created (7 for Sembark, 3 for Acme)");

        // ─────────────────────────────────────────────
        // Summary
        // ─────────────────────────────────────────────
        $this->command->newLine();
        $this->command->info("╔══════════════════════════════════════════════════════════════╗");
        $this->command->info("║               ALL LOGIN CREDENTIALS                        ║");
        $this->command->info("╠══════════════════════════════════════════════════════════════╣");
        $this->command->info("║ ROLE         │ EMAIL                    │ PASSWORD          ║");
        $this->command->info("╠══════════════════════════════════════════════════════════════╣");
        $this->command->info("║ SuperAdmin   │ superadmin@example.com   │ superadmin123     ║");
        $this->command->info("║ Admin        │ admin@sembark.com        │ password123       ║");
        $this->command->info("║ Member       │ member@sembark.com       │ password123       ║");
        $this->command->info("║ Sales        │ sales@sembark.com        │ password123       ║");
        $this->command->info("║ Manager      │ manager@sembark.com      │ password123       ║");
        $this->command->info("║ Admin        │ admin@acmecorp.com       │ password123       ║");
        $this->command->info("║ Member       │ member@acmecorp.com      │ password123       ║");
        $this->command->info("╠══════════════════════════════════════════════════════════════╣");
        $this->command->info("║ Companies: Sembark Tech, Acme Corp                          ║");
        $this->command->info("╚══════════════════════════════════════════════════════════════╝");
    }
}
