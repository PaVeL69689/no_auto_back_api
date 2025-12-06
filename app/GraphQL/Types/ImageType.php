<?php
// app/GraphQL/Types/CategoryType.php

namespace App\GraphQL\Types;

use App\Models\Engine;
use App\Models\Images;
use App\Models\Type as ModelsType;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;

class ImageType extends GraphQLType
{
    protected $attributes = [
        'name' => 'Image',
        'description' => 'A images type',
        'model' => Images::class,
    ];

    public function fields(): array
    {
        return [
            'id' => [
                'type' => Type::nonNull(Type::int()),
                'description' => 'The id of the engine',
            ],
            'image' => [
                'type' => Type::string(),
                'description' => 'The type of the engine',
            ],
        ];
    }
}