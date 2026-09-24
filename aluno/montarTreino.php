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

      //Buscar dias selecionado na ficha em que ele irá treinar 
      


           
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
   
<div class="dias-container">

    <div class="dias-header">
        <div class="dash-card-icone">
            <i class="ti ti-calendar-week"></i>
        </div>
        <h4>Dias de treino</h4>
        <p>Selecione o dia, o músculo e marque os exercícios que quer treinar</p>
    </div>

    <!-- Seletor dos dias A / B / C -->
    <div class="dia-selector">
        <input type="radio" name="dia" id="dia-a" class="dia-radio-input" checked>
        <label for="dia-a" class="dia-btn">
            <span class="dia-letra">A</span>
            <span class="dia-data">Seg</span>
        </label>

        <input type="radio" name="dia" id="dia-b" class="dia-radio-input">
        <label for="dia-b" class="dia-btn">
            <span class="dia-letra">B</span>
            <span class="dia-data">Qua</span>
        </label>

        <input type="radio" name="dia" id="dia-c" class="dia-radio-input">
        <label for="dia-c" class="dia-btn">
            <span class="dia-letra">C</span>
            <span class="dia-data">Sex</span>
        </label>

    </div>

    <!-- ============ PAINEL DIA A ============ -->
    <div class="dia-painel" id="painel-dia-a">
        <p class="painel-titulo">Escolha o músculo &middot; Segunda-feira</p>

        <div class="musculo-selector">
            <input type="radio" name="musculo-a" id="musculo-a-peito" class="musculo-radio-input" checked>
            <label for="musculo-a-peito" class="musculo-btn">Peito</label>

            <input type="radio" name="musculo-a" id="musculo-a-costas" class="musculo-radio-input">
            <label for="musculo-a-costas" class="musculo-btn">Costas</label>

            <input type="radio" name="musculo-a" id="musculo-a-ombro" class="musculo-radio-input">
            <label for="musculo-a-ombro" class="musculo-btn">Ombro</label>

            <input type="radio" name="musculo-a" id="musculo-a-perna" class="musculo-radio-input">
            <label for="musculo-a-perna" class="musculo-btn">Perna</label>

            <input type="radio" name="musculo-a" id="musculo-a-braco" class="musculo-radio-input">
            <label for="musculo-a-braco" class="musculo-btn">Braço</label>

            <input type="radio" name="musculo-a" id="musculo-a-abdomen" class="musculo-radio-input">
            <label for="musculo-a-abdomen" class="musculo-btn">Abdômen</label>

        </div>

        <!-- formulário de seleção de exercícios do dia A (pronto para futura integração com o backend) -->
        <form class="form-treino-dia" id="form-dia-a">
        <div class="exercicios-painel" id="ex-a-peito">
            <div class="exercicios-grid">
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_a[]" value="a-peito-supino-reto" id="check-a-peito-supino-reto" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Supino+Reto" alt="Supino Reto" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Supino Reto</span>
                        <span class="exercicio-detalhe">4 séries x 10 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_a[]" value="a-peito-supino-inclinado" id="check-a-peito-supino-inclinado" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Supino+Inclinado" alt="Supino Inclinado" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Supino Inclinado</span>
                        <span class="exercicio-detalhe">3 séries x 12 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_a[]" value="a-peito-crucifixo" id="check-a-peito-crucifixo" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Crucifixo" alt="Crucifixo" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Crucifixo</span>
                        <span class="exercicio-detalhe">3 séries x 12 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_a[]" value="a-peito-crossover" id="check-a-peito-crossover" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Crossover" alt="Crossover" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Crossover</span>
                        <span class="exercicio-detalhe">3 séries x 15 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
            </div>
        </div>

        <div class="exercicios-painel" id="ex-a-costas">
            <div class="exercicios-grid">
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_a[]" value="a-costas-puxada-frontal" id="check-a-costas-puxada-frontal" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Puxada+Frontal" alt="Puxada Frontal" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Puxada Frontal</span>
                        <span class="exercicio-detalhe">4 séries x 10 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_a[]" value="a-costas-remada-curvada" id="check-a-costas-remada-curvada" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Remada+Curvada" alt="Remada Curvada" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Remada Curvada</span>
                        <span class="exercicio-detalhe">4 séries x 10 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_a[]" value="a-costas-remada-baixa" id="check-a-costas-remada-baixa" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Remada+Baixa" alt="Remada Baixa" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Remada Baixa</span>
                        <span class="exercicio-detalhe">3 séries x 12 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
            </div>
        </div>

        <div class="exercicios-painel" id="ex-a-ombro">
            <div class="exercicios-grid">
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_a[]" value="a-ombro-desenvolvimento" id="check-a-ombro-desenvolvimento" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Desenvolvimento" alt="Desenvolvimento" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Desenvolvimento</span>
                        <span class="exercicio-detalhe">4 séries x 10 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_a[]" value="a-ombro-elevacao-lateral" id="check-a-ombro-elevacao-lateral" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Elevação+Lateral" alt="Elevação Lateral" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Elevação Lateral</span>
                        <span class="exercicio-detalhe">3 séries x 15 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
            </div>
        </div>

        <div class="exercicios-painel" id="ex-a-perna">
            <div class="exercicios-grid">
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_a[]" value="a-perna-agachamento-livre" id="check-a-perna-agachamento-livre" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Agachamento+Livre" alt="Agachamento Livre" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Agachamento Livre</span>
                        <span class="exercicio-detalhe">4 séries x 10 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_a[]" value="a-perna-leg-press" id="check-a-perna-leg-press" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Leg+Press" alt="Leg Press" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Leg Press</span>
                        <span class="exercicio-detalhe">4 séries x 12 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
            </div>
        </div>

        <div class="exercicios-painel" id="ex-a-braco">
            <div class="exercicios-grid">
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_a[]" value="a-braco-rosca-direta" id="check-a-braco-rosca-direta" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Rosca+Direta" alt="Rosca Direta" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Rosca Direta</span>
                        <span class="exercicio-detalhe">3 séries x 12 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_a[]" value="a-braco-triceps-corda" id="check-a-braco-triceps-corda" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Tríceps+Corda" alt="Tríceps Corda" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Tríceps Corda</span>
                        <span class="exercicio-detalhe">3 séries x 12 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
            </div>
        </div>

        <div class="exercicios-painel" id="ex-a-abdomen">
            <div class="exercicios-grid">
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_a[]" value="a-abdomen-abdominal-supra" id="check-a-abdomen-abdominal-supra" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Abdominal+Supra" alt="Abdominal Supra" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Abdominal Supra</span>
                        <span class="exercicio-detalhe">3 séries x 20 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_a[]" value="a-abdomen-prancha" id="check-a-abdomen-prancha" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Prancha" alt="Prancha" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Prancha</span>
                        <span class="exercicio-detalhe">3 séries x 40 segundos</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
            </div>
        </div>

            <div class="salvar-treino-bar">
                <button type="submit" class="btn-salvar-treino">
                    <i class="ti ti-device-floppy"></i>
                    Salvar treino de Segunda
                </button>
            </div>
        </form>
    </div>

    <!-- ============ PAINEL DIA B ============ -->
    <div class="dia-painel" id="painel-dia-b">
        <p class="painel-titulo">Escolha o músculo &middot; Quarta-feira</p>

        <div class="musculo-selector">
            <input type="radio" name="musculo-b" id="musculo-b-peito" class="musculo-radio-input" checked>
            <label for="musculo-b-peito" class="musculo-btn">Peito</label>

            <input type="radio" name="musculo-b" id="musculo-b-costas" class="musculo-radio-input">
            <label for="musculo-b-costas" class="musculo-btn">Costas</label>

            <input type="radio" name="musculo-b" id="musculo-b-ombro" class="musculo-radio-input">
            <label for="musculo-b-ombro" class="musculo-btn">Ombro</label>

            <input type="radio" name="musculo-b" id="musculo-b-perna" class="musculo-radio-input">
            <label for="musculo-b-perna" class="musculo-btn">Perna</label>

            <input type="radio" name="musculo-b" id="musculo-b-braco" class="musculo-radio-input">
            <label for="musculo-b-braco" class="musculo-btn">Braço</label>

            <input type="radio" name="musculo-b" id="musculo-b-abdomen" class="musculo-radio-input">
            <label for="musculo-b-abdomen" class="musculo-btn">Abdômen</label>

        </div>

        <!-- formulário de seleção de exercícios do dia B (pronto para futura integração com o backend) -->
        <form class="form-treino-dia" id="form-dia-b">
        <div class="exercicios-painel" id="ex-b-peito">
            <div class="exercicios-grid">
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_b[]" value="b-peito-supino-reto" id="check-b-peito-supino-reto" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Supino+Reto" alt="Supino Reto" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Supino Reto</span>
                        <span class="exercicio-detalhe">4 séries x 10 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_b[]" value="b-peito-supino-inclinado" id="check-b-peito-supino-inclinado" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Supino+Inclinado" alt="Supino Inclinado" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Supino Inclinado</span>
                        <span class="exercicio-detalhe">3 séries x 12 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_b[]" value="b-peito-crucifixo" id="check-b-peito-crucifixo" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Crucifixo" alt="Crucifixo" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Crucifixo</span>
                        <span class="exercicio-detalhe">3 séries x 12 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_b[]" value="b-peito-crossover" id="check-b-peito-crossover" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Crossover" alt="Crossover" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Crossover</span>
                        <span class="exercicio-detalhe">3 séries x 15 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
            </div>
        </div>

        <div class="exercicios-painel" id="ex-b-costas">
            <div class="exercicios-grid">
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_b[]" value="b-costas-puxada-frontal" id="check-b-costas-puxada-frontal" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Puxada+Frontal" alt="Puxada Frontal" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Puxada Frontal</span>
                        <span class="exercicio-detalhe">4 séries x 10 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_b[]" value="b-costas-remada-curvada" id="check-b-costas-remada-curvada" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Remada+Curvada" alt="Remada Curvada" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Remada Curvada</span>
                        <span class="exercicio-detalhe">4 séries x 10 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_b[]" value="b-costas-remada-baixa" id="check-b-costas-remada-baixa" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Remada+Baixa" alt="Remada Baixa" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Remada Baixa</span>
                        <span class="exercicio-detalhe">3 séries x 12 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
            </div>
        </div>

        <div class="exercicios-painel" id="ex-b-ombro">
            <div class="exercicios-grid">
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_b[]" value="b-ombro-desenvolvimento" id="check-b-ombro-desenvolvimento" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Desenvolvimento" alt="Desenvolvimento" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Desenvolvimento</span>
                        <span class="exercicio-detalhe">4 séries x 10 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_b[]" value="b-ombro-elevacao-lateral" id="check-b-ombro-elevacao-lateral" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Elevação+Lateral" alt="Elevação Lateral" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Elevação Lateral</span>
                        <span class="exercicio-detalhe">3 séries x 15 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
            </div>
        </div>

        <div class="exercicios-painel" id="ex-b-perna">
            <div class="exercicios-grid">
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_b[]" value="b-perna-agachamento-livre" id="check-b-perna-agachamento-livre" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Agachamento+Livre" alt="Agachamento Livre" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Agachamento Livre</span>
                        <span class="exercicio-detalhe">4 séries x 10 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_b[]" value="b-perna-leg-press" id="check-b-perna-leg-press" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Leg+Press" alt="Leg Press" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Leg Press</span>
                        <span class="exercicio-detalhe">4 séries x 12 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
            </div>
        </div>

        <div class="exercicios-painel" id="ex-b-braco">
            <div class="exercicios-grid">
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_b[]" value="b-braco-rosca-direta" id="check-b-braco-rosca-direta" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Rosca+Direta" alt="Rosca Direta" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Rosca Direta</span>
                        <span class="exercicio-detalhe">3 séries x 12 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_b[]" value="b-braco-triceps-corda" id="check-b-braco-triceps-corda" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Tríceps+Corda" alt="Tríceps Corda" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Tríceps Corda</span>
                        <span class="exercicio-detalhe">3 séries x 12 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
            </div>
        </div>

        <div class="exercicios-painel" id="ex-b-abdomen">
            <div class="exercicios-grid">
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_b[]" value="b-abdomen-abdominal-supra" id="check-b-abdomen-abdominal-supra" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Abdominal+Supra" alt="Abdominal Supra" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Abdominal Supra</span>
                        <span class="exercicio-detalhe">3 séries x 20 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_b[]" value="b-abdomen-prancha" id="check-b-abdomen-prancha" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Prancha" alt="Prancha" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Prancha</span>
                        <span class="exercicio-detalhe">3 séries x 40 segundos</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
            </div>
        </div>

            <div class="salvar-treino-bar">
                <button type="submit" class="btn-salvar-treino">
                    <i class="ti ti-device-floppy"></i>
                    Salvar treino de Quarta
                </button>
            </div>
        </form>
    </div>

    <!-- ============ PAINEL DIA C ============ -->
    <div class="dia-painel" id="painel-dia-c">
        <p class="painel-titulo">Escolha o músculo &middot; Sexta-feira</p>

        <div class="musculo-selector">
            <input type="radio" name="musculo-c" id="musculo-c-peito" class="musculo-radio-input" checked>
            <label for="musculo-c-peito" class="musculo-btn">Peito</label>

            <input type="radio" name="musculo-c" id="musculo-c-costas" class="musculo-radio-input">
            <label for="musculo-c-costas" class="musculo-btn">Costas</label>

            <input type="radio" name="musculo-c" id="musculo-c-ombro" class="musculo-radio-input">
            <label for="musculo-c-ombro" class="musculo-btn">Ombro</label>

            <input type="radio" name="musculo-c" id="musculo-c-perna" class="musculo-radio-input">
            <label for="musculo-c-perna" class="musculo-btn">Perna</label>

            <input type="radio" name="musculo-c" id="musculo-c-braco" class="musculo-radio-input">
            <label for="musculo-c-braco" class="musculo-btn">Braço</label>

            <input type="radio" name="musculo-c" id="musculo-c-abdomen" class="musculo-radio-input">
            <label for="musculo-c-abdomen" class="musculo-btn">Abdômen</label>

        </div>

        <!-- formulário de seleção de exercícios do dia C (pronto para futura integração com o backend) -->
        <form class="form-treino-dia" id="form-dia-c">
        <div class="exercicios-painel" id="ex-c-peito">
            <div class="exercicios-grid">
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_c[]" value="c-peito-supino-reto" id="check-c-peito-supino-reto" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Supino+Reto" alt="Supino Reto" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Supino Reto</span>
                        <span class="exercicio-detalhe">4 séries x 10 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_c[]" value="c-peito-supino-inclinado" id="check-c-peito-supino-inclinado" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Supino+Inclinado" alt="Supino Inclinado" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Supino Inclinado</span>
                        <span class="exercicio-detalhe">3 séries x 12 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_c[]" value="c-peito-crucifixo" id="check-c-peito-crucifixo" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Crucifixo" alt="Crucifixo" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Crucifixo</span>
                        <span class="exercicio-detalhe">3 séries x 12 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_c[]" value="c-peito-crossover" id="check-c-peito-crossover" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Crossover" alt="Crossover" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Crossover</span>
                        <span class="exercicio-detalhe">3 séries x 15 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
            </div>
        </div>

        <div class="exercicios-painel" id="ex-c-costas">
            <div class="exercicios-grid">
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_c[]" value="c-costas-puxada-frontal" id="check-c-costas-puxada-frontal" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Puxada+Frontal" alt="Puxada Frontal" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Puxada Frontal</span>
                        <span class="exercicio-detalhe">4 séries x 10 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_c[]" value="c-costas-remada-curvada" id="check-c-costas-remada-curvada" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Remada+Curvada" alt="Remada Curvada" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Remada Curvada</span>
                        <span class="exercicio-detalhe">4 séries x 10 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_c[]" value="c-costas-remada-baixa" id="check-c-costas-remada-baixa" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Remada+Baixa" alt="Remada Baixa" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Remada Baixa</span>
                        <span class="exercicio-detalhe">3 séries x 12 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
            </div>
        </div>

        <div class="exercicios-painel" id="ex-c-ombro">
            <div class="exercicios-grid">
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_c[]" value="c-ombro-desenvolvimento" id="check-c-ombro-desenvolvimento" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Desenvolvimento" alt="Desenvolvimento" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Desenvolvimento</span>
                        <span class="exercicio-detalhe">4 séries x 10 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_c[]" value="c-ombro-elevacao-lateral" id="check-c-ombro-elevacao-lateral" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Elevação+Lateral" alt="Elevação Lateral" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Elevação Lateral</span>
                        <span class="exercicio-detalhe">3 séries x 15 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
            </div>
        </div>

        <div class="exercicios-painel" id="ex-c-perna">
            <div class="exercicios-grid">
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_c[]" value="c-perna-agachamento-livre" id="check-c-perna-agachamento-livre" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Agachamento+Livre" alt="Agachamento Livre" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Agachamento Livre</span>
                        <span class="exercicio-detalhe">4 séries x 10 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_c[]" value="c-perna-leg-press" id="check-c-perna-leg-press" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Leg+Press" alt="Leg Press" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Leg Press</span>
                        <span class="exercicio-detalhe">4 séries x 12 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
            </div>
        </div>

        <div class="exercicios-painel" id="ex-c-braco">
            <div class="exercicios-grid">
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_c[]" value="c-braco-rosca-direta" id="check-c-braco-rosca-direta" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Rosca+Direta" alt="Rosca Direta" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Rosca Direta</span>
                        <span class="exercicio-detalhe">3 séries x 12 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_c[]" value="c-braco-triceps-corda" id="check-c-braco-triceps-corda" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Tríceps+Corda" alt="Tríceps Corda" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Tríceps Corda</span>
                        <span class="exercicio-detalhe">3 séries x 12 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
            </div>
        </div>

        <div class="exercicios-painel" id="ex-c-abdomen">
            <div class="exercicios-grid">
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_c[]" value="c-abdomen-abdominal-supra" id="check-c-abdomen-abdominal-supra" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Abdominal+Supra" alt="Abdominal Supra" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Abdominal Supra</span>
                        <span class="exercicio-detalhe">3 séries x 20 repetições</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
                <label class="exercicio-card">
                    <input type="checkbox" name="exercicios_dia_c[]" value="c-abdomen-prancha" id="check-c-abdomen-prancha" class="exercicio-checkbox">
                    <img src="https://placehold.co/72x72/111111/ff3333?text=Prancha" alt="Prancha" class="exercicio-img" loading="lazy">
                    <div class="exercicio-info">
                        <span class="exercicio-nome">Prancha</span>
                        <span class="exercicio-detalhe">3 séries x 40 segundos</span>
                    </div>
                    <span class="exercicio-check"><i class="ti ti-check"></i></span>
                </label>
            </div>
        </div>

            <div class="salvar-treino-bar">
                <button type="submit" class="btn-salvar-treino">
                    <i class="ti ti-device-floppy"></i>
                    Salvar treino de Sexta
                </button>
            </div>
        </form>
    </div>

</div>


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
});
</script>
 
</body>
</html>