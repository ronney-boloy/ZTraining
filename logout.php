<?php session_start();

require_once __DIR__ . '/_conn/conect.php';

session_unset();  //Esvazia a sessão
session_destroy();  //Destroi a sesssão

redirecionarComSucesso('index.php','logout_sucesso');
exit;
?>