<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        
        // Brisanje svih podataka iz tabele
        DB::table('complaints')->truncate();
        DB::table('users')->truncate();
        
        // ubacivanje podatka 
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => 'Novisad1',
            'role' => 'admin',
        ]);

    }
}
