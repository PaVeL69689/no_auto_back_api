<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Junges\Kafka\Facades\Kafka;
use Illuminate\Support\Facades\Cache;

class ProcessRecommendationRequest implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public $userId;
    public $correlationId;

    /**
     * Create a new job instance.
     */
    public function __construct($userId, $correlationId)
    {
        $this->userId = $userId;
        $this->correlationId = $correlationId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $producer = Kafka::publish('kafka:9092')
                ->onTopic('first-topic')
                ->withBody(json_encode([
                    'user_id' => (string)$this->userId,
                    'correlation_id' => $this->correlationId,
                    'timestamp' => now()->toISOString(),
                    'action' => 'getRecomendation',
                ]))->withConfigOptions([
                        'acks' => 1 
                ])->send();
        }
        catch(\Exception $error){
            $cacheKey = $this->correlationId;
                Cache::put($cacheKey, [
                    'status' => 'error',
                    'error' => 'Kafka connection failed',
                    'user_id' => $this->userId,
                    'created_at' => now()->toISOString()
                ], 300);
            throw $error->getMessage();
        }
    }
}
