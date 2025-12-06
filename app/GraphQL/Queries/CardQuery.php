<?php
// app/GraphQL/Queries/CardByIdQuery.php

namespace App\GraphQL\Queries;

use App\Models\CarCard;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Query;

class CardQuery extends Query
{
    protected $attributes = [
        'name' => 'Card',
    ];

    public function type(): Type
    {
        return GraphQL::type('Card');
    }

    public function args(): array
    {
        return [
            'id' => [
                'name' => 'id',
                'type' => Type::nonNull(Type::int()),
                'description' => 'ID of the card',
            ],
        ];
    }

    public function resolve($root, $args)
    {
        return CarCard::with([
            'category',
            'model', 
            'mark',
            'drive',
            'transmission',
            'bodywork',
            'color',
            'modification',
            'engine',
            'user',
            'images',
            'bodywork',
        ])->findOrFail($args['id']);
    }
}