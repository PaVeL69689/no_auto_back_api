<?php
// app/GraphQL/Types/CategoryType.php

namespace App\GraphQL\Types;

use App\Models\Color;
use App\Models\Type as ModelsType;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;

class ColorType extends GraphQLType
{
    protected $attributes = [
        'name' => 'Color',
        'description' => 'A color type',
        'model' => Color::class,
    ];

    public function fields(): array
    {
        return [
            'id' => [
                'type' => Type::nonNull(Type::int()),
                'description' => 'The id of the category',
            ],
            'title' => [
                'type' => Type::string(),
                'description' => 'The title of the card',
                'resolve' => function($root) {
                    // Если $root - это модель Category, обращаемся к свойству
                    return $root->type ?? $root['title'] ?? null;
                }
            ],
            'hash' => [
                'type' => Type::string(),
                'description' => 'The hash of the card',
                'resolve' => function($root) {
                    // Если $root - это модель Category, обращаемся к свойству
                    return $root->type ?? $root['hash'] ?? null;
                }
            ],

        ];
    }
}