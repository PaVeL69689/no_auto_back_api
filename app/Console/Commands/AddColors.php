<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Helpers\ParserMarkaAuto as HelpersParserMarkaAuto;
use App\Helpers\ParserColorAuto as HelpersParserColorAuto;
use Database\Seeders\ColorSeeder;


class AddColors extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:add-colors';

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
        $parser = new HelpersParserColorAuto();

        $html = $parser->fetchUrl('https://snipp.ru/handbk/html-colors?ysclid=mgmibfpci8692274710');

        if ($html) {
            $dom = $parser->parseHTML($html);
            
            $data = $parser->getElementsByClass($dom, 'pre');

            $r = [];
            $m = [];
            foreach($data as $color){

                $phash = strpos($color, '#');
                $prgb = strpos($color, 'rgb');

                if($phash === false){

                    if($prgb !== false){
                        $m['hash'] = $color;

                    }
                    else {
                        $m['title'] = $color;
 
                    }
                }

                if(isset($m['hash']) && isset($m['hash'])){
                    $r[] = $m;
                    $m = [];
                }

            }
            (new ColorSeeder($r))->run();
            $this->info("command is complete");
        }
    }
}
