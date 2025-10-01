<?php 

    function esc_html(string $text): string {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }

    function read_csv_rows(string $path): array{
        $results = [];

        if (is_file($path) === false){
            return [];
        }
        $fp = fopen($path, 'rb');
        
        if ($fp === false){
            return [];
        }
        while (!feof($fp)){
            $result = fgetcsv($fp);
            if ($result === false){
                continue;
            }
            $results[] = $result;
            

        }
        fclose($fp);
        return($results);
    }

    

?>