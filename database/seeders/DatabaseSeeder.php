<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $this->call([
            CategorySeeder::class,
            StorySeeder::class,
            PartnerSeeder::class,
            SchoolSeeder::class,
            PersonSeeder::class,
            ProductSeeder::class,
            NeedSeeder::class,
            DonationSeeder::class,
            EventSeeder::class,
        ]);

        // As contas de demonstração e as factories pertencem ao desenvolvimento.
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        User::factory()->create([
            'name' => 'David Freitas',
            'email' => 'dvdfreitas@gmail.com',
            'password' => bcrypt('password'),
        ]);

        // geral@narotadospovos.org
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'geral@narotadospovos.org',
            'password' => bcrypt('bazar2026'),
        ]);
    }
}
