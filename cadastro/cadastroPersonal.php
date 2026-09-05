<?php

require '../_inc/config.php';
require_once __DIR__ . '/../_conn/conect.php';
//Capturando as mensagens de erro de headerLocation do validarCadastro

$mensagensErro = [
    'campos_vazios' => 'Preencha todos os campos',
    'nome_grande' => 'O nome deve conter menos de 50 caracteres',
    'nome_curto' => 'O nome deve conter mais de 3 caracteres',
    'nome_invalido' => 'O nome está em um formato inválido',
    'email_invalido' => 'Email em formato inválido',
    'email_duplicado' => 'Email já cadastrado',
    'senha_curta' => 'Senha precisa conter mais de 6 caracteres',
    'senha_diferentes' => 'As senhas digitadas não conferem',
    'erro_cadastro' => 'Erro ao realizar o cadastro. Tente novamente',
];

$erro = $_GET['erro'] ?? null;
$mensagemErro = ($erro && isset($mensagensErro[$erro])) ? $mensagensErro[$erro] : null;

$old = $_SESSION['old'] ?? [];
unset($_SESSION['old']); // limpa depois de usar
?>


<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../styles/login.css?v=<?php echo time();?>">
    <link rel="stylesheet" href="../styles/cadastro.css?v=<?php echo time();?>">
    <link rel="stylesheet" href="../styles/footer.css?v=<?php echo time();?>">
      <link rel="stylesheet" href="../styles/menu.css?v=<?php echo time();?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <!------LINK DO BOOTSTRAP-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!----FONT DE ICONES TABLER ICONS----->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <title>ZTraining</title>

    

</head>


<body>

    <?php include '../_inc/menu.php'?>

    <div class="login-wrapper">

        


        <div class="formulario formulario-cadastro">

            <?php if ($mensagemErro): ?>
                <div class="alert-erro">
                    <i class="ti ti-alert-circle"></i>
                    <span><?= htmlspecialchars($mensagemErro) ?></span>
                </div>
            <?php endif?>

            <form action="<?= BASE_URL ?>/back-end/validarCadastroPersonal.php" method="POST">
                <div class="form-header">
                    <div class="titulo">
                        <h1>Crie a sua conta </h1>
                        <p class="subtitulo">Comece a acompanhar os seus alunos com a ZTraining</p>
                    </div> <!--fecha div titulo -->
       
                    <div class="login-button">
                        <button type="button" onclick="window.location.href='../login.php'">Já tenho uma conta</button>
                     </div>
                </div> <!--fecha div form-header -->

                <div class="input-group">
                    <div class="input-box">
                        <label>Nome Completo:</label>
                        <div class="input-icon-wrap">
                            <i class="ti ti-user"></i>
                            <input type="text" name="nome" value="<?= htmlspecialchars($old['nome'] ?? '') ?>" placeholder="Digite seu nome">
                        </div>
                    </div>
                  

                    <div class="input-box">
                        <label>Email Profissional:</label>
                        <div class="input-icon-wrap">
                            <i class="ti ti-mail"></i>
                            <input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" placeholder="seu@email.com">
                        </div>
                    </div>

                     <div class="input-box">
                        <label>CPF:</label>
                        <div class="input-icon-wrap">
                            <i class="ti ti-calendar"></i>
                            <input type="number" name="idade" value="<?= htmlspecialchars($old['idade'] ?? '') ?>" placeholder="" min="13" max="100" required>
                        </div>
                    </div>

                       <div class="input-box">
                        <label>CREF:</label>
                        <div class="input-icon-wrap">
                            <i class="ti ti-calendar"></i>
                            <input type="number" name="idade" value="<?= htmlspecialchars($old['idade'] ?? '') ?>" placeholder="" min="13" max="100" required>
                        </div>
                    </div>

                       <div class="input-box">
                        <label>Certificações:</label>
                        <div class="input-icon-wrap">
                            <i class="ti ti-calendar"></i>
                            <input type="number" name="idade" value="<?= htmlspecialchars($old['idade'] ?? '') ?>" placeholder="" min="13" max="100" required>
                        </div>
                    </div>

                       <div class="input-box">
                        <label>Sua Area de especialidade:</label>
                        <div class="input-icon-wrap">
                            <i class="ti ti-calendar"></i>
                            <input type="number" name="idade" value="<?= htmlspecialchars($old['idade'] ?? '') ?>" placeholder="" min="13" max="100" required>
                        </div>
                    </div>

                    <div class="input-box">
                        <label>Idade:</label>
                        <div class="input-icon-wrap">
                            <i class="ti ti-calendar"></i>
                            <input type="number" name="idade" value="<?= htmlspecialchars($old['idade'] ?? '') ?>" placeholder="Ex:16" min="13" max="100" required>
                        </div>
                    </div>

                    
                    <div class="input-box">
                        <label>Senha:</label>
                        <div class="input-icon-wrap">
                            <i class="ti ti-lock"></i>
                            <input type="password" name="senha" placeholder="Digite aqui sua senha">
                        </div>
                    </div>
                 

                    <div class="input-box">
                        <label for="confirmarSenha">Confirmar a Senha</label>
                        <div class="input-icon-wrap">
                            <i class="ti ti-lock-check"></i>
                            <input type="password" id="confirmarSenha" name="confirmarSenha" placeholder="Repita a senha">
                        </div>
                    </div>
                </div>

                <input type="hidden" name="usuTipo" value="personal">
              

                <div class="continue-button">
                    <button type="submit">Criar minha conta</button>
                </div>
            </form>
        </div> <!--fecha div formulario -->

</div>

    <?php include '../_inc/footer.php'?>
</body>

</html>