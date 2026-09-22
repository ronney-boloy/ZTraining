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
      die();
     }


     //Buscar divisão do aluno

      $sqlDivisao = "SELECT d.div_Nome
                  FROM tblAluno_Divisao ad
                  INNER JOIN tblDivisao d ON ad.idDivisao = d.idDivisao 
                  WHERE idAluno = ?";

      $stmtDivisao = $conn->prepare($sqlDivisao);
      $stmtDivisao -> execute([$idAluno]);
      
      $divisao = $stmtDivisao->fetch(PDO::FETCH_ASSOC);

           if(!$divisao) {
            redirecionarComErro('aluno/dashboard.php', 'divisao_detreino_naoencontrada');
            die();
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
    <title>Montar Treino </title>
</head>
<body>

    <?php include '../_inc/menu-aluno.php';?>
     
       <div class="container">
              <div class = "treino-montagem">
                   <h3> <div class="dash-card-icone">
                      <i class="ti ti-barbell"></i>
                 </div> Montar Treino </h3> 
                  <p> Monte o seu treino a partir das recomendações de exercicios que foram baseadas na análise de sua ficha técnica. </p> 
               </div>

               <div class="container text-center">
                   <div class="row">
                        <div class="col">
                          <span class = "ficha-label"> Objetivo: 
                          <span class="ficha-dados">  <?=htmlspecialchars($ficha['ficObjetivo'])?> </span>
                        </div>
                       <div class="col">
                             <span class = "ficha-label"> Nivel: 
                             <span class="ficha-dados">  <?=htmlspecialchars($ficha['ficNivel'])?> </span>
                      </div>
                      <div class="col">
                             <span class = "ficha-label"> Altura: 
                             <span class="ficha-dados">  <?=htmlspecialchars($ficha['ficAltura'])?> cm </span>
                      </div>
                      <div class="col">
                              <span class = "ficha-label"> Peso:
                              <span class="ficha-dados">  <?=htmlspecialchars($ficha['ficPeso']) ?> kg </span>
                      </div>
                     <div class="col">
                              <span class = "ficha-label"> Tempo de Treino:
                              <span class="ficha-dados">  <?=htmlspecialchars($ficha['ficTmpTreino'])?> min </span>
                     </div>
                     <div class="col">
                              <span class = "ficha-label"> Divisão de Treino: 
                              <span class="ficha-dados">  <?=htmlspecialchars($divisao['div_Nome'])?> </span>
                     </div>
                     <div class="col">
                             <span class="ficha-label">  <a href="fichaTecnica.php">  Editar Ficha Técnica  </span> </a>
                     </div>
                 </div>
             </div>         
               <div class="semana">
                   <div class="semana-container">
                     <h4>Seus dias de treino </h4>
                     <p> Selecione os dias e começe a montar o seu treino! <p>
                     <div class="dias-semana">

                     </div> 

                     <div class="dias-marcados">
                    
                     </div>
                   </div>
               </div>
          </div>
    <?php include '../_inc/footer.php';?>
</body>
</html>