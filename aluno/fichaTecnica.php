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


$lesoesQuery = $conn ->query("SELECT idLesao, lesNome FROM tblLesao ORDER BY lesNome ASC");
$lesoes = $lesoesQuery->fetchAll(PDO:: FETCH_ASSOC);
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
    <title>ZTraining</title>

  
    
</head>

<body>

    <?php include '../_inc/menu.php';?>
 


    <!------FICHA TECNICA---->

    <div class="container">
        <form class="row g-3" action="<?= BASE_URL?>/back-end/validarFicha.php" method="POST">
            <div class ="fichaTitle">
          <h3 class="title-receive"> Olá <strong><?= htmlspecialchars($usuario['nome']) ?></strong> Seja muito bem vindo!</h3>
      </div>

       <!-----PESO---->
  <div class="col-md-6">
    <label for="inputEmail4" class="form-label">Peso Atual(kg)</label>
    <input type="number" name="peso" class="form-control" id="inputEmail4" placeholder=" min: 20kg e max: 300kg" min= "20" max= "300" step="0.1">
  </div>

    <!------ALTURA---->
  <div class="col-md-6">
    <label for="inputPassword4" class="form-label">Altura(cm)</label>
    <input type="number" name="altura" class="form-control" id="inputPassword4" placeholder="min: 100 e max 220" min="100" max="220" step="1">
  </div>

   <!------OBJETIVO---->
  <div class="col-12">
    <label for="inputAddress" class="form-label">Objetivo Principal</label>
    <select class="form-select" name="objetivo" id="selectPadrao" aria-label="Exemplo de select padrão">
    <option selected>Selecione o seu objetivo</option>
    <option value="Hipertrofria">Hipertrofria</option>
    <option value="Força">Força</option>
    <option value="Resistência">Resistência</option>
    <option value="Emagrecimento">Emagrecimento</option>
    </select>
</div>

 <!------NIVEL---->
<div class="col-12">
    <label for="inputAddress" class="form-label">Nivel de experiência</label>
    <select class="form-select" name="nivel" id="selectPadrao" aria-label="Exemplo de select padrão">
    <option selected>Selecione o seu nivel</option>
    <option value="Iniciante">Iniciante</option>
    <option value="Intermediario">Intermediario</option>
    <option value="Avançado">Avançado</option>
    </select>
</div>


 <!------DIAS DA SEMANA---->
 <label class="form-label d-block fw-bold">Dias da semana:</label>
<div class="d-flex gap-1 flex-wrap" role="group" aria-label="Dias específicos">
  <input type="checkbox" class="btn-check" name="dias[]" id="seg" value="Seg" autocomplete="off">
  <label class="btn btn-outline-primary flex-fill" for="seg">Seg</label>

  <input type="checkbox" class="btn-check" name="dias[]" id="ter" value="Ter" autocomplete="off">
  <label class="btn btn-outline-primary flex-fill" for="ter">Ter</label>

  <input type="checkbox" class="btn-check" name="dias[]" id="qua" value="Qua" autocomplete="off">
  <label class="btn btn-outline-primary flex-fill" for="qua">Qua</label>

  <input type="checkbox" class="btn-check" name="dias[]" id="qui" value="Qui" autocomplete="off">
  <label class="btn btn-outline-primary flex-fill" for="qui">Qui</label>

  <input type="checkbox" class="btn-check" name="dias[]" id="sex" value="Sex" autocomplete="off">
  <label class="btn btn-outline-primary flex-fill" for="sex">Sex</label>

  <input type="checkbox" class="btn-check" name="dias[]" id="sab" value="Sáb" autocomplete="off">
  <label class="btn btn-outline-primary flex-fill" for="sab">Sáb</label>

  <input type="checkbox" class="btn-check" name="dias[]" id="dom" value="Dom" autocomplete="off">
  <label class="btn btn-outline-primary flex-fill" for="dom">Dom</label>
</div>


 <!------DURAÇÃO DO TREINO---->
<div class="mb-3">
  <label for="duracaoTreino" class="form-label fw-bold">Duração do treino por dia:</label>
  <select class="form-select" id="duracaoTreino" name="tmp_treino">
    <option value="" disabled selected>Selecione o tempo...</option>
    <option value="30">30 minutos</option>
    <option value="45">45 minutos</option>
    <option value="60">1 hora</option>
    <option value="90">1h 30min </option>
    <option value="120">2h</option>
    <option value="150+">2h 30min ou mais</option>
  </select>
</div>

 <!------LESOES---->
<div class="mb-3">
  <label class="form-label d-block fw-bold">Selecione as lesões ou limitações (se houver):</label>
    <div class="mb-3">
  <label for="lesoes" class="form-label fw-bold">Lesões / Limitações:</label>
  <select class="form-select" id="lesoes" name="lesoes[]" multiple aria-label="Selecione as lesões">
     <?php foreach ($lesoes as $lesao): ?>
      <option value="<?= ($lesao['idLesao']) ?>">
        <?= htmlspecialchars($lesao['lesNome']) ?>
      </option>
    <?php endforeach; ?>
  </select>
  <div class="form-text">Clique em uma opção para marcar e desmarcar.</div>
</div>

 <!------ENVIAR---->
  <div class="col-12">
    <button type="submit" class="btn btn-enviar-ficha" >Enviar minha ficha técnica</button > 
  </div>
</div>

</form>
    </div>
    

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