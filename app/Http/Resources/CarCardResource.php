<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class CarCardResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
         return [
            'id' => $this->id,
            'modelName' =>  $this->mark->name ." ".$this->model->model,
            'modelAge' => $this->year,
            'availability' => $this->availability,
            'price' => $this->price." Р",
            'description' => [$this->color->title],
            'specifications' => [$this->modification->title,$this->engine->type,  $this->drive->drive." привод"],
            'category'=> [$this->bodywork->bodywork, $this->transmission->transmission],
            'dataImg' => $this->images,
            'sign' => $this->sign,
            'mileage' => $this->mileage,
            'location' => $this->location,
            'user' => $this->user->name,
            'comment'=> $this->description,
        ];
    }
}
// url('storage/Contents/tixYrvQEe7T9ux0FPFqkknZM0vVjZuTmsNRpeg9s.jpg'),