<?php

class Controller
{
    
    public function view($view, $data=[], $layout=true){
        extract($data);
        ob_start();
        require_once __DIR__ . "/../app/Views/" . $view . ".php";
        $content = ob_get_clean();
        if ($layout) {
            require_once __DIR__ . "/../app/Views/layouts/main.php";
        } else {
            echo $content;
        }
    }
    
}