<?php

include_once __DIR__ . '/../_inc/config.php';
include_once __DIR__ . '/../_inc/base.php';
include_once __DIR__ . '/../_conn/conect.php';


$queryFicha = $conn->prepare("SELECT idFicha FROM tblFicha WHERE idAluno =?");
$queryFicha -> execute(['idAluno']);
$idFicha = $queryFicha -> fetch(PDO::FETCH_ASSOC);

$usuario = $_SESSION['usuario'] ?? null;

?>

<style>
  p {
    color: var(--offWhite);
    font-size: 1.0rem;
    font-family: 'Montserrat', sans-serif;
    margin: 0;
  }

  p.aluno{
    color: var(--redVibrante);
    font-size: 0.9rem;
    font-family: 'Montserrat', sans-serif;
    font-weight: 600;
    transform: translateX(-19px);
  }

  @media (max-width: 768px) {
    p.aluno {
        justify-content: center;
        
    }
  }
</style>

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

                <div class="nav-cta-aluno" id="navcta">
                <p> <?=htmlspecialchars($usuario['nome']) ?> | </p>
                <br>
                <p class= "aluno"> 
                    Aluno(a) 
                </p>

                <a href="<?=BASE_URL?>/logout.php" class="btn-comecar-nav">Sair</a>
            </div>
         </ul>

          
       
             
       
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