<?php

require_once __DIR__ . '/../_conn/conect.php';
require_once __DIR__ . '/../_inc/config.php';
require_once __DIR__ . '/../_inc/base.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../index.php");
    die();
}

if (!isset($_SESSION['usuario_verificacao'])) {
    redirecionarComErro('login.php', 'sessao_expirada');
    die();
}

//recuperar o id do cadastro
$idUsuario = $_SESSION['usuario_verificacao'];

//veerifica se o código digitado é = ao que foi enviado
$codigoDigitado = trim($_POST['codigo'] ?? '');

//verificação de que o usuário inseriu o código
if ($codigoDigitado === '') {
    redirecionarComErro('verificacaoEmail.php', 'codigo_vazio');
    die();//
}

// faz a verificação de que o usuário usou apenas numeros e se foi exatamente 6
if (!preg_match('/^[0-9]{6}$/', $codigoDigitado)) {
    redirecionarComErro('verificacaoEmail.php', 'codigo_invalido');
    die();//
}

$query = $conn->prepare("SELECT usuCodigo, idValidar FROM tblUsuarios WHERE idUsuarios = ? ");

$query->execute([$idUsuario]);

$usuario = $query->fetch(PDO::FETCH_ASSOC);

//verifica se a usuáario com informações passadas, caso não tenha não existe comparação de código
if (!$usuario) {
    redirecionarComErro('login.php', 'usuario_nao_encontrado');
    die();
}

//Aqui eu verifico se o usuário já foi validado ou não
if ((int)$usuario['idValidar'] === 1) {
    unset($_SESSION['usuario_verificacao']);
    redirecionarComErro('verificacaoEmail.php', 'email_ja_validado');
    die();
}

//Verifico, usuario digitou código igual ta no banco, se não ele tem que digitar novamente
if ((string)$usuario['usuCodigo'] !== $codigoDigitado) {
    redirecionarComErro('verificacaoEmail.php', 'codigo_incorreto');
    die();
}

//usuário insere o código correto o banco é atualizado
$query = $conn->prepare(" UPDATE tblUsuarios SET idValidar = 1 WHERE idUsuarios = ?");

$query->execute([$idUsuario]);

//Verifica a escolha que o usuário teve
$query = $conn->prepare("SELECT aluAcompanhamento FROM tblAluno WHERE idUsuarios = ? ");

$query->execute([$idUsuario]);

$aluno = $query->fetch(PDO::FETCH_ASSOC);

//
if (!$aluno) {
    redirecionarComErro('login.php', 'aluno_nao_encontrado');
    die();
}

//Quando o usuário termina de verificar encerra(só a sessão d verificação)
unset($_SESSION['usuario_verificacao']);


// Direcionamento conforme a escolha do aluno
if ($aluno['aluAcompanhamento'] === 'Personal') {
    redirecionarComSucesso('escolher-personal.php', 'email_validado');
    die();
} else {
    redirecionarComSucesso('aluno/fichaTecnica.php', 'email_validado');
    die();
}

?>