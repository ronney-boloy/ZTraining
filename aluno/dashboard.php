<?php
  require_once __DIR__ . '/../_inc/config.php';
  require_once __DIR__ . '/../_conn/conect.php';
  require_once __DIR__ . '/../_inc/base.php';

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario'])) {
    header('Location: ' . BASE_URL . '/login.php');
    exit;
}
 
$aluno = $_SESSION['usuario'];
$idAluno = $aluno['alunoID'];


 //Config o dia atual
date_default_timezone_set('America/Sao_Paulo');



$diasSemana = [
    1 => 'Seg',
    2 => 'Ter',
    3 => 'Qua',
    4 => 'Qui',
    5 => 'Sex',
    6 => 'Sáb',
    7 => 'Dom'
];

$diaHoje = $diasSemana[(int) date('N')]; //A função date('N') retorna um número de 1 a 7, começando na segunda-feira.
//Ex: 1 - Seg, 2 - Ter, 3 - Qua e etc 
//Dps transforma em array paraa podermos acessaar ddesa forma o valor

$temTreinoHoje = false;
$treinoHoje = null;


try {

   //1° Consulta SQL - Procura o  id do treino, o  nome e a letra
    $sql = "
        SELECT
            t.idTreino,
            t.treNome,
            adi.letra,
            COUNT(te.idTreino_Exercicio) AS qtdExercicios
        FROM tblTreino t

        INNER JOIN tblAluno_divisao_dias adi   
            ON adi.idAlunoDivisaoDia = t.idAlunoDivisaoDia

        INNER JOIN tblAluno_Divisao ad
            ON ad.idDivisao_Aluno = adi.idDivisao_Aluno

        INNER JOIN tblDias d  ON 
        d.idDias = adi.idDias  

        LEFT JOIN tblTreino_Exercicio te
            ON te.idTreino = t.idTreino

        WHERE t.idAluno = ?
          AND ad.idAluno = ?
          AND d.diaNome =  ?

        GROUP BY
            t.idTreino,
            t.treNome,
            adi.letra

        HAVING COUNT(te.idTreino_Exercicio) > 0

        ORDER BY t.idTreino DESC
        LIMIT 1
    ";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$idAluno, $idAluno, $diaHoje]);

    $treinoHoje = $stmt->fetch(PDO::FETCH_ASSOC);

    $temTreinoHoje = (bool) $treinoHoje;


    // 2° Consulta SQL - Busca o próximo treino montado que o aluno ainda não finalizou.
$sql = "
    SELECT
        t.idTreino,
        t.treNome,
        adi.letra,
        d.diaNome,
        COUNT(te.idTreino_Exercicio) AS qtdExercicios
    FROM tblTreino t

    INNER JOIN tblAluno_divisao_dias adi
        ON adi.idAlunoDivisaoDia = t.idAlunoDivisaoDia

    INNER JOIN tblAluno_Divisao ad
        ON ad.idDivisao_Aluno = adi.idDivisao_Aluno

    INNER JOIN tblDias d
        ON d.idDias = adi.idDias

    INNER JOIN tblTreino_Exercicio te
        ON te.idTreino = t.idTreino

    WHERE t.idAluno = ?
      AND ad.idAluno = ?
      AND d.diaNome IN ('Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb', 'Dom')
      AND NOT EXISTS (
          SELECT 1
          FROM tblRegistroTreino r
          WHERE r.idTreino = t.idTreino
            AND r.idAluno = t.idAluno
            AND r.regStatus = 'finalizado'
      )

    GROUP BY t.idTreino, t.treNome, adi.letra, d.diaNome

    ORDER BY
        MOD(FIELD(d.diaNome, 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb', 'Dom') - ? + 7, 7),
        adi.letra ASC,
        t.idTreino DESC
    LIMIT 1
";

// Usa a data de São Paulo configurada no início do dashboard.
$stmt = $conn->prepare($sql);
$stmt->execute([$idAluno, $idAluno, (int) date('N')]);

$treinoHoje = $stmt->fetch(PDO::FETCH_ASSOC);
$temTreinoHoje = (bool) $treinoHoje;

} catch (PDOException $e) {
    error_log('Erro ao buscar treino de hoje: ' . $e->getMessage());
}

?>


 <!DOCTYPE html>
 <html lang="pt-br">

 <head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" href="../styles/dashboard.css?v=<?php echo time(); ?>">
   <link rel="stylesheet" href="../styles/footer.css?v=<?php echo time(); ?>">
   <link rel="stylesheet" href="../styles/menu.css?v=<?php echo time(); ?>">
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
   <title>ZTraining | Dashboard Aluno </title>



 </head>

 <body>
   <?php include '../_inc/menu-aluno.php';?>
    <div class="dash-wrapper">
        <div class="container dash-container">
 
            <!-- ------------CABEÇALHO DE BOAS-VINDAS------------ -->
            <div class="dash-header">
                <h1>Olá, <span><?= htmlspecialchars($aluno['nome']) ?></span></h1>
                <p>Venha conferir o seu treino de hoje!</p>
            </div>
 
            <!-- ------------TREINO DE HOJE------------ -->
            <!-- Só deve renderizar quando o aluno já tiver um treino montado -->
            <?php if ($temTreinoHoje): ?>
            <div class="treino-hoje">
                <div class="treino-hoje-icone">
                    <i class="ti ti-flame"></i>
                </div>
 
                <div class="treino-hoje-info">
                    <span class="treino-hoje-label">Treino de hoje: 
                      <?= htmlspecialchars($treinoHoje['letra'])?>
                    </span>
                    <h2><?= htmlspecialchars($treinoHoje['treNome']) ?></h2>
                    <div class="treino-hoje-meta">
                        <span><i class="ti ti-clock"></i> 60 minutos</span>
                        <span><i class="ti ti-list-check"></i> <?= (int) $treinoHoje['qtdExercicios'] ?> Exercicios</span>
                    </div>
                </div>
 
                 <a href="treinoDia.php?idTreino=<?= (int) $treinoHoje['idTreino'] ?>"
                    class="btn-treino-hoje">  Iniciar treino </a>
            </div>
            <?php endif; ?>
 
            <!-- ------------SEÇÕES PRINCIPAIS------------ -->
          <!---1° Seção de cards com links para as principais funcionalidades do dashboard--->
             <div class="dash-header-secao1">
                <h2>  <i class="ti ti-minus"></i>  Monte e verifique os seus treinos já realizados  <i class="ti ti-minus"></i> </h2>
                <p>Começe montando o seu treino e logo em seguida poderá acompanhar o seu histórico após a conclusão de um treino!</p>
            </div>

        <div class="container-cards">
              <!----MONTAR TREINO---->
                <div class="col">
                    <a href="montarTreino.php" class="dash-card">
                        <div class="dash-card-icone">
                            <i class="ti ti-barbell"></i>
                        </div>
                        <h3>Montar Treino</h3>
                        <p>Monte o seu treino com base nas recomendações do sistema de acordo com a sua ficha técnica!</p>
                     </a>
                </div>
                <!----TREINOS REALIZADOS---->
                <div class="col">
                    <a href="historico.php" class="dash-card">
                        <div class="dash-card-icone">
                            <i class="ti ti-history"></i>
                        </div>
                        <h3>Treinos Realizados</h3>
                        <p>Veja o histórico completo dos treinos em que você já concluiu.</p>
                    </a>
                </div>
            </div>

     <!---2° Seção de cards com links para as principais funcionalidades do dashboard--->
     <div class="dash-header-secao1">
          <h2>  <i class="ti ti-minus"></i>  Edite a sua ficha técnica e os seus treinos  <i class="ti ti-minus"></i> </h2>
            <p>Atualize suas informações e ajuste seus treinos conforme necessário.</p>
       </div>

            <div class="container-cards">
                   <!----EDITAR MEUS TREINOS---->
                <div class="col">
                    <a href="editarTreinos.php" class="dash-card">
                        <div class="dash-card-icone">
                            <i class="ti ti-pencil"></i>
                        </div>
                        <h3>Editar Meus Treinos</h3>
                        <p>Ajuste exercícios, séries e dias dos treinos que você já montou.</p>
                    </a>
                </div>
 
                <!----EDITAR FICHA TÉCNICA---->
                <div class="col">
                    <a href="ficha.php" class="dash-card">
                        <div class="dash-card-icone">
                            <i class="ti ti-clipboard-text"></i>
                        </div>
                        <h3>Editar Ficha Técnica</h3>
                        <p>Atualize peso, altura, objetivo, nível e limitações físicas.</p>
                    </a>
                </div>
            </div>

          <!---3° Seção mostrando o progresso caso o aluno já tenha realizado treinos
          
    <div class="dash-header-progresso">
      
         <h1> <i class="ti-arrow-left"> </i> Acompanhe o seu <span> progresso</span> <i class="ti-arrow-left"> </i> </h1>
         <p>Veja os seus dados</p>
    </div>
           
   <div class="container my-5">
     <div class="row g-4 align-items-center">

       <div class="col-12 col-md-6">
         <div id="carouselExample" class="carousel slide">
           <div class="carousel-inner">
             <div class="carousel-item active">
               <img src="../images/banner-3.jpg" class="d-block w-100" alt="...">
             </div>
             <div class="carousel-item">
               <img src="../images/banner-4.jpg" class="d-block w-100" alt="...">
             </div>
             <div class="carousel-item">
               <img src="../images/Banner.png" class="d-block w-100" alt="...">
             </div>
           </div>
           <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
             <span class="carousel-control-prev-icon" aria-hidden="true"></span>
             <span class="visually-hidden">Previous</span>
           </button>
           <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
             <span class="carousel-control-next-icon" aria-hidden="true"></span>
             <span class="visually-hidden">Next</span>
           </button>
          </div>
        </div>
      </div>
    </div>  -->  


  </div>
 </div>
 
    <!-- -------------------------------------footer----------------------------------------- -->
 
    <?php include '../_inc/footer.php'; ?>
 
    <!---JavaScript do Bootstrap para algumas animações CSS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
 </body>

 </html>