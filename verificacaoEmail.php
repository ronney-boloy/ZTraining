<?php
require_once __DIR__ . '/_conn/conect.php';
require_once __DIR__ . '/_inc/config.php';

$mensagensErro = [
    'codigo_vazio' => 'Informe o código de verificação.',
    'codigo_invalido' => 'Digite um código válido de 6 números.',
    'codigo_incorreto' => 'O código informado está incorreto.',
    'email_ja_validado' => 'Este e-mail já foi validado.',
    'sessao_expirada' => 'Sua sessão expirou. Faça o cadastro novamente.'

];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificação de E-mail - ZTraining</title>

    <link rel="stylesheet" href="styles/validEmail.css">
</head>

<body>

    <div class="container">

        <h2>Verifique seu e-mail</h2>

        <p>
            Enviamos um código de verificação para seu e-mail.
            Digite abaixo o código de 6 dígitos recebido.
        </p>

        <form action="back-end/validarCodigo.php" method="POST">

            <input type="text" name="codigo" placeholder="000000"  required>

            <button type="submit">
                Confirmar código
            </button>

        </form>

    </div>

</body>
</html>
