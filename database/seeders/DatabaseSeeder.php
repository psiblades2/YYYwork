<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Skate;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Skate::create(['model' => 'Bauer Vapor', 'size' => 40, 'quantity' => 5]);
        Skate::create(['model' => 'CCM Jetspeed', 'size' => 41, 'quantity' => 3]);
        Skate::create(['model' => 'Bauer Supreme', 'size' => 42, 'quantity' => 4]);
        Skate::create(['model' => 'CCM Tacks', 'size' => 43, 'quantity' => 2]);
    }
}