<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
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

        User::factory()->create(['name' => 'Admin', 'email'=>'admin@admin.com','role'=>'admin']);
            $this->call([
        CategorySeeder::class,   // d'abord
        ProductSeeder::class,    // ensuite
    ]);

    }
}
