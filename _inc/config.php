<?php
session_start();

if (!defined('BASE_URL')) {
    if (strpos($_SERVER['HTTP_HOST'], 'localhost') !== false) {    //SERVER verifica em qual dominio o projeto esta rodando,  
        define('BASE_URL', 'http://localhost/zt');                 //Se for local host define essa url
    } else {                                                       //Se for diferente de de local host define aa URL Web do projeto
        define('BASE_URL', 'https://ztraining.hubsapiens.com.br');
    }
}

//Utilizar essa BASE_URL para exibir as imagens ddos exercicios na hora de exibir o treino
define('BASE_URL_IMAGENS', 'https://raw.githubusercontent.com/hasaneyldrm/exercises-dataset/main/');
?>