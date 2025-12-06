<?php
// app/GraphQL/Types/CategoryType.php

namespace App\GraphQL\Types;


use App\Models\Models;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;

class ModelType extends GraphQLType
{
    protected $attributes = [
        'name' => 'Model',
        'description' => 'A category type',
        'model' => Models::class,
    ];

    public function fields(): array
    {
        return [
            'id' => [
                'type' => Type::nonNull(Type::int()),
                'description' => 'The id of the category',
            ],
            'model' => [
                'type' => Type::string(),
                'description' => 'The type of the category',
                'resolve' => function($root) {
                    // Если $root - это модель Category, обращаемся к свойству
                    return $root->type ?? $root['model'] ?? null;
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