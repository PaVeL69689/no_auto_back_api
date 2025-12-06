<?php

namespace App\Console\Commands;

use App\Jobs\ProcessSendEmail;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;


class SendEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:email';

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
        try {
            $users = User::get();

            foreach($users as $user){
                ProcessSendEmail::dispatch($user->id);
            }
        }
        catch(\Exception $error){
            Log::channel('stderr')->error('ОШИБКА в send:email: ' . $error->getMessage());
            Log::channel('stderr')->error('Trace: ' . $error->getTraceAsString());
            throw $error; 
        }
    }
}
