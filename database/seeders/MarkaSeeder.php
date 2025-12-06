<?php

namespace Database\Seeders;

use App\Models\Marka;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MarkaSeeder extends Seeder
{
    private $data;

    function __construct($data)
    {
        $this->data = json_decode($data);
    }
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach($this->data as $marka){
            $model = new Marka;
            $model->name = $marka;
            $model->save();
        }
    }
}
