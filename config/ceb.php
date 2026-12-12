<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Public logo (must exist under public/; Linux is case-sensitive)
    |--------------------------------------------------------------------------
    */

    'logo_path' => 'images/ceb.JPG',

    /*
    |--------------------------------------------------------------------------
    | Administrator (database seeder only)
    |--------------------------------------------------------------------------
    |
    | Set ADMIN_PASSWORD in .env before running `php artisan db:seed`.
    | Do not commit real passwords to version control.
    |
    */

    'admin_username' => env('ADMIN_USERNAME', 'admin'),

    'admin_email' => env('ADMIN_EMAIL', 'admin@ceb.local'),

    'admin_password' => env('ADMIN_PASSWORD'),

    'seed_demo_contractor' => (bool) env('SEED_DEMO_CONTRACTOR', false),

    'demo_contractor_password' => env('DEMO_CONTRACTOR_PASSWORD'),

];