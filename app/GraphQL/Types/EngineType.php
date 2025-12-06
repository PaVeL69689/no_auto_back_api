<?php
// app/GraphQL/Types/CategoryType.php

namespace App\GraphQL\Types;

use App\Models\Engine;
use App\Models\Type as ModelsType;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;

class EngineType extends GraphQLType
{
    protected $attributes = [
        'name' => 'Engine',
        'description' => 'A engine type',
        'model' => Engine::class,
    ];

    public function fields(): array
    {
        return [
            'id' => [
                'type' => Type::nonNull(Type::int()),
                'description' => 'The id of the engine',
            ],
            'type' => [
                'type' => Type::string(),
                'description' => 'The type of the engine',
                'resolve' => function($root) {
                    return $root->type ?? $root['type'] ?? null;
                }
            ],
        ];
    }
}