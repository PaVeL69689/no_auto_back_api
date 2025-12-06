<?php
// app/GraphQL/Types/CategoryType.php

namespace App\GraphQL\Types;

use App\Models\Type as ModelsType;
use App\Models\User;
use GraphQL\Type\Definition\Type;
use Illuminate\Support\Facades\Auth;
use Rebing\GraphQL\Support\Type as GraphQLType;

class UserType extends GraphQLType
{
    protected $attributes = [
        'name' => 'User',
        'description' => 'A user type',
        'model' => User::class,
    ];

    public function fields(): array
    {
        return [
            'id' => [
                'type' => Type::nonNull(Type::int()),
                'description' => 'The id of the category',
            ],
            'name' => [
                'type' => Type::string(),
                'description' => 'The name of the card',
                'resolve' => function($root) {
                    // Если $root - это модель Category, обращаемся к свойству
                    return $root->type ?? $root['name'] ?? null;
                },
                'resolve' => function($root) {
                    // Проверяем авторизацию через Sanctum
                    if (!Auth::guard('sanctum')->check()) {
                        return null; // Неавторизованным не показываем
                    }
                    return $root->name;
                }
            ],
            'avatar' => [
                'type' => Type::string(),
                'description' => 'The avatar of the user',
                'resolve' => function($root) {
                    // Если $root - это модель Category, обращаемся к свойству
                    return $root->type ?? $root['avatar'] ?? null;
                }
            ],
            'background' => [
                'type' => Type::string(),
                'description' => 'The background of the user',
                'resolve' => function($root) {
                    // Если $root - это модель Category, обращаемся к свойству
                    return $root->type ?? $root['background'] ?? null;
                }
            ],
            'location' => [
                'type' => Type::string(),
                'description' => 'The location of the user',
                'resolve' => function($root) {
                    // Проверяем авторизацию через Sanctum
                    if (!Auth::guard('sanctum')->check()) {
                        return null; // Неавторизованным не показываем
                    }
                    
                    return $root->location;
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