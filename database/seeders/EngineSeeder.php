<?php

namespace Database\Seeders;

use App\Models\Engine;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EngineSeeder extends Seeder
{
    protected $fillable = ['id', 'type'];
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $models = [
            [
                'id' => 1,
                'engine' => 'Бензин',
            ],
            [
                'id' => 2,
                'engine' => 'Дизель',
            ],

        ];

        foreach($models as $model){

            Engine::firstOrCreate(['id'=> $model['id'], 'type'=> $model['engine']]);
        }
    }
}
