<?php 

    namespace App\Helpers;

    use DOMDocument;
    use DOMXPath;

    class ParserColorAuto {

        
        public function fetchUrl($url) {
            $ch = curl_init();
            

            curl_setopt_array($ch, [
                CURLOPT_URL => $url,                    // URL для запроса
                CURLOPT_RETURNTRANSFER => true,         // Возвращать результат вместо вывода
                CURLOPT_FOLLOWLOCATION => true,         // Следовать перенаправлениям
                CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',  // Установить User-Agent
                CURLOPT_TIMEOUT => 30,                  // Таймаут запроса 30 секунд
                CURLOPT_SSL_VERIFYPEER => false         // Отключить проверку SSL сертификата
            ]);
            
            $html = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($httpCode === 200) {
                return $html;
            }
            
            return null;
        }
        

        public function parseHTML($html) {
            
            $dom = new DOMDocument();


            libxml_use_internal_errors(true);
            $dom->loadHTML($html);
            libxml_clear_errors();
            return $dom;
        }

        
        public function getElementsByClass($dom, $className) {
            
            $xpath = new DOMXPath($dom);

            $query = "//*[contains(concat(' ', normalize-space(@class), ' '), ' $className ')]";
            
            $elements = $xpath->query($query);
            
            $result = [];
            $i = 1;
            foreach ($elements as $element) {
                // $result[] = [
                //     'tag' => $element->tagName,
                //     'text' => trim($element->textContent),
                //     'html' => $dom->saveHTML($element),
                //     'class' => $element->getAttribute('class'),
                // ];

                $result[$i] = trim($element->textContent);
                $i++;
            
            }
            
            return $result;
        }
        


    }