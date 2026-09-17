<?php
  require_once __DIR__ . '/../_inc/config.php';
  require_once __DIR__ . '/../_conn/conect.php';
  require_once __DIR__ . '/../_inc/base.php';


//Verificando se existe na sessão a ficha e o usuario logados

$idAluno = $_SESSION['usuario']['alunoID'];

if(!$idAluno) {
   redirecionarComErro('aluno/dashboard.php', 'login_naoidentificado');
   die();
}

//Selecionando ficha técnica vinculada ao aluno

try {
     $sql = "SELECT * FROM  tblFicha WHERE  idAluno = ? ORDER BY idFicha DESC LIMIT  1 ";
     $stmt = $conn ->prepare($sql);
     $stmt -> execute([$idAluno]);

     $ficha = $stmt->fetch(PDO::FETCH_ASSOC);    //Recupera os resultados e associa na variavel ficha 

     //Ficha nao existe ou nao pertence ao aluno logado
     if(!$ficha) {
      redirecionarComErro('aluno/dashboard.php', 'ficha_invalida');
     }

} catch(PDOException $e) {
     error_log("Erro ao buscar a ficha" . $e->getMessage());
     redirecionarComErro('aluno/dashboard.php', 'erro_banco' );
     die();
}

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
                  <h4>Sua ficha técnica</h4>
                  <p class="ficha-p"> Objetivo: <?=htmlspecialchars($ficha['ficObjetivo'])?> </p>
                  <br>
                  <p class="ficha-p"> Nível: <?=htmlspecialchars($ficha['ficNivel']) ?> </p>
                  <br>
                  <p class="ficha-p"> Altura: <?=htmlspecialchars($ficha['ficAltura']) ?> cm </p>
                  <br>
                  <p class="ficha-p"> Peso: <?=htmlspecialchars($ficha['ficPeso'])  ?> kg</p>
                  <br>
                  <p class="ficha-p"> Tempo de treino: <?=htmlspecialchars($ficha['ficTmpTreino'])  ?> min </p>
               </div>
               <div class="semana">
                   <div class="semana-container">
                     <h4>Sua semana de treino</h4>
                     <p> Indentificamos esses dias disponiveis de treinos na sua ficha <p>
                     <div class="dias-semana">

                     </div> 

                     <div class="dias-marcados">
                    
                     </div>
                   </div>
               </div>
          </div>
    <?php include '../_inc/footer.php'?>;
</body>
</html>