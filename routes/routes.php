<?php

use Lyrathor\Routes\Router;

$router = new Router();

$router->get('/', function () {
   echo view('body');
});

$router->post('/gravar', function () {
   $json = file_get_contents('php://input');
   $data = json_decode($json, true);
   
});

$router->dispatch();
