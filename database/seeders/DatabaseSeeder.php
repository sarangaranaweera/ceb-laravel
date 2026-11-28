<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = config('ceb.admin_password');

        if (filled($adminPassword)) {
            User::updateOrCreate(
                ['username' => config('ceb.admin_username')],
                [
                    'name' => 'Administrator',
                    'email' => config('ceb.admin_email'),
                    'password' => Hash::make($adminPassword),
                    'email_verified_at' => now(),
                    'is_admin' => true,
                ]
            );
        }

        if (config('ceb.seed_demo_contractor') && filled(config('ceb.demo_contractor_password'))) {
            User::updateOrCreate(
                ['email' => 'ranaweera@ceb.local'],
                [
                    'name' => 'ranaweera',
                    'username' => 'ranaweera',
                    'password' => Hash::make((string) config('ceb.demo_contractor_password')),
                    'email_verified_at' => now(),
                    'address' => 'Matara Area',
                    'service_center' => 'DIKWELLA',
                    'is_admin' => false,
                ]
            );
        }

        Artisan::call('ceb:import-legacy', ['--skip-bills' => true]);
    }
}