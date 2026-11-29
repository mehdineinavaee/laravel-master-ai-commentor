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
        $this->call([
            SettingSeeder::class,
            FaqSeeder::class,
            PrivacySeeder::class,
            ProvinceSeeder::class,
            CitySeeder::class,
            ProvinceCapitalSeeder::class,
            NotificationSeeder::class,
            RoleSeeder::class,
            PermissionSeeder::class,
            PermissionRoleSeeder::class,
            DevelopmentSeeder::class,
        ]);
    }
}
