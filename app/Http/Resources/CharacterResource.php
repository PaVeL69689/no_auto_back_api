<?php

namespace App\Http\Resources;

use App\Models\Bodywork;
use App\Models\Color;
use App\Models\Drive;
use App\Models\Engine;
use App\Models\Transmission;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CharacterResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public static $wrap = null;
    public function toArray(Request $request): array
    {
        return [
            'color' => Color::get()->map(function($color){
                return [
                    'id' => $color->id,
                    'title' => $color->title,
                    'hash' => $color->hash
                ];
            }),
            'drive' => Drive::get()->map(function($drive){
                return [
                    'id' => $drive->id,
                    'drive' => $drive->drive,
                ];
            }),
            'transmission' => Transmission::get()->map(function($transmission){
                return [
                    'id' => $transmission->id,
                    'transmission' => $transmission->transmission,
                ];
            }),
            'bodywork' => Bodywork::get()->map(function($bodywork){
                return [
                    'id' => $bodywork->id,
                    'bodywork' => $bodywork->bodywork,
                ];
            }),
            'engine' => Engine::get()->map(function($engine){
                return [
                    'id' => $engine->id,
                    'engine' => $engine->type,
                ];
            }),
        ];
        
    }
}
