<?php

use Lyrathor\DesafioTurim\DAO\PessoaDAO;
use Lyrathor\Routes\Router;

$router = new Router();

$router->get('/', function () {
   echo view('body');
});

$router->post('/gravar', function () use ($pdo) {
   $json = file_get_contents('php://input');
   $data = json_decode($json, true);

   if (!$data || !isset($data['pessoas'])) {
      echo json_encode(['status' => 'erro', 'mensagem' => 'Dados inválidos']);
      return;
   }

   $pessoaDAO = new PessoaDAO($pdo);

   foreach ($data['pessoas'] as $d) {

      $idPessoa = $pessoaDAO->insert($d['nome']);

      if (!empty($d['filhos']) && is_array($d['filhos'])) {
         foreach ($d['filhos'] as $nomeFilho) {
            $pessoaDAO->insertChild($idPessoa, $nomeFilho);
         }
      }
   }

   echo json_encode(['status' => 'sucesso', 'mensagem' => 'Todos gravados com sucesso']);
});

$router->get('/ler', function () use ($pdo) {
   $pessoaDAO = new PessoaDAO($pdo);

   $data =  $pessoaDAO->all();
   $response = [
      "pessoas" => $data
   ];

   header('Content-Type: application/json');
   echo json_encode($response);
});

$router->dispatch();
