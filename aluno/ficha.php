<?php

require_once __DIR__ . '/../_conn/conect.php';
require_once __DIR__ . '/../_inc/config.php';
require_once __DIR__ . '/../_inc/base.php';

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario'])) {
    redirecionarComErro('login.php' ,'usuario_naologado' );
    exit;
}

//vai me dizer as informações do usuário
$usuario = $_SESSION['usuario'];

//vai pegar o id do usuário
$idUsuario = $usuario['id'];
//vai pegar o id do aluno()
$idAluno   = $usuario['alunoID'];

// Vou buscar a ficha do aluno
/*Tntei usar o ? mas não deu, coloquei igual o do Nelci*/ 
$queryFicha = $conn->prepare("SELECT * FROM tblFicha WHERE idAluno = :idAluno ");

$queryFicha ->bindValue(':idAluno', $idAluno);
$queryFicha ->execute();

$ficha = $queryFicha ->fetch(PDO::FETCH_ASSOC);

// Verifica se a ficha existe
if (!$ficha) {
    redirecionarComErro('aluno/fichaTecnica.php', 'ficha_nao_encontrada');
    exit;
}

$idFicha = $ficha['idFicha'];

/* Busca os dias que já foram selecionados(essa variavel pega só os dias selecionados na ficha do aluno) 
Pega tds os dias relacionado aquela ficha(já que no banco guarda "separado")*/
$sqlDiasSelecionados = $conn->prepare("SELECT idDias FROM tblficha_dias WHERE idFicha = :idFicha ");

$sqlDiasSelecionados->bindValue(':idFicha', $idFicha);
$sqlDiasSelecionados->execute();

$diasSelecionados = $sqlDiasSelecionados->fetchAll(PDO::FETCH_COLUMN);

// Busca as divisões que já foram selecionadas
$sqlDivisoesSelecionadas = $conn->prepare("SELECT idDivisao FROM tblAluno_Divisao WHERE idAluno = :idAluno ");

$sqlDivisoesSelecionadas->bindValue(':idAluno', $idAluno);
$sqlDivisoesSelecionadas->execute();

$divisoesSelecionadas = $sqlDivisoesSelecionadas->fetchAll(PDO::FETCH_COLUMN);

//busca as lesões selecionadas 

$sqlLesoesSelecionadas = $conn->prepare("SELECT idLesao FROM tblAluno_Lesao WHERE idAluno = :idAluno");

$sqlLesoesSelecionadas->bindValue(':idAluno', $idAluno);
$sqlLesoesSelecionadas->execute();

$lesoesSelecionadas = $sqlLesoesSelecionadas->fetchAll(PDO::FETCH_COLUMN);

//  Busca todas as lesões disponíveis
$lesoesQuery = $conn->query("SELECT idLesao, lesNome FROM tblLesao ORDER BY lesNome ASC");

$lesoes = $lesoesQuery->fetchAll(PDO::FETCH_ASSOC);

//  Busca todos os dias disponíveis
$diasQuery = $conn->query("SELECT idDias, diaNome FROM tblDias ORDER BY idDias ASC");

$dias = $diasQuery->fetchAll(PDO::FETCH_ASSOC);

//  Busca todas as divisões disponíveis
$divisaoQuery = $conn->query("SELECT idDivisao, div_Nome FROM tblDivisao ORDER BY idDivisao ASC");

$divisao = $divisaoQuery->fetchAll(PDO::FETCH_ASSOC);

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../styles/ficha.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../styles/footer.css?v=<?php echo time(); ?>">   
    <link rel="stylesheet" href="../styles/menu.css?v=<?php echo time();?>">
     <link rel="stylesheet" href="../styles/treino-dia.css?v=<?php echo time();?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <!------LINK DO BOOTSTRAP-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!----FONT DE ICONES TABLER ICONS----->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <title>ZTraining</title>

  
    
</head>

<body>

   
   

    <main class="ficha-wrapper">
        <div class="ficha-container">

        <a href="dashboard.php"
       class="td-voltar text-decoration-none">
        <i class="ti ti-arrow-left"></i>
        Voltar ao Dashboard
    </a>
            
            <div class="ficha-header">
                <span class="mini-titulo">EDIÇÃO DE FICHA</span>
                <h1>Preencha a sua <span>Ficha Técnica</span></h1>
                <p>Olá! Seja muito bem-vindo. Preencha os campos abaixo com os seus dados para começar a utilizar o sistema.</p>
            </div>

            <form action="<?= BASE_URL ?>/back-end/aluno/update.php" method="POST" class="ficha-form-card">
                 <input type="hidden" name="idFicha" value="<?= $ficha['idFicha'] ?>">
                <!-- Peso e Altura -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="peso">Peso Atual (kg)</label>
                        <input type="number" step="0.1" name="peso" id="peso" class="form-control" placeholder="Ex: 75.5" min="0" max="300" required value = "<?php echo $ficha['ficPeso'];?>">
                    </div>

                    <div class="form-group">
                        <label for="altura">Altura (cm)</label>
                        <input type="number" name="altura" id="altura" class="form-control" placeholder="Ex: 175" min="100" max="220" required value = "<?php echo $ficha['ficAltura'];?>">
                    </div>
                </div>

                <!-- Objetivo e Nível -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="objetivo">Objetivo Principal</label>
                        <select name="objetivo" id="objetivo" class="form-select" required>
                            <option value="" disabled selected>Selecione o seu objetivo</option>
                            <option value="Hipertrofia"  <?php echo $ficha['ficObjetivo'] === 'Hipertrofia' ? 'selected' : '' ?>>Hipertrofia</option>
                            <option value="Força"  <?php echo $ficha['ficObjetivo'] === 'Força' ? 'selected' : '' ?>>Força</option>
                            <option value="Resistência"  <?php echo $ficha['ficObjetivo'] === 'Resistência' ? 'selected' : '' ?>>Resistência</option>
                            <option value="Emagrecimento" <?php echo $ficha['ficObjetivo'] === 'Emagrecimento' ? 'selected' : '' ?>>Emagrecimento</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="nivel">Nível de Experiência</label>
                        <select name="nivel" id="nivel" class="form-select" required>
                            <option value="" disabled selected>Selecione o seu nível</option>
                            <option value="Iniciante" <?php echo $ficha['ficNivel'] === 'Iniciante' ? 'selected' : '' ?>>Iniciante</option>
                            <option value="Intermediário" <?php echo $ficha['ficNivel'] === 'Intermediário' ? 'selected' : '' ?>>Intermediário</option>
                            <option value="Avançado" <?php echo $ficha['ficNivel'] === 'Avançado' ? 'selected' : '' ?>>Avançado</option>
                        </select>
                    </div>
                </div>

                <!-- Dias da Semana -->
            <div class="form-group">
                    <label>Dias da Semana Disponíveis</label>
                    <div class="dias-semana-grid">
              <?php foreach($dias as $dia): ?>
                  <input type="checkbox" name="dias[]" value="<?= htmlspecialchars($dia['idDias']) ?>"
                  <?php echo in_array($dia['idDias'], $diasSelecionados) ? 'checked' : '' ?>
                         id="dia-<?= htmlspecialchars($dia['idDias']) ?>" class="btn-check">
                        <label for="dia-<?= htmlspecialchars($dia['idDias']) ?>" class="btn-dia"><?= htmlspecialchars  ($dia['diaNome']) ?></label>
                <?php endforeach; ?>  
                    </div>
           </div>
                   <!--Esse in_array significa se no array(ou seja existe nele), ? se verdadeiro seleciona, : se falso vazio  -->
                   
                <!-- Duração do Treino -->
                <div class="form-group">
                    <label for="duracao">Duração do treino por dia</label>
                    <select name="duracao" id="duracao" class="form-select" required>
                        <option value="" disabled selected>Selecione o tempo...</option>
                        <option value="30" <?= $ficha['ficTmpTreino'] == '30' ? 'selected' : '' ?> >30 minutos</option>
                        <option value="45" <?= $ficha['ficTmpTreino'] == '45' ? 'selected' : '' ?>>45 minutos</option>
                        <option value="60" <?= $ficha['ficTmpTreino'] == '60' ? 'selected' : '' ?>>1 hora</option>
                        <option value="90" <?= $ficha['ficTmpTreino'] == '90' ? 'selected' : '' ?>>1h 30min</option>
                        <option value="120"<?= $ficha['ficTmpTreino'] == '120' ? 'selected' : '' ?>>2h</option>
                        <option value="150"<?= $ficha['ficTmpTreino'] == '150' ? 'selected' : '' ?>>2h 30min ou mais</option>
                    </select>
                </div>

                  <!-- Divisao Escolhida de treino -->
               <div class="form-group">
                    <label for="duracao">Escolha a divisão de treino desejada </label>
                    <select name="divisao" id="div-treino" class="form-select" required>
                    <option value=" " disabled selected>Selecione a divisão: </option>
                      <?php foreach($divisao as $divisoes): ?> 
                        <option value="<?=htmlspecialchars($divisoes['idDivisao'])?>"
                       <?php echo in_array($divisoes['idDivisao'],$divisoesSelecionadas) ?  'selected' : " " ?>>
                            <?= htmlspecialchars($divisoes['div_Nome']) ?></option>
                       <?php endforeach;?> 
                    </select>
                </div>  

                <!-- Lesões / Limitações -->
                <div class="form-group">
                    <label for="lesoes">Lesões ou Limitações (se houver)</label>
                    <div class="select-lesoes-wrapper">
                        <select name="lesoes[]" id="lesoes" class="form-select form-select-lesoes" multiple>
                            <?php foreach ($lesoes as $lesao): ?>
                                <option value="<?= htmlspecialchars($lesao['idLesao']) ?>"
                                <?php echo in_array($lesao['idLesao'], $lesoesSelecionadas) ? 'selected' : '' ?>>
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
                        Atualizar Minha Ficha Técnica <i class="ti ti-arrow-right"></i>
                    </button>
                </div>

            </form>
        </div>
    </main>
    

    <!-- -------------------------------------footer----------------------------------------- -->

   <?php include '../_inc/footer.php'?>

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
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>