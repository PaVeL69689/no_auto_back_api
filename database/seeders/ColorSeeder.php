<?php

namespace Database\Seeders;

use App\Models\Color;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ColorSeeder extends Seeder
{
    public $data = null;
    /**
     * Run the database seeds.
     */
    public function __construct($data) {
        $this->data =$data;
    }

    public function run(): void
    {
        $i = 0;
        foreach($this->data as $color){
            if($i < 10){
                $model = new Color;
                $model->title = $color['title'];
                $model->hash = $color['hash'];
                $model->save();
                $i++;
            }
            else{
                break;
            }

        }
    }
}
