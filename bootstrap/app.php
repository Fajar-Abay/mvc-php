<?php

require_once "../config/config.php";

spl_autoload_register(function ($class) {
    $path =[
        __DIR__."/../core/" . $class . ".php",
        __DIR__."/../app/Controllers/" . $class . ".php",
        __DIR__."/../app/Models/" . $class . ".php",
        __DIR__."/../app/Middleware/" . $class . ".php",
    ];
    foreach ($path as $p) {
        if(file_exists($p)){
            require_once $p;
        }
    }
    
});

$app = new App();
$app->run();
