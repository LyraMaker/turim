<?php

use Lyrathor\Routes\Router;

$router = new Router();

$router->get('/',function(){
    view('body');
});

$router->dispatch();