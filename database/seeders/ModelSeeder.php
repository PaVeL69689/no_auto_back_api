<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $models = [
            [
                'id' => 1,
                'model' => 'Skyline',
                'mark_id' => '12',
            ],
            [
                'id' => 2,
                'model' => 'Figaro',
                'mark_id' => '12',
            ],
            [
                'id' => 3,
                'model' => 'Juke',
                'mark_id' => '12',
            ],
            [
                'id' => 4,
                'model' => 'Dieselweltrekord GT',
                'mark_id' => '13',
            ],
            [
                'id' => 5,
                'model' => ' Aero GT',
                'mark_id' => '13',
            ],
            [
                'id' => 6,
                'model' => 'Corsa Moon',
                'mark_id' => '13',
            ],
        ];

        foreach($models as $model){
            DB::table('models')->insert([
                'id' => $model['id'],
                'model' => $model['model'],
                'mark_id' => $model['mark_id'],
            ]);
        }
    }
}
