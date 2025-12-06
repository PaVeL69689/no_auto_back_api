<?php


namespace App\GraphQL\Queries;

use App\Models\CarCard;
use GraphQL\Type\Definition\Type;
use Illuminate\Support\Facades\Auth;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Query;
use GraphQL\Type\Definition\ResolveInfo;
use Closure;

class CardsQuery extends Query
{
    protected $attributes = [
        'name' => 'Cards',
    ];

    public function type(): Type
    {
        return Type::listOf(GraphQL::type('Card'));
    }

    public function args(): array
    {
        return [
            'page' => [
                'name' => 'page',
                'type' => Type::int(),
                'defaultValue' => 1,
                'description' => 'Page number'
            ],
            'per_page' => [
                'name' => 'per_page',
                'type' => Type::int(),
                'defaultValue' => 20,
                'description' => 'Items per page'
            ],
            'id' => [
                'name' => 'id',
                'type' => Type::int(),
            ],
            'category_id' => [
                'name'=> 'category_id',
                'type'=> Type::int(),
            ],
            'category' => [
                'name'=> 'category',
                'type'=> Type::string(),
            ],
            'model_id' => [
                'name'=> 'model',
                'type'=> Type::int(),
            ],
            'model' => [
                'name'=> 'model',
                'type'=> Type::string(),
            ],
            'drive_id' => [
                'name'=> 'drive',
                'type'=> Type::int(),
            ],
            'drive' => [
                'name'=> 'drive',
                'type'=> Type::string(),
            ],
            'transmission_id' => [
                'name'=> 'transmission',
                'type'=> Type::int(),
            ],
            'transmission' => [
                'name'=> 'transmission',
                'type'=> Type::string(),
            ],
            'color_id' => [
                'name'=> 'color',
                'type'=> Type::int(),
            ],
            'color' => [
                'name'=> 'color',
                'type'=> Type::string(),
            ],
            'sign' => [
                'name'=> 'sign',
                'type'=> Type::boolean(),
            ],
            'mark_id' => [
                'name'=> 'mark',
                'type'=> Type::int(),
            ],
            'mark' => [
                'name'=> 'mark',
                'type'=> Type::string(),
            ],
            'engine_id' => [
                'name'=> 'engine',
                'type'=> Type::int(),
            ],
            'engine' => [
                'name'=> 'engine',
                'type'=> Type::string(),
            ],
            'mileage' => [
                'name'=> 'mileage',
                'type'=> Type::float(),
            ],
            'year' => [
                'name'=> 'year',
                'type'=> Type::int(),
            ],
            'description' => [
                'name'=> 'description',
                'type'=> Type::string(),
            ],
            'price' => [
                'name'=> 'price',
                'type'=> Type::float(),
            ],
            'modification_id' => [
                'name'=> 'modification',
                'type'=> Type::int(),
            ],
            'modification' => [
                'name'=> 'modification',
                'type'=> Type::string(),
            ],
            'complectation_id' => [
                'name'=> 'complectation',
                'type'=> Type::int(),
            ],
            'availability' => [
                'name'=> 'availability',
                'type'=> Type::string(),
            ],
            'user_id' => [
                'name'=> 'user',
                'type'=> Type::int(),
            ],
            'user' => [
                'name'=> 'user',
                'type'=> Type::string(),
            ],
            'location' => [
                'name'=> 'location',
                'type'=> Type::string(),
            ],
        ];
    }

    public function resolve($root, array $args, $context, ResolveInfo $info, Closure $getSelectFields)
    {
        $query = CarCard::with([
            'category',
            'model',
            'drive',
            'transmission',
            'color',
            'mark',
            'engine',
            'modification',
            'user',
            'images',
        ]); 
        
        $fields = $getSelectFields();

        return $query->paginate(
        $args['per_page'] ?? 10,
        ['*'],
        'page',
        $args['page'] ?? 1
    );
    }
}