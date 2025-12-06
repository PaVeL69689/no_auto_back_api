<?php

namespace Database\Seeders;

use App\Models\Announcement_imgs;
use App\Models\CarCard;
use App\Models\Images;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Factories\Factory;

class DemonstSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CarCard::factory()->count(1000)->create();
        $cards = CarCard::get();

        $modelImg = new Images;
        foreach($cards as $card){
            $modelImg = new Images;
            $modelImg->image = 'Contents/audi.jpg';
            $modelImg->save();

            $modelRelation = new Announcement_imgs;
            $modelRelation->announcement_id = $card->id;
            $modelRelation->image_id = Images::select('id')->orderByDesc('created_at')->first()->id;
            $modelRelation->save();
        }   
        
    }
}
