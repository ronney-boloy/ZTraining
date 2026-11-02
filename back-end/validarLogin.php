<?php

require_once __DIR__ . '/../_conn/conect.php';
require_once __DIR__ . '/../_inc/config.php';
require_once __DIR__ . '/../_inc/base.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
      

   //Definnindo os filltrros para os campos

   $filtros = [
    'email' => FILTER_VALIDATE_EMAIL,
    'senha' => FILTER_UNSAFE_RAW, 
   ];

   $dados = filter_input_array(INPUT_POST , $filtros);

   if ($dados === null) {
        header("Location: login.php?erro=dados_invalidos");
        die();
    }



$email = trim($dados['email']);
$senha = trim($dados['senha']);


if(empty($email) || empty($senha)) {
    $_SESSION['old'] = [ 'email' => $email];
    redirecionarComErro('login.php', 'campos_vazios');
    die();
}


//Validando e-mail

if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['old'] = ['email' => $email];
    redirecionarComErro('login.php', 'email_incorreto');
    die();
}

//Procura se existe usuario no banco de dados  com os dados fornecidos

$query = $conn->prepare("SELECT idUsuarios, usuNome, usuEmail, usuSenha, usuData_Criacao, usuTipo, idValidar FROM tblUsuarios WHERE usuEmail = ?");

//Executa a consulta procurando se há um email cadastrado com essas informações
//a partir da variavel email
$query -> execute([$email]);

//Recupera o resultaado e associa os dados para a variavel usuario
$usuario = $query->fetch(PDO::FETCH_ASSOC);

//Verifica se o usuario foi encontrado

if(!$usuario) {
    $_SESSION['old'] =['email' => $email];
    redirecionarComErro('login.php', 'usuario_nao_encontrado');
    die();
}

//Verifica senha

if(!password_verify($senha,$usuario['usuSenha'])) {
   $_SESSION['old'] = ['email' => $email];
   redirecionarComErro('login.php', 'senha_incorreta');
   die();
}


// Verifica se o e-mail foi validado
if ((int)$usuario['idValidar'] !== 1) {
    $_SESSION['usuario_verificacao'] = $usuario['idUsuarios'];
    redirecionarComErro('verificacaoEmail.php', 'email_nao_validado');
    die();
}
//Validando aluno
//Buscaar aluno vinculado ao usuario

$queryAluno =$conn->prepare("SELECT idAluno FROM tblAluno WHERE idUsuarios =?");
$queryAluno->execute([$usuario['idUsuarios']]);

$aluno = $queryAluno->fetch(PDO:: FETCH_ASSOC); //Associa a minha variavel aluno suas informações como idAluno e o idUsuarios cadastradas no banco 

  //Se nnao exister aluno vinculado ao usuario
   if(!$aluno) {
    redirecionarComErro('login.php' , 'aluno_naoencontrado');
   }

   //Gravando Login
  $_SESSION['usuario'] = [
    'id' => $usuario['idUsuarios'],
    'nome' => $usuario['usuNome'],
    'email' => $usuario['usuEmail'],
    'alunoID' => $aluno['idAluno'],
  ];

//Buscar ficha vinculada ao aluno paraa redirecionamento direto ao dashboard
  $queryFicha = $conn->prepare("SELECT idFicha FROM tblFicha WHERE idAluno =?");
  $queryFicha->execute([$aluno['idAluno']]);

  $ficha = $queryFicha->fetch(PDO::FETCH_ASSOC);

  //Se existir ficha vinculada ao aluno, redirecionar para o dashboard, caso contrario redireciona para a pag de ficha tecnica
  
       if(isset($ficha['idFicha']) && isset($aluno['idAluno']))  {
        redirecionarComSucesso('aluno/dashboard.php', 'ficha_encontrada');
    } else {
        redirecionarComSucesso('aluno/fichaTecnica.php', 'login_realizado');
    }
}   
?>