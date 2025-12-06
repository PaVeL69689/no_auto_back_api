<?php

namespace App\GraphQL\Types;

use App\Models\Modification;
use App\Models\Type as ModelsType;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;

class ModificationType extends GraphQLType
{
    protected $attributes = [
        'name' => 'Modification',
        'description' => 'A modification type',
        'model' => Modification::class,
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
                'description' => 'The title of the modification card',
                'resolve' => function($root) {
                    return $root->type ?? $root['title'] ?? null;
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