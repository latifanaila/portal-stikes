<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = config('seeding.admin_password');
        $editorPassword = config('seeding.editor_password');

        if (blank($adminPassword) || blank($editorPassword)) {
            throw new RuntimeException('SEED_ADMIN_PASSWORD dan SEED_EDITOR_PASSWORD wajib diisi pada .env sebelum menjalankan seeder.');
        }

        User::query()->updateOrCreate(
            ['email' => 'admin@stikes.test'],
            [
                'name' => 'Admin STIKes Banua Sehat',
                'password' => $adminPassword,
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'editor@stikes.test'],
            [
                'name' => 'Editor STIKes Banua Sehat',
                'password' => $editorPassword,
                'role' => 'editor',
                'email_verified_at' => now(),
            ]
        );
    }
}
