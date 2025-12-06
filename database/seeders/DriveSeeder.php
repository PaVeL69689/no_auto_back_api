<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DriveSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('drive')->insert([
            'drive' => 'передний',
            // 'email' => Str::random(10).'@example.com',
        ]);
        DB::table('drive')->insert([
            'drive' => 'задний',
            // 'email' => Str::random(10).'@example.com',
        ]);
        DB::table('drive')->insert([
            'drive' => 'полный',
            // 'email' => Str::random(10).'@example.com',
        ]);
    }
}
