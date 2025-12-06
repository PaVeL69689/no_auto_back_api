<?php

namespace App\GraphQL\Mutations;

use App\Models\CarCard;
use Exception;
use GraphQL\Type\Definition\Type;
use Illuminate\Support\Facades\Cache;
use Laravel\Sanctum\PersonalAccessToken;
use Rebing\GraphQL\Support\Mutation;
use Illuminate\Support\Str;
use Junges\Kafka\Facades\Kafka;

class SetRecomendation extends Mutation
{
    protected $attributes = [
        'name' => 'setRecomendation',
        'description' => 'Send recomendation to Kafka topic'
    ];

    public function type(): Type
    {
        return Type::nonNull(Type::string());
    }

    public function args(): array
    {
        return [
            'data' => [
                'name' => 'data',
                'type' => Type::nonNull(Type::string()),
                'description' => 'JSON data payload',
                'rules' => ['required']
            ],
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
            $cash = Cache::has('quest');
            if($cash){
                $data = Cache::get('quest');
                $data[] = CarCard::where('id', $args['data'])->first();
                Cache::put('quest', $data);
            }
            else {
                $data[] = CarCard::where('id', $args['data'])->first();
                Cache::put('quest', $data);
            }
            if(isset($args['token']) && $args['token'] != 'null'){
                $token = PersonalAccessToken::findToken($args['token']);
                $user = $token->tokenable;
            }
            if($user && count(Cache::get('quest')) >= 10){
            
                $correlationId = Str::uuid()->toString();
                $message = [
                    'type'=> 'recommendation_request',
                    'data'=> Cache::get('quest'),
                    'correlation_id' => $correlationId,
                    'timestamp' => now()->toISOString(),
                    'action' => 'setRecomenndation',
                    'user_id'=> $user->id,
                ];

                $producer = Kafka::publish('kafka:9092')
                    ->onTopic('first-topic')
                    // ->withKey('test-key-' . uniqid()) Добавляем ключ для лучшего контроля
                    ->withBody(json_encode($message))
                    ->withHeaders()->withDebugEnabled(true);

                $producer->send();
                Cache::forget('quest');
                return 'good';
            }
            else {
                return;
            }

        }
        catch(Exception $err){
            return $err->getMessage();
        }

    }
}