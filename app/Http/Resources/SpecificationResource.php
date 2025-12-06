<?php

namespace App\Http\Resources;

use App\Models\Bodywork;
use App\Models\Color;
use App\Models\Drive;
use App\Models\Engine;
use App\Models\Transmission;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SpecificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [

        ];  
    }
}
