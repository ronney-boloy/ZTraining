<?php 

require_once __DIR__ . '/_conn/conect.php';
require_once __DIR__ . '/_inc/config.php';
require_once __DIR__. '/_inc/base.php';

session_unset();  //Esvazia a sessão
session_destroy();  //Destroi a sesssão

redirecionarComSucesso('index.php','logout_sucesso');
exit;

?>