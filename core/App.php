<?php

class App
{

    public function run(){
        $router = new Router();
        $router->dispatch();
    }
    
}
