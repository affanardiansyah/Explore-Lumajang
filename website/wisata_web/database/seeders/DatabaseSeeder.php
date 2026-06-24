<?php

namespace Database\Seeders;

use App\Models\Kategori;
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
        User::query()->firstOrCreate(
            ['email' => 'admin@explorelumajang.test'],
            [
                'name' => 'Admin Explore Lumajang',
                'password' => 'password',
                'role' => 'admin',
            ],
        );

        Kategori::query()->firstOrCreate(
            ['slug' => 'gunung'],
            ['nama' => 'Gunung', 'deskripsi' => 'Destinasi pegunungan unggulan Lumajang.'],
        );

        Kategori::query()->firstOrCreate(
            ['slug' => 'pantai'],
            ['nama' => 'Pantai', 'deskripsi' => 'Destinasi pantai di Kabupaten Lumajang.'],
        );

        Kategori::query()->firstOrCreate(
            ['slug' => 'danau'],
            ['nama' => 'Danau', 'deskripsi' => 'Destinasi ranu dan danau alami Lumajang.'],
        );

        Kategori::query()->firstOrCreate(
            ['slug' => 'air-terjun'],
            ['nama' => 'Air Terjun', 'deskripsi' => 'Wisata air terjun untuk eksplorasi visual.'],
        );

        $this->call(DestinationSeeder::class);
    }
}
