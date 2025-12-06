<?php
// app/GraphQL/Types/CategoryType.php

namespace App\GraphQL\Types;

use App\Models\Category;
use App\Models\Drive;
use App\Models\Transmission;
use App\Models\Type as ModelsType;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;

class TransmissionType extends GraphQLType
{
    protected $attributes = [
        'name' => 'Transmission',
        'description' => 'A transmission type',
        'model' => Transmission::class,
    ];

    public function fields(): array
    {
        return [
            'id' => [
                'type' => Type::nonNull(Type::int()),
                'description' => 'The id of the category',
            ],
            'transmission' => [
                'type' => Type::string(),
                'description' => 'The transmission of the card',
                'resolve' => function($root) {
                    // Если $root - это модель Category, обращаемся к свойству
                    return $root->type ?? $root['transmission'] ?? null;
                }
            ],
            'created_at' => [
                'type' => Type::string(),
                'description' => 'Creation date',
            ],
            'updated_at' => [
                'type' => Type::string(),
                'description' => 'Update date',
            ],
        ];
    }
}