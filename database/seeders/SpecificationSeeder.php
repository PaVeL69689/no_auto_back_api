<?php

namespace Database\Seeders;

use App\Models\Specification;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SpecificationSeeder extends Seeder
{
    protected $fillable = ['id', 'model_id','mark_id','year_id','drive_id','transmission_id','bodywork_id','engine_id'];
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'id'=> 1,
                'name'=> 'nisan skyline',
                'model_id' => 1,
                'mark_id' => 12,
                'year_id' => 34,
                'drive_id' => 2,
                'transmission_id' => 1,
                'bodywork_id' => 1,
                'engine_id' => 1,
            ],
            [
                'id'=> 2,
                'name'=> 'nisan Figaro',
                'model_id' => 2,
                'mark_id' => 12,
                'year_id' => 11,
                'drive_id' => 1,
                'transmission_id' => 1,
                'bodywork_id' => 4,
                'engine_id' => 1,
            ],
            [
                'id'=> 3,
                'name'=> 'nisan Juke',
                'model_id' => 3,
                'mark_id' => 12,
                'year_id' => 34,
                'drive_id' => 1,
                'transmission_id' => 1,
                'bodywork_id' => 7,
                'engine_id' => 1,
            ],
            [
                'id'=> 4,
                'name'=> 'nisan Juke',
                'model_id' => 3,
                'mark_id' => 12,
                'year_id' => 42,
                'drive_id' => 1,
                'transmission_id' => 1,
                'bodywork_id' => 7,
                'engine_id' => 1,
            ],
        ];
        foreach($data as $car){
            Specification::firstOrCreate([
                'id'=> $car['id'], 
                'model_id'=> $car['model_id'], 
                'mark_id'=> $car['mark_id'], 
                'year_id'=> $car['year_id'],
                'drive_id'=> $car['drive_id'],
                'transmission_id' => $car['transmission_id'],
                'bodywork_id'=> $car['bodywork_id'],
                'engine_id'=> $car['engine_id'],
            ]);
        }
    }
}
