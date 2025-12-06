<?php

namespace App\GraphQL\Types;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Type as GraphQLType;

class PaginatedCardType extends GraphQLType
{
    protected $attributes = [
        'name' => 'PaginatedCard',
        'description' => 'Paginated list of cards'
    ];

    public function fields(): array
    {
        return [
            'data' => [
                'type' => Type::listOf(GraphQL::type('Card')),
                'description' => 'List of cards'
            ],
            'pagination' => [
                'type' => GraphQL::type('PaginationInfo'),
                'description' => 'Pagination metadata'
            ]
        ];
    }
}