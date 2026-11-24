<?php

require_once __DIR__ . '/../_inc/config.php';
require_once __DIR__ .  '/../_conn/conect.php';
require_once __DIR__ . '/../_inc/base.php';
// Verifica se o usuário está logado
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit;
}

$usuario = $_SESSION['usuario'];

$mensagensFicha = [
    'dados_invalidos'    => 'Não foi possível ler os dados enviados. Tente novamente.',
    'campos_vazios'      => 'Preencha os campos obrigatórios e selecione pelo menos um dia de treino.',
    'peso_invalido'      => 'Informe um peso entre 20 e 300 kg.',
    'altura_invalida'    => 'Informe uma altura inteira entre 100 e 220 cm.',
    'objetivo_invalido'  => 'Selecione um objetivo válido.',
    'nivel_invalido'     => 'Selecione um nível de experiência válido.',
    'dias_invalidos'     => 'Selecione dias de treino válidos.',
    'tempo_invalido'     => 'Selecione uma duração de treino válida.',
    'divisoes_invalidas' => 'Selecione uma divisão de treino válida.',
    'lesao_invalida'     => 'Revise as lesões ou limitações selecionadas.',
    'erro_banco'        => 'Não foi possível salvar sua ficha. Tente novamente.',
];

$codigoErroFicha = $_SESSION['erro_ficha'] ?? '';
$mensagemErroFicha = $mensagensFicha[$codigoErroFicha] ?? null;
$dadosAnteriores = $_SESSION['old_ficha'] ?? [];
unset($_SESSION['erro_ficha'], $_SESSION['old_ficha']);

$lesoesQuery = $conn->query("SELECT idLesao, lesNome FROM tblLesao ORDER BY lesNome ASC");
$lesoes = $lesoesQuery->fetchAll(PDO::FETCH_ASSOC);

$diasQuery = $conn->prepare("SELECT idDias, diaNome FROM tblDias ORDER BY idDias ASC ");
$diasQuery->execute();

$dias = $diasQuery->fetchAll(PDO::FETCH_ASSOC);

$divisaoQuery = $conn->prepare("SELECT idDivisao, div_Nome FROM tblDivisao ORDER BY idDivisao ASC ");
$divisaoQuery->execute();

$divisao = $divisaoQuery->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../styles/ficha.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../styles/footer.css?v=<?php echo time(); ?>">   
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
    <link rel="shortcut icon" href="../images/android-chrome-192x192.png" type="image/x-icon">
    <title>ZTraining | Ficha Técnica</title>
</head>

<body>

    <?php include '../_inc/menu.php'; ?>

    <main class="ficha-wrapper">
        <div class="ficha-container">

            <div class="ficha-header">
                <span class="mini-titulo">AVALIAÇÃO INICIAL</span>
                <h1>Preencha a sua <span>Ficha Técnica</span></h1>
                <p>Olá! Seja muito bem-vindo. Preencha os campos abaixo com os seus dados para começar a utilizar o sistema.</p>
            </div>

            <?php if ($mensagemErroFicha !== null): ?>
                <div class="alert alert-danger" role="alert">
                    <?= htmlspecialchars($mensagemErroFicha, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form action="<?= BASE_URL ?>/back-end/validarFicha.php" method="POST" class="ficha-form-card">

                <!-- Peso e Altura -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="peso">Peso Atual (kg)</label>
                        <input type="number" step="0.1" name="peso" id="peso" class="form-control"
                            placeholder="Ex: 75.5" min="0" max="300" required
                            value="<?= htmlspecialchars($dadosAnteriores['peso'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    </div>

                    <div class="form-group">
                        <label for="altura">Altura (cm)</label>
                        <input type="number" name="altura" id="altura" class="form-control"
                            placeholder="Ex: 175" min="100" max="220" required
                            value="<?= htmlspecialchars($dadosAnteriores['altura'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>

                <!-- Objetivo e Nível -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="objetivo">Objetivo Principal</label>
                        <select name="objetivo" id="objetivo" class="form-select" required>
                            <option value="" disabled selected>Selecione o seu objetivo</option>
                            <?php foreach (['Hipertrofia', 'Força', 'Resistência', 'Emagrecimento'] as $objetivo): ?>
                                <option value="<?= htmlspecialchars($objetivo, ENT_QUOTES, 'UTF-8') ?>"
                                    <?= ($dadosAnteriores['objetivo'] ?? '') === $objetivo ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($objetivo, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="nivel">Nível de Experiência</label>
                        <select name="nivel" id="nivel" class="form-select" required>
                            <option value="" disabled selected>Selecione o seu nível</option>
                            <?php foreach (['Iniciante', 'Intermediário', 'Avançado'] as $nivel): ?>
                                <option value="<?= htmlspecialchars($nivel, ENT_QUOTES, 'UTF-8') ?>"
                                    <?= ($dadosAnteriores['nivel'] ?? '') === $nivel ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($nivel, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Dias da Semana -->
                <div class="form-group">
                    <label>Dias da Semana Disponíveis</label>
                    <div class="dias-semana-grid">
                        <?php foreach ($dias as $dia): ?>
                            <input type="checkbox" name="dias[]" value="<?= htmlspecialchars($dia['idDias']) ?>"
                                id="dia-<?= htmlspecialchars($dia['idDias']) ?>" class="btn-check"
                                <?= in_array((string) $dia['idDias'], $dadosAnteriores['dias'] ?? [], true) ? 'checked' : '' ?>>
                            <label for="dia-<?= htmlspecialchars($dia['idDias']) ?>" class="btn-dia">
                                <?= htmlspecialchars($dia['diaNome']) ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Duração do Treino -->
                <div class="form-group">
                    <label for="duracao">Duração do treino por dia</label>
                    <select name="duracao" id="duracao" class="form-select" required>
                        <option value="" disabled selected>Selecione o tempo...</option>
                        <option value="30" <?= ($dadosAnteriores['duracao'] ?? '') === '30' ? 'selected' : '' ?>>30 minutos</option>
                        <option value="45" <?= ($dadosAnteriores['duracao'] ?? '') === '45' ? 'selected' : '' ?>>45 minutos</option>
                        <option value="60" <?= ($dadosAnteriores['duracao'] ?? '') === '60' ? 'selected' : '' ?>>1 hora</option>
                        <option value="90" <?= ($dadosAnteriores['duracao'] ?? '') === '90' ? 'selected' : '' ?>>1h 30min</option>
                        <option value="120" <?= ($dadosAnteriores['duracao'] ?? '') === '120' ? 'selected' : '' ?>>2h</option>
                        <option value="150" <?= ($dadosAnteriores['duracao'] ?? '') === '150' ? 'selected' : '' ?>>2h 30min ou mais</option>
                    </select>
                </div>

                <!-- Divisao Escolhida de treino -->
                <div class="form-group">
                    <label for="div-treino">Escolha a divisão de treino desejada </label>
                    <select name="divisao[]" id="div-treino" class="form-select" required>
                        <option value="" disabled selected>Selecione a divisão: </option>
                        <?php foreach ($divisao as $divisoes): ?>
                            <option value="<?= htmlspecialchars($divisoes['idDivisao']) ?>"
                                <?= in_array((string) $divisoes['idDivisao'], $dadosAnteriores['divisao'] ?? [], true) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($divisoes['div_Nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Lesões / Limitações -->
                <div class="form-group">
                    <label for="lesoes">Lesões ou Limitações (se houver)</label>
                    <div class="select-lesoes-wrapper">
                        <select name="lesoes[]" id="lesoes" class="form-select form-select-lesoes" multiple>
                            <?php foreach ($lesoes as $lesao): ?>
                                <option value="<?= htmlspecialchars($lesao['idLesao']) ?>"
                                    <?= in_array((string) $lesao['idLesao'], $dadosAnteriores['lesoes'] ?? [], true) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($lesao['lesNome']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <small class="form-text">Mantenha pressionado a tecla Ctrl (Windows) ou Command (Mac) para selecionar mais de uma opção, ou clique para alternar.</small>
                </div>

                <!-- Botão de Envio -->
                <div class="form-action">
                    <button type="submit" class="btn-enviar-ficha">
                        Enviar Minha Ficha Técnica <i class="ti ti-arrow-right"></i>
                    </button>
                </div>

            </form>
        </div>
    </main>

    <!-- -------------------------------------footer----------------------------------------- -->

    <?php include '../_inc/footer.php' ?>

<script>


//Permite selecionar + de 1 lesao
let selecionar = window.document.querySelectorAll('#lesoes option').forEach(option => {
    option.addEventListener('mousedown', function(e) {
        e.preventDefault()
        this.selected = !this.selected
        this.parentElement.focus()
    })
})

//Habilitar ficha 


</script>

    <!---JavaScript do Bootstrap para algumas animações CSS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnXz2p+ursIZjcP" crossorigin="anonymous"></script>
</body>

</html>