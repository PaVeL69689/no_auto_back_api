<?php
// app/GraphQL/Types/CategoryType.php

namespace App\GraphQL\Types;

use App\Models\Marka;
use App\Models\Type as ModelsType;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;

class MarkType extends GraphQLType
{
    protected $attributes = [
        'name' => 'Mark',
        'description' => 'A mark type',
        'model' => Marka::class,
    ];

    public function fields(): array
    {
        return [
            'id' => [
                'type' => Type::nonNull(Type::int()),
                'description' => 'The id of the category',
            ],
            'name' => [
                'type' => Type::string(),
                'description' => 'The name mark of the card',
                'resolve' => function($root) {
                    // Если $root - это модель Category, обращаемся к свойству
                    return $root->type ?? $root['name'] ?? null;
                }
            ],
        ];
    }
}