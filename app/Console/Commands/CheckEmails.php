<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Junges\Kafka\Facades\Kafka;

class CheckEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check:emails';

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
        $producer = Kafka::publish('kafka:9092')
            ->onTopic('mail-topic')
            // ->withKey('test-key-' . uniqid())
            ->withBody(json_encode(['type'=>'delete']))
            ->withHeaders()->withDebugEnabled(true);

        $producer->send();
    }
}
