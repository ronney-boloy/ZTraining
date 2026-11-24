<?php
/*
session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);  //Exibir Erros
error_reporting(E_ALL);


require_once __DIR__ . '/../_conn/conect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {


$filtros = [
     'nome'    => FILTER_SANITIZE_SPECIAL_CHARS, //Escapa <, >, ', " para entidades HTML
     'email' => FILTER_VALIDATE_EMAIL,  //Remove caracteres inválidos de um endereço de e-mail e valida se o formato do e-mail é válido
     'cpf'  =>
     'cref' => 
     'certificacoes' =>
     'especialidade' =>
     'idade' =>
    'senha' => FILTER_UNSAFE_RAW,  //filter que não faz nada, apenas retorna o valor bruto do campo   
    'confirmarSenha' => FILTER_UNSAFE_RAW,
   
]

$dados = filter_input(INPUT_POST, $filtros);



}

?>

/*