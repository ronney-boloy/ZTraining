<?php
require_once __DIR__ . '/_conn/conect.php';
require_once __DIR__ . '/_inc/config.php';
//Capturando as mensagens de erro de headerLocation do validarCadastro

$mensagensErro = [
    'campos_vazios' => 'Preencha todos os campos.',
    'email_incorreto' => 'Email Incorreto.',
    'usuario_nao_encontrado' => 'Usuario Não foi encontrado.',
    'senha_incorreta' => 'Senha Incorreta.',
    'aluno_naoencontrado' => 'Aluno não foi encontrado dentro do sistema.'
];

$erro = $_GET['erro'] ?? null;   //Captura o meeu parametro erro na url pelo método GET
$mensagemErro = ($erro && isset($mensagensErro[$erro])) ? $mensagensErro[$erro] : null;

$old = $_SESSION['old'] ?? [];
unset($_SESSION['old']); // limpa depois de usar
?>


<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/login.css?v=<?php echo time();?>">
    <link rel="stylesheet" href="styles/cadastro.css?v=<?php echo time();?>">
    <link rel="stylesheet" href="styles/footer.css?v=<?php echo time();?>">
      <link rel="stylesheet" href="styles/menu.css?v=<?php echo time();?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <!------LINK DO BOOTSTRAP-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!----FONT DE ICONES TABLER ICONS----->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
      <link rel="shortcut icon" href="images/android-chrome-192x192.png" type="image/x-icon">
    <title>ZTraining</title>

</head>


<body>

    <?php include '_inc/menu.php'?>

    <div class="login-wrapper">
     <div class="seg-container">
        <div class="form-image">
            <img src="images/girl-boy.jpg" alt="Treino de perna ZTraining">
        </div> <!--fecha form-image -->


        <div class="formulario formulario-cadastro">

            <?php if ($mensagemErro): ?>
                <div class="alert-erro">
                    <i class="ti ti-alert-circle"></i>
                    <span><?= htmlspecialchars($mensagemErro) ?></span>
                </div>
            <?php endif?>

            <form action="<?= BASE_URL ?>/back-end/validarLogin.php" method="POST">
                <div class="form-header">
                    <div class="titulo">
                        <h1>Login</h1>
                        <p class="subtitulo">Continue a sua verdadeira evolução com a ZTraining</p>     
                    </div> <!--fecha div titulo -->
                </div> <!--fecha div form-header -->

                <div class="input-group">

                    <div class="input-box">
                        <label>Email:</label>
                        <div class="input-icon-wrap">
                            <i class="ti ti-mail"></i>
                            <input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" placeholder="seu@email.com">
                        </div>
                    </div>

                    <div class="input-box">
                        <label>Senha:</label>
                        <div class="input-icon-wrap">
                            <i class="ti ti-lock"></i>
                            <input type="password" name="senha" placeholder="Digite sua senha">
                        </div>
                    </div>
                    
                </div>

                <div class="continue-button">
                    <button type="submit">Entrar</button>
                </div>
             <div class="cadastro-button">
                <a  href="selecao.php"> <p>Não tem uma conta? Se Cadastre</p></a>
            </div>
            </form>
        </div> <!--fecha div formulario -->


    </div><!--fecha seg-container -->

</div>

    <?php include '_inc/footer.php'?>
</body>

</html>