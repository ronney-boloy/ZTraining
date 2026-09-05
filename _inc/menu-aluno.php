<?php

include_once __DIR__ . '/../_inc/config.php';
include_once __DIR__ . '/../_conn/conect.php';

$queryFicha = $conn->prepare("SELECT idFicha FROM tblFicha WHERE idAluno =?");
$queryFicha -> execute(['idAluno']);
$idFicha = $queryFicha -> fetch(PDO::FETCH_ASSOC);

$usuario = $_SESSION['usuario'] ?? null;

?>


  <?php if(isset($idFicha)): ?>

    <!--MENU DE ALUNO COM FICHA CADASTRADA--->

  <header>
        <div class="nav-wrapper">

            <div class="ZT">
                <a href="<?=BASE_URL?>/index.php">Z - <span>  Training</span></a>
            </div>

            <ul class="nav-links" id="navLinks">
                <li><a href="<?=BASE_URL?>/aluno/dashboard.php" class="active">Início</a></li>
                <li><a href="<?=BASE_URL?>/aluno/perfil.php">Perfil</a></li>
                <li><a href="<?=BASE_URL?>/aluno/montartreino.php">Meus Treinos</a></li>
            </ul>

          
             <div class="nav-cta">
                <a href="<?=BASE_URL?>/" class="btn-login">Olá <?=htmlspecialchars($usuario['nome']) ?></a>
                <a href="<?=BASE_URL?>/index.php" class="btn-comecar-nav">Sair</a>
            </div>

             <button class="nav-toggle" id="navToggle" aria-label="Abrir menu">
                <i class="ti ti-menu-2"></i>
            </button>

            <button class="nav-toggle" id="navToggle" aria-label="Abrir menu">
                <i class="ti ti-menu-2"></i>
            </button>

            <?php endif; ?>
        </div>
    </header>


    <script>
        const navToggle = document.getElementById('navToggle');
        const navLinks = document.getElementById('navLinks');

        navToggle.addEventListener('click', () => {
            navLinks.classList.toggle('open');
        });
    </script>