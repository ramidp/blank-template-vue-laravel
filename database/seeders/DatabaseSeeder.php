<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // First admin from .env (ADMIN_NAME, ADMIN_EMAIL, ADMIN_PASSWORD). Skipped when the values are empty.
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (filled($email) && filled($password)) {
            User::updateOrCreate(
                ['email' => mb_strtolower($email)],
                [
                    'name' => env('ADMIN_NAME') ?: 'Admin',
                    'password' => $password,
                    'is_admin' => true,
                    'role' => User::ROLE_ADMIN,
                ],
            );
        } else {
            $this->command?->warn('ADMIN_EMAIL / ADMIN_PASSWORD are empty in .env: no admin user was created.');
        }

        $this->call([
            ServiceSeeder::class,
            TestimonialSeeder::class,
            FaqSeeder::class,
            TeamMemberSeeder::class,
            PostSeeder::class,
        ]);
    }
}
