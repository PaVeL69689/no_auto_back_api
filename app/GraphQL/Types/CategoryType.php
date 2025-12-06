<?php
// app/GraphQL/Types/CategoryType.php

namespace App\GraphQL\Types;

use App\Models\Category;
use App\Models\Type as ModelsType;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;

class CategoryType extends GraphQLType
{
    protected $attributes = [
        'name' => 'Category',
        'description' => 'A category type',
        'model' => ModelsType::class,
    ];

    public function fields(): array
    {
        return [
            'id' => [
                'type' => Type::nonNull(Type::int()),
                'description' => 'The id of the category',
            ],
            'type' => [
                'type' => Type::string(),
                'description' => 'The type of the category',
                'resolve' => function($root) {
                    // Если $root - это модель Category, обращаемся к свойству
                    return $root->type ?? $root['type'] ?? null;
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