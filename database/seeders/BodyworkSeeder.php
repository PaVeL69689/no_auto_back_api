<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BodyworkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bodyworks = ["седан", "хэтчбек", "универсал","купе", "минивэн", "пикап"];
        foreach($bodyworks as $bodywork){
            DB::table('bodywork')->insert([
            'bodywork' => $bodywork
        ]);
        }
    }
}