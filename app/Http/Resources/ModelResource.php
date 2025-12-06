<?php

namespace App\Http\Resources;

use App\Models\Bodywork;
use App\Models\Color;
use App\Models\Drive;
use App\Models\Engine;
use App\Models\Transmission;
use App\Models\Type;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ModelResource extends JsonResource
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
            'id' => $this->id,
            'mark' => $this->name,
            'models' => $this->models,
            'category' => Type::get(),
            // 'models' => $this->models ? $this->models->pluck('model') : [],

        ];
        
    }
}
