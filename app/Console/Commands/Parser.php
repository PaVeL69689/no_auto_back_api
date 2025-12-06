<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Helpers\ParserMarkaAuto as HelpersParserMarkaAuto;
use App\Jobs\ProcessMarks;
use Illuminate\Support\Facades\Bus;

class Parser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:parser';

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
        $parser = new HelpersParserMarkaAuto();

        $html = $parser->fetchUrl('https://drom.ru/');

        if ($html) {
            // Парсинг HTML в DOM-объект
            $dom = $parser->parseHTML($html);
            

            $data = $parser->getElementsByClass($dom, 'frg44i6');

            $data = json_encode($data);

            ProcessMarks::dispatch($data);
            $this->info("command is complete");

        }
        return null;
    }
}
