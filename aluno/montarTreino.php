<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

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
     $sql = "SELECT * FROM  tblFicha WHERE  idAluno = ?  ORDER BY idFicha DESC LIMIT  1 ";
     $stmt = $conn ->prepare($sql);
     $stmt -> execute([$idAluno]);

     $ficha = $stmt->fetch(PDO::FETCH_ASSOC);    //Recupera os resultados e associa na variavel ficha 

     //Ficha nao existe ou nao pertence ao aluno logado
     if(!$ficha) {
      redirecionarComErro('aluno/dashboard.php', 'ficha_invalida');
      die();
     }


     //Buscar divisão do aluno

      $sqlDivisao = "SELECT ad.idDivisao_Aluno, d.div_Nome
                  FROM tblAluno_Divisao ad
                  INNER JOIN tblDivisao d ON ad.idDivisao = d.idDivisao 
                  WHERE ad.idAluno = ?";

      $stmtDivisao = $conn->prepare($sqlDivisao);
      $stmtDivisao -> execute([$idAluno]);
      
      $divisoesAluno = $stmtDivisao->fetchAll(PDO::FETCH_ASSOC); //Como o aluno pode ter várias divisões, vamos buscar todas e armazena-las.

           if(!$divisoesAluno) {
            redirecionarComErro('aluno/dashboard.php', 'divisao_detreino_naoencontrada');
            die();
           }

      $divisao = array_column($divisoesAluno, 'div_Nome');
        //Guardo o id para procurar os dias de treino vinculados a essa divisão do aluno
        //Tal aluno possue tal divisão e tal divisão posui tais dias
      $idsVinculo = array_column($divisoesAluno, 'idDivisao_Aluno');    

      //Buscar dias selecionado na ficha em que ele irá treinar e letra 
      
      $placeholders = implode(',', array_fill(0, count($idsVinculo), '?'));

      $sqlDias = "SELECT ad.idAlunoDivisaoDia, d.idDias, ad.letra
                  FROM tblAluno_divisao_dias ad
                  INNER JOIN tblDias d ON ad.idDias = d.idDias
                  WHERE ad.idDivisao_Aluno IN ($placeholders)
                  ORDER BY ad.letra ASC";

       $stmtDias = $conn->prepare($sqlDias);
       $stmtDias -> execute($idsVinculo);      
       
       $diasTreino = $stmtDias->fetchAll(PDO::FETCH_ASSOC);

       $diasSemana = [
         1 => 'Seg',
         2 => 'Ter',
         3 => 'Qua',
         4 => 'Qui',
         5 => 'Sex',
         6 => 'Sáb',
         7 => 'Dom',
       ]; 

       //Buscar os musculos do banco

       $sqlMusculos = "SELECT idMusculo, muscNome FROM tblMusculo ORDER BY muscNome ASC";
       $stmtMusculos = $conn->prepare($sqlMusculos);
       $stmtMusculos -> execute();
       $musculos = $stmtMusculos->fetchAll(PDO::FETCH_ASSOC); 
           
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
                          <span class = "ficha-label"> Objetivo: </span>
                          <span class="ficha-dados">  <?=htmlspecialchars($ficha['ficObjetivo'])?> </span>
                        </div>
                       <div class="col">
                             <span class = "ficha-label"> Nivel: </span>
                             <span class="ficha-dados">  <?=htmlspecialchars($ficha['ficNivel'])?> </span>
                      </div>
                      <div class="col">
                             <span class = "ficha-label"> Altura: </span>
                             <span class="ficha-dados">  <?=htmlspecialchars($ficha['ficAltura'])?> cm </span>
                      </div>
                      <div class="col">
                              <span class = "ficha-label"> Peso: </span>
                              <span class="ficha-dados">  <?=htmlspecialchars($ficha['ficPeso']) ?> kg </span>
                      </div>
                     <div class="col">
                              <span class = "ficha-label"> Tempo de Treino: </span>
                              <span class="ficha-dados">  <?=htmlspecialchars($ficha['ficTmpTreino'])?> min </span>
                     </div>
                     <div class="col">
                              <span class = "ficha-label"> Divisão de Treino: </span>
                              <span class="ficha-dados">  <?=htmlspecialchars (implode(', ', $divisao))?> </span>
                     </div>
                     <div class="col">
                             <span class="ficha-label">  <a href="fichaTecnica.php">  Editar Ficha Técnica  </a> </span>
                     </div>
                 </div>
             </div>      
    </div>
<div class="dias-container">

    <div class="dias-header">
        <div class="dash-card-icone">
            <i class="ti ti-calendar-week"></i>
        </div>
        <h4>Dias de treino</h4>
        <p>Selecione o dia, o músculo e marque os exercícios</p>
    </div>

    <!-- Seletor dos dias----->
    <div class="dia-selector">
     <?php foreach ($diasTreino as $i => $dia): 
      //ID unico para cada input de dia, baseado no idAlunoDivisaoDia, pois cada dia tem um id unico no banco de dados
        $id = 'dia-' . (int)$dia['idAlunoDivisaoDia']; ?>
            <input type="radio" name="dia" id="<?= $id ?>" class="dia-radio-input"
               value="<?= (int)$dia['idAlunoDivisaoDia'] ?>" <?= $i === 0 ? 'checked' : '' ?>>
                 <label for="<?= $id ?>" class="dia-btn">
                   <span class="dia-letra"><?= htmlspecialchars($dia['letra']) ?></span>
                   <span class="dia-data"><?= $diasSemana[$dia['idDias']] ?? '?' ?></span>
                </label>
      <?php endforeach; ?>
    </div>



    <!--- Seletores de Músculos --->
<?php foreach ($diasTreino as $i => $dia):
        $idDia = (int) $dia['idAlunoDivisaoDia'];?>
        <div class="dia-painel <?= $i === 0 ? 'ativo' : '' ?>" id="painel-dia-<?= $idDia ?>" data-dia="<?= $idDia ?>">
            <p class="painel-titulo">Escolha o músculo &middot; Treino <?= htmlspecialchars($dia['letra']) ?>
               (<?=  $diasSemana[$dia['idDias']] ?? '?' ?>)
            </p>
          <div class = "musculo-selector">  
               <?php foreach ($musculos as $j => $musculo):
                  $idMusc =  'musculo-' . $idDia . '-' . (int)$musculo['idMusculo'];  ?>
                     <input type ="radio" name = "musculo-<?= $idDia  ?>"
                     id = "<?= $idMusc ?>"
                     class = "musculo-radio-input"
                     value = "<?=(int) $musculo['idMusculo'] ?>"
                     <?= $j == 0 ? 'checked' : '' ?>>
                        <label for = "<?= $idMusc?>" class = "musculo-btn">
                          <?=  htmlspecialchars($musculo['muscNome']) ?>
                        </label>
                 <?php endforeach;?>       
          </div>  
          <!----Entra aqui a listta de exercicios que irão aparecer---->          
    </div>

  <?php endforeach;?> 
</div>   
    <?php include '../_inc/footer.php';?>

    <div class="toast-salvo" id="toastSalvo">
    <div class="toast-salvo-icone"><i class="ti ti-circle-check"></i></div>
    <div class="toast-salvo-texto">
        <span class="toast-salvo-titulo">Treino salvo!</span>
        <span class="toast-salvo-sub">Redirecionando para o dashboard...</span>
    </div>
</div>
 
<script>
document.addEventListener('DOMContentLoaded', function () {
    var toast = document.getElementById('toastSalvo');
    var forms = document.querySelectorAll('.form-treino-dia');
 
    forms.forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
 
            // TODO: quando tiver o backend pronto, envie os dados aqui antes de redirecionar, ex:
            // fetch('salvarTreino.php', { method: 'POST', body: new FormData(form) });
 
            toast.classList.add('toast-salvo-visivel');
 
            setTimeout(function () {
                window.location.href = 'dashboard.php';
            }, 1800);
        });
    });

    //Código para a mudaança do painel

    var dias = document.querySelectorAll('.dia-radio-input')

           dias.forEach (function(radioDias) { //Percorre a classe a atribuii a função

                radioDias.addEventListener('change', function() {
                    //Escondendo os outros paineis
                      document.querySelectorAll('.dia-painel').forEach(function(painel) {
                        painel.classList.remove('ativo')
                      })

                    //Mostrando o painel escolhido correspondente  
                    var painelEscolhido = window.document.getElementById('painel-dia-' + this.value)
                       if(painelEscolhido) {
                            painelEscolhido.classList.add('ativo')
                       }
                })
         })
});
</script>
 
</body>
</html>