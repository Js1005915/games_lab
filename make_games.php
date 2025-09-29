<?php 

    $games = array(["name" => "Minecraft", "console" => "Playstation", "price" => 25],
    ["name" => "Assasains Creed", "console" => "Xbox", "price" => 70],
   ["name" => "Sea of Thieves", "console" => "PC", "price" => 50],
    ["name" => "Pay Day 2", "console" => "Switch", "price" => 45],
    );
    $gamespath = __DIR__ . DIRECTORY_SEPARATOR . "games";

    if ($gamespath === false){
        mkdir($gamespath, 0755);
    }

    $csvpath = __DIR__ . DIRECTORY_SEPARATOR . "games" . DIRECTORY_SEPARATOR . "games.csv";

    $file = fopen($csvpath, "wb");
    foreach($games as $row){
        fputcsv($file, $row);
    }
    fclose($file);
    echo("finished fput");

?>