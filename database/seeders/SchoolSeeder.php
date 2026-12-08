<?php

namespace Database\Seeders;

use App\Models\School;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SchoolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // O nome identifica a escola: correr outra vez actualiza, não duplica.
        School::updateOrCreate(
            ['name' => 'Escola Sembé Djessi'],
            ['location' => 'Catió', 'country' => 'Guiné-Bissau'],
        );

        School::updateOrCreate(
            ['name' => 'Liceu Regional Areolino Cruz'],
            ['location' => 'Catió', 'country' => 'Guiné-Bissau'],
        );
    }
}
