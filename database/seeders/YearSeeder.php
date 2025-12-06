<?php

namespace Database\Seeders;

use App\Models\Year;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class YearSeeder extends Seeder
{
    protected $fillable = ['year'];
    /**
     * Run the database seeds.
     */
    public function run(): void
    {   
        $id = 1;
        $year = 1981;
        while($year <= 2025){
            Year::firstOrCreate(['id'=> $id,'year'=> $year]);
            $year++;
            $id++;
        }
    }
}
