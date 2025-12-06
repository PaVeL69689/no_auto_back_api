<?php

namespace App\GraphQL\Types;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Type as GraphQLType;

class PaginationInfoType extends GraphQLType
{
    protected $attributes = [
        'name' => 'PaginationInfo',
    ];

    public function fields(): array
    {
        return [
            'total' => ['type' => Type::int()],
            'per_page' => ['type' => Type::int()],
            'current_page' => ['type' => Type::int()],
            'last_page' => ['type' => Type::int()],
            'has_next_page' => ['type' => Type::boolean()],
            'has_previous_page' => ['type' => Type::boolean()],
        ];
    }
}