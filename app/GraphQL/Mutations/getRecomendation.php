<?php

namespace App\GraphQL\Mutations;

use App\Jobs\ProcessRecommendationRequest;

use Exception;
use GraphQL\Type\Definition\Type;
use Illuminate\Support\Facades\Cache;
use Laravel\Sanctum\PersonalAccessToken;
use Rebing\GraphQL\Support\Mutation;


class GetRecomendation extends Mutation
{
    protected $attributes = [
        'name' => 'getRecomendation',
        'description' => 'Send recomendation to Kafka topic'
    ];

    public function type(): Type
    {
        return Type::nonNull(Type::string());
    }

    public function args(): array
    {
        return [
            'token' => [
                'name' => 'token',
                'type' => Type::nonNull(Type::string()),
                'description' => 'JSON data payload',
                'rules' => ['required']
            ],
        ];
    }

    public function resolve($root, $args)
    {
        try{
            $user = null;
            $token = PersonalAccessToken::findToken($args['token']);
            if(!$token){
                throw 'Invalid token';
                return;
            }

            $user = $token->tokenable;
            $correlationId = md5($args['token']);

            $cacheKey = "recommendation_{$correlationId}";

            if(Cache::has($cacheKey)){
                return json_encode(Cache::get($cacheKey));
            }

            Cache::put($cacheKey, [
                'status' => 'processing',
                'data' => null,
                'user_id' => $user->id,
                'created_at' => now()->toISOString(),
                'expires_at' => now()->addMinutes(5)->toISOString()
            ], 3600); 
            ProcessRecommendationRequest::dispatch($user->id, $cacheKey);

            return json_encode(['status'=> 'processing']);
        }
        catch(\Exception $error){
            throw $error->getMessage();
        }

    }


    
}

