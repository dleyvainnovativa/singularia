<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // The single boutique manager. Override via .env before seeding:
        //   SEED_MANAGER_EMAIL, SEED_MANAGER_PASSWORD, SEED_MANAGER_NAME
        $email = env('SEED_MANAGER_EMAIL', 'admin@singularia.mx');

        User::updateOrCreate(
            ['email' => $email],
            [
                'name'              => env('SEED_MANAGER_NAME', 'Singularia'),
                'password'          => Hash::make(env('SEED_MANAGER_PASSWORD', 'password')),
                'email_verified_at' => now(),
            ]
        );
    }
}
