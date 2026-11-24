<?php

require_once __DIR__ . '/../back-end/aluno/gerenciarTreinos.php';

// Escapa os textos antes de exibi-los no HTML.
function escaparTreino($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZTraining | Editar Meus Treinos</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link rel="stylesheet" href="../styles/dashboard.css">
    <link rel="stylesheet" href="../styles/menu.css">
    <link rel="stylesheet" href="../styles/footer.css">
    <link rel="stylesheet" href="../styles/treino-dia.css">
     <link rel="shortcut icon" href="../images/android-chrome-192x192.png" type="image/x-icon">

</head>
<body>
    <?php include __DIR__ . '/../_inc/menu-aluno.php'; ?>

    <main class="dash-wrapper">

     <a href="dashboard.php"
                    class="td-voltar text-decoration-none">
                    <i class="ti ti-arrow-left"></i>
                    Voltar ao Dashboard
        <div class="container dash-container">
      
            <?php if ($alerta !== null): ?>
                <div class="alert alert-<?= escaparTreino($alerta['tipo']) ?>" role="alert">
                    <?= escaparTreino($alerta['mensagem']) ?>
                </div>
            <?php endif; ?>

            <?php if ($erroConsulta !== null): ?>
                <div class="alert alert-danger" role="alert">
                    <?= escaparTreino($erroConsulta) ?>
                </div>
            <?php endif; ?>

            <?php if ($treinos === [] && $erroConsulta === null): ?>
                <div class="dash-card">
                    <h3>Você ainda não tem treinos cadastrados</h3>
                    <a href="montarTreino.php" class="btn btn-outline-light align-self-start">Montar treino</a>
                </div>
            <?php endif; ?>

            <!-- Cada card abre o editor do treino selecionado. -->
            <div class="row g-3">
                <?php foreach ($treinos as $treino): ?>
                    <?php $idTreino = (int) $treino['idTreino']; ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <a class="dash-card" href="?idTreino=<?= $idTreino ?>#exercicios"
                            <?= $idTreino === $idSelecionado ? 'aria-current="true"' : '' ?>>
                            <h3><?= escaparTreino($treino['treNome'] ?: 'Treino sem nome') ?></h3>
                            <p>
                                <?= escaparTreino($treino['diaNome'] ?? 'Dia não definido') ?>
                                <?php if (!empty($treino['letra'])): ?>
                                    · Treino <?= escaparTreino($treino['letra']) ?>
                                <?php endif; ?>
                            </p>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($treinoSelecionado !== null): ?>
                <section id="exercicios" class="dash-card text-light mt-4" data-bs-theme="dark">
                    <h2 class="h5">
                        Exercícios de <?= escaparTreino($treinoSelecionado['treNome'] ?: 'treino sem nome') ?>
                    </h2>

                    <?php if ($exercicios === []): ?>
                        <p>Este treino ainda está sem exercícios.</p>
                    <?php endif; ?>

                    <!-- Cada botão remove um exercício do treino aberto. -->
                    <ul class="list-unstyled mb-3">
                        <?php foreach ($exercicios as $exercicio): ?>
                            <li class="d-flex flex-wrap justify-content-between align-items-center gap-2 py-2">
                                <span><?= escaparTreino($exercicio['exe_Nome'] ?: 'Exercício sem nome') ?></span>

                                <form method="post" action="<?= escaparTreino($urlPagina) ?>">
                                    <input type="hidden" name="token" value="<?= escaparTreino($token) ?>">
                                    <input type="hidden" name="idTreino" value="<?= $idSelecionado ?>">
                                    <input type="hidden" name="idVinculo"
                                        value="<?= (int) $exercicio['idTreino_Exercicio'] ?>">
                                    <button type="submit" name="acao" value="remover" class="btn btn-sm btn-outline-danger">
                                        Remover
                                    </button>
                                </form>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <!-- O mesmo formulário serve para adicionar ou trocar um exercício. -->
                    <?php if ($catalogo !== []): ?>
                        <form method="post" action="<?= escaparTreino($urlPagina) ?>" class="row g-3">
                            <input type="hidden" name="token" value="<?= escaparTreino($token) ?>">
                            <input type="hidden" name="idTreino" value="<?= $idSelecionado ?>">

                            <div class="col-12 col-md-6">
                                <label for="idVinculo" class="form-label">O que deseja fazer?</label>
                                <select id="idVinculo" name="idVinculo" class="form-select">
                                    <option value="0">Adicionar exercício</option>
                                    <?php foreach ($exercicios as $exercicio): ?>
                                        <option value="<?= (int) $exercicio['idTreino_Exercicio'] ?>">
                                            Trocar <?= escaparTreino($exercicio['exe_Nome'] ?: 'exercício sem nome') ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="idExercicio" class="form-label">Exercício do catálogo</label>
                                <select id="idExercicio" name="idExercicio" class="form-select" required>
                                    <option value="">Selecione um exercício</option>
                                    <?php foreach ($catalogo as $exercicio): ?>
                                        <option value="<?= (int) $exercicio['idExercicio'] ?>">
                                            <?= escaparTreino($exercicio['exe_Nome']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-12">
                                <button type="submit" name="acao" value="salvar" class="btn btn-danger">
                                    Salvar exercício
                                </button>
                            </div>
                        </form>
                    <?php else: ?>
                        <p>O catálogo está sem exercícios disponíveis.</p>
                    <?php endif; ?>

                    <!-- Abre a confirmação antes de mostrar o botão de exclusão. -->
                    <details class="mt-4">
                        <summary>Excluir treino</summary>
                        <p class="mt-2">A exclusão é permanente.</p>

                        <form method="post" action="<?= escaparTreino($urlPagina) ?>" class="mt-2">
                            <input type="hidden" name="token" value="<?= escaparTreino($token) ?>">
                            <input type="hidden" name="idTreino" value="<?= $idSelecionado ?>">
                            <button type="submit" name="acao" value="excluir" class="btn btn-outline-danger">
                                Confirmar exclusão do treino
                            </button>
                        </form>
                    </details>
                </section>
            <?php endif; ?>
        </div>
    </main>

    <?php include __DIR__ . '/../_inc/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <script>  
      // Remove os parâmetros da URL exibida
       window.history.replaceState(
           null,
            "",
          window.location.pathname
        )
    </script>   
</body>
</html>