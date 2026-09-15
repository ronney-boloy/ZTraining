<?
  require_once __DIR__ . '/../_inc/config.php';
  require_once __DIR__ . '/../_conn/conect.php';
  require_once __DIR__ . '/../_inc/base.php';

if(!isset($_SESSION['usuario'])) {
    redirecionarComSucesso('index.php','usuario_naologado');
    die();
}

$aluno = $_SESSION['usuario'];

//Selecionando ficha técnica vinculada ao aluno

$queryFicha = $conn->query("SELECT idFicha, idAluno, ficPeso, ficAltura, ficNivel, ficObjetivo, ficDia, ficTmpTreino
FROM tblFicha WHERE idFicha = ? ");
$ficha = $queryFicha->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" href="../styles/montarTreino.css?v=<?php echo time(); ?>">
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
    <title>Montar Treino </title>
</head>
<body>

    <?php include '../_inc/menu-aluno.php'?>;

          <div class="container">
              <div class = "treino-montagem">
                  <h3>Montar o meu treino </h3>  
                  <p> Recomendações de exercícios baseada na sua ficha </p> 
               </div>
               <div class="ficha">
                  <h4>Análise da sua ficha técnica</h4>
                  <p> Objetivo: <?=htmlspecialchars($ficha['ficObjetivo'])?></p>
                  <br>
                  <p> Nível: </p>
                  <br>
                  <p> Altura: </p>
                  <br>
                  <p> Peso: </p>
                  <br>
                  <p> Tempo de treino: </p>
               </div>
          </div>



    <?php include '../_inc/footer.php'?>;
</body>
</html>