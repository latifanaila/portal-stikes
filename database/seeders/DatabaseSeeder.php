<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            SettingSeeder::class,
            StudyProgramSeeder::class,
            FacilitySeeder::class,
            UserSeeder::class,
            PostSeeder::class,
            PracticeSiteSeeder::class,
        ]);
    }
}
