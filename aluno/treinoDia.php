<?php
require_once __DIR__ . '/../_inc/config.php';
require_once __DIR__ . '/../_conn/conect.php';
require_once __DIR__ . '/../_inc/base.php';

$idAluno = $_SESSION['usuario']['alunoID'] ?? null;

if (!$idAluno) {
    redirecionarComErro('aluno/dashboard.php', 'login_naoidentificado');
    exit;
}

date_default_timezone_set('America/Sao_Paulo');

//: 1 = segunda, 7 = domingo
$idDiaHoje = (int) date('N');

$treino = null;
$exercicios = [];
$musculos = [];

$idTreino = filter_input(
    INPUT_GET,
    'idTreino',
    FILTER_VALIDATE_INT
);

//Validando o id recebido pela URL
if (!$idTreino || $idTreino <= 0) {
    http_response_code(400);
     exit('id_invalido');
}

try {
    // 1° Consulta SQL - Busca o treino mais recente vinculado ao dia atual
    
$sql = "
    SELECT
        t.idTreino,
        t.treNome,
        t.treStatus,
        t.idAlunoDivisaoDia,
        addia.letra,
        d.diaNome,
        divi.div_Nome

    FROM tblTreino t

    INNER JOIN tblAluno_divisao_dias addia
        ON addia.idAlunoDivisaoDia = t.idAlunoDivisaoDia

    INNER JOIN tblAluno_Divisao ad
        ON ad.idDivisao_Aluno = addia.idDivisao_Aluno

    INNER JOIN tblDivisao divi
        ON divi.idDivisao = ad.idDivisao

    INNER JOIN tblDias d
        ON d.idDias = addia.idDias

    WHERE t.idTreino = ?
      AND t.idAluno = ?
      AND ad.idAluno = ?

    LIMIT 1
";

$stmt = $conn->prepare($sql);

$stmt->execute([
    $idTreino,
    $idAluno,
    $idAluno
]);

$treino = $stmt->fetch(PDO::FETCH_ASSOC);


   

if($treino) {
$sqlExercicios = "
    SELECT
        te.idTreino_Exercicio,
        te.treOrdem,
        te.treSeries,
        te.treRepeticoes,
        te.treDescanso,
        e.idExercicio,
        e.exe_Nome,
        e.exe_Instrucao,
        e.exe_Imagem,
        e.exe_Gif,
        m.muscNome

    FROM tblTreino_Exercicio te

    INNER JOIN tblExercicio e
        ON e.idExercicio = te.idExercicio

    LEFT JOIN tblExercicio_Musculo em
        ON em.idExercicio = e.idExercicio

    LEFT JOIN tblMusculo m
        ON m.idMusculo = em.idMusculo

    WHERE te.idTreino = ?

    ORDER BY
        CASE WHEN te.treOrdem IS NULL THEN 1 ELSE 0 END,
        te.treOrdem ASC,
        te.idTreino_Exercicio ASC
";

$stmt = $conn->prepare($sqlExercicios);
$stmt->execute([$treino['idTreino']]);

$resultadosExercicios = $stmt->fetchAll(PDO::FETCH_ASSOC);


        // Um exercício pode trabalhar vários músculos.
        // Agrupamos para não duplicar seus cards.
        foreach ($resultadosExercicios as $linha) {
            $id = (int) $linha['idTreino_Exercicio'];

            if (!isset($exercicios[$id])) {
                $linha['musculos'] = [];
                $exercicios[$id] = $linha;
            }

            if (!empty($linha['muscNome'])) {
                $nome = $linha['muscNome'];
                $exercicios[$id]['musculos'][$nome] = $nome;
                $musculos[$nome] = $nome;
            }
        }

        $exercicios = array_values($exercicios);
}

} catch (PDOException $e) {
    error_log('Erro treinoDia: ' . $e->getMessage());
    http_response_code(500);
    exit('Não foi possível carregar o treino.');
}

function escapar($valor) {
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <!------1.LINK DO BOOTSTRAP-->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
     integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <!------2.LINK DOS ICONES E FONTES-->
   <link rel="preconnect" href="https://fonts.googleapis.com">
   <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
   <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
     rel="stylesheet">
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
   <!----3. LINK DE CSS INTERNOS--->
   <link rel="stylesheet" href="../styles/montarTreino.css?v=<?php echo time(); ?>">
   <link rel="stylesheet" href="../styles/footer.css?v=<?php echo time(); ?>">
   <link rel="stylesheet" href="../styles/menu.css?v=<?php echo time(); ?>">
   <link rel="stylesheet" href="../styles/treino-dia.css?v=<?php echo time(); ?>">
    <link rel="shortcut icon" href="../images/android-chrome-192x192.png" type="image/x-icon">
    <title>ZTraining | Treino do dia </title>
</head>
<body>



<?php include '../_inc/menu-aluno.php'; ?>

<main class="container py-5">

    <a href="dashboard.php"
       class="td-voltar text-decoration-none">
        <i class="ti ti-arrow-left"></i>
        Voltar ao Dashboard
    </a>



    <!---  Se nnao enncontrar treeino, nada é rendirizado além das msg de erros  --->
    <?php if (!$treino): ?>

        <div class="td-resumo-item p-4 mt-4">
            <h2 class="h5 text-white">
                Nenhum treino encontrado para hoje
            </h2>
            <p class="td-muted mb-0">
                Confira seus dias de treino no ZTraining.
            </p>
        </div>

    <?php else: ?>


            <!---Seção guianddo qual é o treino de hoje --->
        <section class="td-resumo-item p-4 mt-4">

            <span class="td-chip-mini rounded-pill px-3 py-1">
                <?= escapar($treino['diaNome']) ?>
            </span>

            <h2 class="text-white mt-3">
                <?= escapar($treino['treNome']) ?>
            </h2>

            <p class="td-muted">
                Treino <?= escapar($treino['letra']) ?>
                · <?= escapar($treino['div_Nome']) ?>
            </p>

            <div class="d-flex flex-wrap gap-2">
                <?php foreach ($musculos as $musculo): ?>
                    <span class="td-chip rounded-pill px-3 py-2">
                        <?= escapar($musculo) ?>
                    </span>
                <?php endforeach; ?>
            </div>

                 <!--- id do treino oculto que o js identificada para poder realizar enviar a fetch API  --->
            <input type="hidden"  id="idTreinoAtual" value="<?= (int) $treino['idTreino'] ?>">

        </section>

            <!--- Exibe quantos exercicios e quantos grupos vao ser trabalhados  --->
        <section class="row g-3 mt-3">
            <div class="col-12 col-md-6">
                <div class="td-resumo-item p-3 d-flex gap-3">
                    <i class="ti ti-barbell"></i>
                    <div>
                        <strong><?= count($exercicios) ?></strong>
                        <span>Exercícios</span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="td-resumo-item p-3 d-flex gap-3">
                    <i class="ti ti-target"></i>
                    <div>
                        <strong><?= count($musculos) ?></strong>
                        <span>Grupos musculares</span>
                    </div>
                </div>
            </div>
        </section>

        <h2 class="h4 text-white mt-5 mb-4">
            Sequência de exercícios
        </h2>

        <section class="row g-4">

            <!--- Foreaach para percorrer o array de exercicios e exibir dinamicamente na tela  --->
            <?php foreach ($exercicios as $i => $ex): ?>

                <div class="col-12 col-md-6 col-lg-4">

                    <article class="card td-exercicio h-100">

            <!--- Primeiramente imagem e nome e a ordem que foi marcado  --->

                        <div class="td-ex-midia position-relative">

                            <span class="td-ex-num position-absolute top-0 start-0 m-3">
                                <?= $i + 1 ?>  <!--- Ordem em que foi marcado--->
                            </span>

                            <?php
                                $imagem = $ex['exe_Gif']
                                    ?: $ex['exe_Imagem'];
                            ?>

                            <?php if ($imagem): ?>
                                <img
                                    src="<?= escapar(
                                        rtrim(BASE_URL_IMAGENS, '/') .
                                        '/' . ltrim($imagem, '/')
                                    ) ?>"
                                    class="img-fluid"
                                    alt="<?= escapar($ex['exe_Nome']) ?>"
                                    loading="lazy">
                            <?php else: ?>
                                <i class="ti ti-barbell"></i>
                            <?php endif; ?>

                        </div>

                        <div class="card-body">

                            <h3><?= escapar($ex['exe_Nome']) ?></h3>

                            
            <!--- Agora o músculo  --->
                            <div class="d-flex flex-wrap gap-2 my-3">
                                <?php foreach ($ex['musculos'] as $musculo): ?>
                                    <span class="td-chip-mini rounded-pill px-2 py-1">
                                        <?= escapar($musculo) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>

          <!--- Séries, reps e descanso --->
                            <ul class="td-ex-meta list-unstyled d-flex flex-wrap gap-2">
                                <li>
                                    <i class="ti ti-repeat"></i>
                                    <?= escapar($ex['treSeries']) ?> séries
                                </li>
                                <li>
                                    <i class="ti ti-list-numbers"></i>
                                    <?= escapar($ex['treRepeticoes']) ?> reps
                                </li>
                                <li>
                                    <i class="ti ti-clock"></i>
                                    <?= escapar($ex['treDescanso'])  ?> seg
                                </li>
                            </ul>

                             <!--- Instruções --->
                            <?php if (!empty($ex['exe_Instrucao'])): ?>
                                <details class="mt-3">
                                    <summary class="td-instrucao-link">
                                        Ver instruções
                                    </summary>
                                    <p class="td-muted mt-2">
                                        <?= nl2br(escapar($ex['exe_Instrucao'])) ?>
                                    </p>
                                </details>
                            <?php endif; ?>

                        </div>

                    </article>
                </div>

            <?php endforeach; ?>

        </section>

         <!--- Se tiver exercicios, vai ser renderizado o botão  --->
       <?php if ($exercicios): ?>
      <div class="text-center mt-5">
             <button type="button" class="btn btn-danger px-5 py-3 fw-bold" data-bs-toggle="modal" data-bs-target="#modalObservacao"
        >   Finalizar Treino  </button>
    </div>
<?php endif; ?>

    <?php endif; ?>

</main>



     <!-- MODAL DE OBSERVAÇÃO para digitar (opcional) -->
<div class="modal fade" id="modalObservacao" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark text-white">

            <div class="modal-header">
                <h5 class="modal-title">Finalizar Treino</h5>
                <button type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <label for="observacao" class="form-label">
                    Como foi seu treino?
                </label>

                <textarea
                    id="observacao"
                    class="form-control"
                    maxlength="150"
                    rows="3"
                    placeholder="Escreva uma observação (opcional)"
                ></textarea>

                <small class="text-secondary">
                    Máximo de 150 caracteres.
                </small>
            </div>

            <div class="modal-footer">
                <button type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">
                    Cancelar
                </button>

                <button type="button"
                    class="btn btn-danger"
                    id="btnContinuar">
                    Continuar
                </button>
            </div>

        </div>
    </div>
</div>

<!-- MODAL DE CONFIRMAÇÃO -->
<div class="modal fade" id="modalConfirmacao" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark text-white">

            <div class="modal-header">
                <h5 class="modal-title">Confirmar finalização</h5>
            </div>

            <div class="modal-body">
                Tem certeza de que deseja finalizar este treino?
            </div>

            <div class="modal-footer">
                <button type="button"
                    class="btn btn-secondary"
                    id="btnVoltar">
                    Voltar
                </button>

                <button type="button"
                    class="btn btn-danger"
                    id="btnConfirmarFinalizacao">
                    Sim, finalizar
                </button>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="script/treino-dia.js?v=<?php echo time(); ?>"> </script> 
<script>const BASE_URL = <?= json_encode(rtrim(BASE_URL, '/')) ?>;  //Utiliza na FETCH API para enviar os dados a partir da url base do projeto (RAIZ) </script>


</body>
</html>
