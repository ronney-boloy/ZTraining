 <?php
  require '../_inc/config.php';
  require '../_conn/conect.php';

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit;
}
 
$usuario = $_SESSION['usuario'];
 
/*
    Por enquanto o dashboard está apenas com a estrutura visual (HTML + CSS).
    Quando entrar a lógica, aqui vão:
    - Query para verificar se o aluno já tem um treino montado para hoje
    - Query com os dados desse treino (nome, grupo muscular, duração, qtd de exercícios)
    A seção "Treino de Hoje" só deve aparecer quando essa verificação for true.
*/
$temTreinoHoje = true; // exemplo estático, só pra visualizar o estado "com treino já montado"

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
   <title>ZTraining</title>



 </head>

 <body>
   <?php include '../_inc/menu-aluno.php'; ?>
    <div class="dash-wrapper">
        <div class="container dash-container">
 
            <!-- ------------CABEÇALHO DE BOAS-VINDAS------------ -->
            <div class="dash-header">
                <h1>Olá, <span><?= htmlspecialchars($usuario['nome']) ?></span></h1>
                <p>Vamos continuar sua evolução hoje?</p>
            </div>
 
            <!-- ------------TREINO DE HOJE------------ -->
            <!-- Só deve renderizar quando o aluno já tiver um treino montado -->
            <?php if ($temTreinoHoje): ?>
            <div class="treino-hoje">
                <div class="treino-hoje-icone">
                    <i class="ti ti-flame"></i>
                </div>
 
                <div class="treino-hoje-info">
                    <span class="treino-hoje-label">Treino de hoje</span>
                    <h2>Treino de Peito e Tríceps</h2>
                    <div class="treino-hoje-meta">
                        <span><i class="ti ti-clock"></i> 60 minutos</span>
                        <span><i class="ti ti-list-check"></i> 8 exercícios</span>
                    </div>
                </div>
 
                <a href="#" class="btn-treino-hoje">Iniciar treino</a>
            </div>
            <?php endif; ?>
 
            <!-- ------------SEÇÕES PRINCIPAIS------------ -->
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
 
                <!----MONTAR TREINO---->
                <div class="col">
                    <a href="montarTreino.php" class="dash-card">
                        <div class="dash-card-icone">
                            <i class="ti ti-barbell"></i>
                        </div>
                        <h3>Montar Treino</h3>
                        <p>Gere um treino novo com base no seu objetivo, nível e disponibilidade.</p>
                    </a>
                </div>
 

                   <!----TREINOS REALIZADOS---->
                <div class="col">
                    <a href="historico.php" class="dash-card">
                        <div class="dash-card-icone">
                            <i class="ti ti-history"></i>
                        </div>
                        <h3>Treinos Realizados</h3>
                        <p>Veja o histórico completo dos treinos que você já concluiu.</p>
                    </a>
                </div>
 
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