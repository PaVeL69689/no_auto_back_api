<?php

namespace Database\Seeders;

use App\Models\Modification;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ModificationSeeder extends Seeder
{
    protected $fillable = ['id','title'];
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'id'=>1,
                'mode'=>'155 л.с. (2.0 MT)',
            ],
            [
                'id'=>2,
                'mode'=>'200 л.с. (2.5 MT)',
            ],
            [
                'id'=>3,
                'mode'=>'155 л.с. (2.0 MT)',
            ],
        ];
        foreach($data as $mode){
            Modification::firstOrCreate(['id'=> $mode['id'], 'title'=>$mode['mode']]);
        }
    }
}
