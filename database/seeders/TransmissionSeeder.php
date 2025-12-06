<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransmissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('transmission')->insert([
            'transmission' => 'автомат',
            // 'email' => Str::random(10).'@example.com',
        ]);
        DB::table('transmission')->insert([
            'transmission' => 'механика',
            // 'email' => Str::random(10).'@example.com',
        ]);
    }
}
