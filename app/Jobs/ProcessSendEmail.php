<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Junges\Kafka\Facades\Kafka;

class ProcessSendEmail implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    protected $userId;
    public function __construct($id)
    {
        $this->userId = $id;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $producer = Kafka::publish('kafka:9092')
            ->onTopic('mail-topic')
            ->withBody(json_encode(['type'=>'request','user'=>$this->userId]))
            ->withHeaders()->withDebugEnabled(true);

        $producer->send();
    }
}
