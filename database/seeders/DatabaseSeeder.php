<?php

namespace Database\Seeders;

use App\Models\categoria;
use App\Models\marca;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
categoria::factory()->count(10)->create();
marca::factory()->count(10)->create();
       // User::factory()->create([
           // categoria::factory()->count(10)->create(),
           // marca::factor()->count(10)->create(),

       // ]);
    }
}
