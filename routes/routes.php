<?php

use Lyrathor\Routes\Router;

$router = new Router();

$router->get('/', function () {
   echo view('body', ['teste' => 'oi']);
});

$router->dispatch();
