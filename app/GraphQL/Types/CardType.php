<?php
// app/GraphQL/Types/UserType.php

namespace App\GraphQL\Types;

use App\Models\CarCard;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Type as GraphQLType;

class CardType extends GraphQLType
{
    protected $attributes = [
        'name' => 'Card',
        'description' => 'Car is Card type',
        'model' => CarCard::class,
    ];

    public function fields(): array
    {
        return [
            'id' => [
                'type' => Type::nonNull(Type::int()),
                'description' => 'The id of the card',
            ],
            'category_id' => [
                'type' => Type::nonNull(Type::int()),
                'description' => 'The category of the card',
            ],
            'category' => [
                'type' => GraphQL::type('Category'),
                'description' => 'The category of the card',
                'resolve' => function($root) {

                    if ($root->relationLoaded('category')) {
                        return $root->category;
                    }
                    

                    if (is_string($root->category)) {
                        return json_decode($root->category, true);
                    }
                    

                    return $root->category;
                }
            ],
            'model_id' => [
                'type' => Type::nonNull(Type::int()),
                'description' => 'The model of the card',
            ],
            'model' => [
                'type' => GraphQL::type('Model'),
                'description' => 'The category of the card',
                'resolve' => function($root) {

                    if ($root->relationLoaded('model')) {
                        return $root->model;
                    }
                    

                    if (is_string($root->model)) {
                        return json_decode($root->model, true);
                    }
                    

                    return $root->model;
                }
            ],
            'drive_id' => [
                'type' => Type::nonNull(Type::int()),
                'description' => 'The drive of the card',
            ],
            'drive' => [
                'type' => GraphQL::type('Drive'),
                'description' => 'The drive of the card',
                'resolve' => function($root) {

                    if ($root->relationLoaded('drive')) {
                        return $root->drive;
                    }
                    

                    if (is_string($root->model)) {
                        return json_decode($root->drive, true);
                    }
                    

                    return $root->drive;
                }
            ],
            'transmission_id' => [
                'type' => Type::nonNull(Type::int()),
                'description' => 'The transmission of the card',
            ],
            'transmission' => [
                'type' => GraphQL::type('Transmission'),
                'description' => 'The transmission of the card',
                'resolve' => function($root) {

                    if ($root->relationLoaded('transmission')) {
                        return $root->transmission;
                    }
                    

                    if (is_string($root->model)) {
                        return json_decode($root->transmission, true);
                    }
                    

                    return $root->transmission;
                }
            ],
            'color_id' => [
                'type' => Type::nonNull(Type::int()),
                'description' => 'The color of the card',
            ],
            'color' => [
                'type' => GraphQL::type('Color'),
                'description' => 'The transmission of the card',
                'resolve' => function($root) {

                    if ($root->relationLoaded('color')) {
                        return $root->color;
                    }
                    

                    if (is_string($root->color)) {
                        return json_decode($root->color, true);
                    }
                    

                    return $root->color;
                }
            ],
            'sign' => [
                'type' => Type::nonNull(Type::boolean()),
                'description' => 'The sign of the card',
            ],
            'mark_id' => [
                'type' => Type::nonNull(Type::int()),
                'description' => 'The mark of the card',
            ],
            'mark' => [
                'type' => GraphQL::type('Mark'),
                'description' => 'The mark of the card',
                'resolve' => function($root) {

                    if ($root->relationLoaded('mark')) {
                        return $root->mark;
                    }
                    

                    if (is_string($root->mark)) {
                        return json_decode($root->mark, true);
                    }
                    

                    return $root->mark;
                }
            ],
            'engine_id' => [
                'type' => Type::nonNull(Type::int()),
                'description' => 'The engine of the card',
            ],
            'engine' => [
                'type' => GraphQL::type('Engine'),
                'description' => 'The engine of the card',
                'resolve' => function($root) {

                    if ($root->relationLoaded('engine')) {
                        return $root->engine;
                    }
                    

                    if (is_string($root->engine)) {
                        return json_decode($root->engine, true);
                    }
                    

                    return $root->engine;
                }
            ],
            'mileage' => [
                'type' => Type::nonNull(Type::float()),
                'description' => 'The mileage of the card',
            ],
            'year' => [
                'type' => Type::nonNull(Type::int()),
                'description' => 'The year of the card',
            ],
            'description' => [
                'type' => Type::nonNull(Type::string()),
                'description' => 'The description of the card',
            ],
            'price' => [
                'type' => Type::nonNull(Type::float()),
                'description' => 'The price of the card',
            ],
            'modification_id' => [
                'type' => Type::nonNull(Type::int()),
                'description' => 'The modification of the card',
            ],
            'modification' => [
                'type' => GraphQL::type('Modification'),
                'description' => 'The modification of the card',
                'resolve' => function($root) {

                    if ($root->relationLoaded('modification')) {
                        return $root->modification;
                    }
                    

                    if (is_string($root->modification)) {
                        return json_decode($root->modification, true);
                    }
                    

                    return $root->modification;
                }
            ],
            'complectation_id' => [
                'type' => Type::nonNull(Type::int()),
                'description' => 'The complectation of the card',
            ],
            'availability' => [
                'type' => Type::nonNull(Type::string()),
                'description' => 'The availability of the card',
            ],
            'user_id' => [
                'type' => Type::nonNull(Type::int()),
                'description' => 'The user of the card',
            ],
            'user' => [
                'type' => GraphQL::type('User'),
                'description' => 'The user of the card',
                'resolve' => function($root) {

                    if ($root->relationLoaded('user')) {
                        return $root->user;
                    }
                    

                    if (is_string($root->user)) {
                        return json_decode($root->user, true);
                    }
                    

                    return $root->user;
                }
            ],
            'location' => [
                'type' => Type::nonNull(Type::string()),
                'description' => 'The location of the card',
            ],
            'bodywork_id' => [
                'type' => Type::nonNull(Type::int()),
                'description' => 'The user of the card',
            ],
            'bodywork' => [
                'type' => GraphQL::type('Bodywork'),
                'description' => 'The user of the card',
                'resolve' => function($root) {

                    if ($root->relationLoaded('bodywork')) {
                        return $root->bodywork;
                    }
                    

                    if (is_string($root->bodywork)) {
                        return json_decode($root->bodywork, true);
                    }
                    

                    return $root->bodywork;
                }
            ],
            'images' => [
                'type' => Type::listOf(GraphQL::type('Image')),
                'description' => 'The images of the car',
                'resolve' => function($root) {
                    if ($root->relationLoaded('images')) {
                        return $root->images;
                    }
                    
                    // Иначе загружаем отношение
                    return $root->images;
                }
            ],
        ];
    }
}