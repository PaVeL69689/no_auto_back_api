<?php

namespace App\Console\Commands;

use App\Http\Resources\CarCardResource;
use App\Models\CarCard;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Junges\Kafka\Facades\Kafka;
use Illuminate\Support\Facades\Cache;



class ConsumerComand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:consumer-comand';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {

    $cons = Kafka::consumer(['response-topic'], 'laravel-api-response-group', 'kafka:9092')
        ->withOptions([
            'auto.offset.reset' => 'latest',
            'enable.auto.commit' => 'false',
            'max.poll.interval.ms' => '300000',
        ])
        ->withHandler(function($message, $consumer) {
            try 
            {
                $data = json_decode($message->getBody());

                if (!isset($data->correlation_id)) {
                    Log::warning('Missing correlation_id in response', ['data' => $data]);
                    return;
                }

                $cacheKey = $data->correlation_id;
                    if(isset($data->cards) && !empty($data->cards)){
                        $id = null;
                        $cards = [];
                        foreach($data->cards as $card){
                            if($card->id != $id){
                                $find = CarCard::where('id', $card->id)->first();
                                if(isset($find) && !empty($find)){
                                    $cards[] = new CarCardResource($find);
                                }
                                $id = $card->id;
                            }
                            else {
                                continue;
                            }
                        }
                        
                        Cache::put($cacheKey, [
                            'status' => 'complete',
                            'data' => $cards,
                            'created_at' => now()->toISOString(),
                            'expires_at' => now()->addMinutes(5)->toISOString()
                        ] , 3600);
                        $consumer->commit($message);
   
                    }
                    else {
                        Cache::forget($cacheKey);
                    }            
            }
            catch(Exception $error){
                Log::info('error', [
                    'message' => $message->getBody(),
                    'error' => $error->getMessage()
                ]);
            }
        })->build();
        $cons->consume();
    }
}
