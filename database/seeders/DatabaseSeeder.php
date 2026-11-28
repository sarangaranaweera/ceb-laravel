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
        User::updateOrCreate(
            ['email' => 'ranaweera@ceb.local'],
            [
                'name' => 'ranaweera',
                'password' => Hash::make('123'),
                'email_verified_at' => now(),
                'address' => 'Matara Area',
                'service_center' => 'DIKWELLA',
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@ceb.local'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        Artisan::call('ceb:import-legacy', ['--skip-bills' => true]);
    }
}