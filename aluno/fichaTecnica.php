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
    <header>
        <div class="ZT">
            <p> <?= htmlspecialchars($usuario['nome']) ?> </p>
        </div>
    </header>

    <main class="ficha-wrapper">
        <div class="ficha-container">
            
            <div class="ficha-header">
                <span class="mini-titulo">AVALIAÇÃO INICIAL</span>
                <h1>Preencha a sua <span>Ficha Técnica</span></h1>
                <p>Olá! Seja muito bem-vindo. Preencha os campos abaixo com os seus dados para começar a utilizar o sistema.</p>
            </div>

            <form action="<?= BASE_URL ?>/back-end/validarFicha.php" method="POST" class="ficha-form-card">
                
                <!-- Peso e Altura -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="peso">Peso Atual (kg)</label>
                        <input type="number" step="0.1" name="peso" id="peso" class="form-control" placeholder="Ex: 75.5" min="0" max="300" required>
                    </div>

                    <div class="form-group">
                        <label for="altura">Altura (cm)</label>
                        <input type="number" name="altura" id="altura" class="form-control" placeholder="Ex: 175" min="100" max="220" required>
                    </div>
                </div>

                <!-- Objetivo e Nível -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="objetivo">Objetivo Principal</label>
                        <select name="objetivo" id="objetivo" class="form-select" required>
                            <option value="" disabled selected>Selecione o seu objetivo</option>
                            <option value="Hipertrofia">Hipertrofia</option>
                            <option value="Força">Força</option>
                            <option value="Resistência">Resistência</option>
                            <option value="Emagrecimento">Emagrecimento</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="nivel">Nível de Experiência</label>
                        <select name="nivel" id="nivel" class="form-select" required>
                            <option value="" disabled selected>Selecione o seu nível</option>
                            <option value="Iniciante">Iniciante</option>
                            <option value="Intermediário">Intermediário</option>
                            <option value="Avançado">Avançado</option>
                        </select>
                    </div>
                </div>

                <!-- Dias da Semana -->
                <div class="form-group">
                    <label>Dias da Semana Disponíveis</label>
                    <div class="dias-semana-grid">
                        <input type="checkbox" name="dias[]" value="1" id="dia-seg" class="btn-check">
                        <label for="dia-seg" class="btn-dia">Seg</label>

                        <input type="checkbox" name="dias[]" value="2" id="dia-ter" class="btn-check">
                        <label for="dia-ter" class="btn-dia">Ter</label>

                        <input type="checkbox" name="dias[]" value="3" id="dia-qua" class="btn-check">
                        <label for="dia-qua" class="btn-dia">Qua</label>

                        <input type="checkbox" name="dias[]" value="4" id="dia-qui" class="btn-check">
                        <label for="dia-qui" class="btn-dia">Qui</label>

                        <input type="checkbox" name="dias[]" value="5" id="dia-sex" class="btn-check">
                        <label for="dia-sex" class="btn-dia">Sex</label>

                        <input type="checkbox" name="dias[]" value="6" id="dia-sab" class="btn-check">
                        <label for="dia-sab" class="btn-dia">Sáb</label>

                        <input type="checkbox" name="dias[]" value="7" id="dia-dom" class="btn-check">
                        <label for="dia-dom" class="btn-dia">Dom</label>
                    </div>
                </div>

                <!-- Duração do Treino -->
                <div class="form-group">
                    <label for="duracao">Duração do treino por dia</label>
                    <select name="duracao" id="duracao" class="form-select" required>
                        <option value="" disabled selected>Selecione o tempo...</option>
                        <option value="30">30 minutos</option>
                        <option value="45">45 minutos</option>
                        <option value="60">1 hora</option>
                        <option value="90">1h 30min</option>
                        <option value="120">2h</option>
                        <option value="150">2h 30min ou mais</option>
                    </select>
                </div>

                  <!-- Divisao Escolhida de treino -->
                <div class="form-group">
                    <label for="duracao">Escolha a divisão de treino desejada </label>
                    <select name="divisao[]" id="div-treino" class="form-select" required>
                        <option value="" disabled selected>Selecione a divisão: </option>
                        <option value="1">FULL-BODY <span class="treino-span">( 1 treino na semana - iniciante )</span></option>
                        <option value="2">A ( 1  treino na semana - Iniciante) </option>
                        <option value= "3">AB ( 2  treinos na semana - Iniciante)</option>
                        <option value="4">ABC ( 3  treinos na semana  - Intermediário)</option>
                        <option value="5">ABCD ( 4  treinos na semana - Intermediário)</option>
                        <option value="6">ABCDE ( 5  treinos na semana - Avançado )</option>
                        <option value="7">ABCDEF ( 6  treinos na semana - Avançado e + riscos)</option>
                    </select>
                </div>

                <!-- Lesões / Limitações -->
                <div class="form-group">
                    <label for="lesoes">Lesões ou Limitações (se houver)</label>
                    <div class="select-lesoes-wrapper">
                        <select name="lesoes[]" id="lesoes" class="form-select form-select-lesoes" multiple>
                            <?php foreach ($lesoes as $lesao): ?>
                                <option value="<?= htmlspecialchars($lesao['idLesao']) ?>">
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
                        Enviar Minha Ficha Técnica <i class="ti ti-arrow-right"></i>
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