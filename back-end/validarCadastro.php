<?php

require_once __DIR__ . '/../_conn/conect.php';
require_once __DIR__ . '/../_inc/config.php';
require_once __DIR__ . '/../_inc/base.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {


   //Definnindo os filltrros para os campos

   $filtros = [
      'nome'    => FILTER_SANITIZE_SPECIAL_CHARS, //Escapa <, >, ', " para entidades HTML
      'email' => FILTER_VALIDATE_EMAIL,  //Remove caracteres inválidos de um endereço de e-mail e valida se o formato do e-mail é válido
      'idade' => FILTER_VALIDATE_INT, //So aceita numero inteiros
      'sexo' => FILTER_SANITIZE_SPECIAL_CHARS,
      'senha' => FILTER_UNSAFE_RAW,  //filter que não faz nada, apenas retorna o valor bruto do campo   
      'acompanhamento' => FILTER_SANITIZE_SPECIAL_CHARS,
      'confirmarSenha' => FILTER_UNSAFE_RAW,
   ];

   $dados = filter_input_array(INPUT_POST, $filtros);

   if ($dados === null) {
      header("Location: ../cadastro/cadastroAluno.php?erro=dados_invalidos");
      die();
   }


   $email = trim($dados['email']);
   $nome = trim($dados['nome']);
   $senha = trim($dados['senha']);
   $idade = trim($dados['idade']);
   $acompanhamento = trim($dados['acompanhamento']);
   $sexo = trim($dados['sexo']);
   $confirmarSenha = trim($dados['confirmarSenha']);

   $usuTipo = 'Aluno';


   //Verificação se todos os campos foram preenchidos 

   if (empty($email) || empty($nome) || empty($senha) || empty($confirmarSenha) || empty($sexo) || empty($idade) || empty($acompanhamento)) {
      $_SESSION['old'] = ['nome' => $nome, 'email' => $email];
      redirecionarComErro('cadastro/cadastroAluno.php', 'campos_vazios');
      die();
   }


   //Verificação de Nomes Primeiramente

   if (strlen($nome) > 50) {
      $_SESSION['old'] = ['nome' => $nome, 'email' => $email];
      redirecionarComErro('cadastro/cadastroAluno.php', 'nome_grande');
      die();
   }

   if (mb_strlen($nome)  < 3) {
      $_SESSION['old'] = ['nome' => $nome, 'email' => $email];
      redirecionarComErro('cadastro/cadastroAluno.php', 'nome_curto');
      die();
   }

   if (!preg_match('/^[\p{L}\s]+$/u', $nome)) {
      $_SESSION['old'] = ['nome' => $nome, 'email' => $email];
      redirecionarComErro('cadastro/cadastroAluno.php', 'nome_invalido');
      die();
   }



   //Validação de Email

   if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $_SESSION['old'] = ['nome' => $nome, 'email' => $email];
      redirecionarComErro('cadastro/cadastroAluno.php', 'email_invalido');
      die();
   }

   //Verificação se tal email ja foi cadastrado

   $queryEmail = $conn->prepare("SELECT idUsuarios FROM tblUsuarios WHERE usuEmail =?");

   $queryEmail->execute([$email]);

   $emailExistente = $queryEmail->fetch(PDO::FETCH_ASSOC);
   if ($emailExistente) {
      $_SESSION['old'] = ['nome' => $nome, 'email' => $email];
      redirecionarComErro('cadastro/cadastroAluno.php', 'Email_jacadastrado');
      die();
   }

   //Validação de Senha 

   if (strlen($senha) < 6) {
      $_SESSION['old'] = ['nome' => $nome, 'email' => $email];
      redirecionarComErro('cadastro/cadastroAluno.php', 'senha_curta');
      die();
   }

   if ($senha !== $confirmarSenha) {
      $_SESSION['old'] = ['nome' => $nome, 'email' => $email];
      redirecionarComErro('cadastro/cadastroAluno.php', 'senha_diferentes');
      die();
   }

   //Validação de sexo

   if ($sexo !== 'M' && $sexo !== 'F') {
      $_SESSION['old'] = ['nome' => $nome, 'email' => $email];
      redirecionarComErro('cadastro/cadastroAluno.php', 'sexo_invalido');
      die();
   }

   //Validação se escolheu personal ou treinar de forma independente 

   $opcoesPermitidas = ['Personal', 'Independente'];

   if (!in_array($acompanhamento, $opcoesPermitidas, true)) {
      $_SESSION['old'] = ['nome' => $nome, 'email' => $email];
      redirecionarComErro('cadastro/cadastroAluno.php', 'escolha_opcao');
      die();
   }

   //Verificação de Email

   //pesquisa no banco se o email já foi cadastrado
   $query = $conn->prepare("Select idUsuarios FROM tblUsuarios WHERE usuEmail = ?");
   $query->execute([$email]);

   //Se já foi cadastrado ele exibe este erro realizando a contagem
   if ($query->rowCount() > 0) {
      $_SESSION['old'] = ['nome' => $nome, 'email' => $email];
      redirecionarComErro('cadastro/cadastroAluno.php', 'emaill_duplicado');
      die();
   }

   $senhaHash = password_hash($senha, PASSWORD_DEFAULT);  //Melhor do que o MD5 para criptografia por ser mais seguro

   //Cadastramento para o banco
   try {
      $usuCodigo = rand(000000, 999999);
      $idValidar = 0; //refere-se a tabela no banco, a pessoa não esta validada

      $query = $conn->prepare("INSERT INTO tblUsuarios( usuNome, usuEmail, usuSenha, usuTipo, usuCodigo, idValidar ) values (?,?,?,?,?,?) ");
      //Envio para o banco
      $query->execute([$nome,  $email,  $senhaHash, $usuTipo, $usuCodigo, $idValidar]);
      $idUsuario = $conn->lastInsertId(); //Pega o id do usuario Cadastrado para usar no insert do Aluno e fazer o relacionamento

      //Cadastro do Aluno
      $query2 = $conn->prepare("INSERT INTO tblAluno (idUsuarios,idPersonal, aluAcompanhamento, aluSexo, aluIdade, aluStatus) values (?,NULL,?,?,?,?)  ");

      //Enviando os dados para o banco
      $query2->execute([$idUsuario, $acompanhamento, $sexo, $idade, 'ativo']);

      // Guarda o ID do usuário na sessão
      $_SESSION['usuario_verificacao'] = $idUsuario;

      // Dados do e-mail
      $to = $email;
      $subject = "Código de verificação - ZTraining";

      $message = "Olá, $nome!

Seu código de verificação do ZTraining é:

$usuCodigo

Digite esse código na página de verificação para confirmar seu e-mail.

Atenciosamente,
Equipe ZTraining";


      // Envia o e-mail
      if (mail($to, $subject, $message)) {
    redirecionarComSucesso('../../login.php', 'cadastro_ok');
    die();
} else {
    redirecionarComErro('cadastroAluno.php', 'erro_email');
    die();
}
   } catch (PDOException $e) {
      redirecionarComErro('cadastro/cadastroAluno.php', 'erro_cadastro');
      die();
   }

   // Caso alguém acesse o arquivo diretamente sem ser por POST
} else {
   header("Location: ../index.php");
   die();
}
?>
