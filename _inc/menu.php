
<?php
  include_once __DIR__ . '/../_conn/conect.php';
  include_once __DIR__ . '/../_inc/base.php';
?>

    <header>
    <!--MENU PUBLICO-->
        <div class="nav-wrapper">

            <div class="ZT">
                <a href="<?=BASE_URL?>/index.php">Z<span>Training</span></a>
            </div>

            <ul class="nav-links" id="navLinks">
                <li><a href="<?=BASE_URL?>/index.php" class="active">Início</a></li>
                <li><a href="<?=BASE_URL?>/sobre.php">Sobre</a></li>
            </ul>

        
           
            <div class="nav-cta">
                <a href="<?=BASE_URL?>/login.php" class="btn-login">Entrar</a>
                <a href="<?=BASE_URL?>/selecao.php" class="btn-comecar-nav">Criar minha conta</a>
            </div>

            <button class="nav-toggle" id="navToggle" aria-label="Abrir menu">
                <i class="ti ti-menu-2"></i>
            </button>

        </div>
    </header>





    <script>
        const navToggle = document.getElementById('navToggle');
        const navLinks = document.getElementById('navLinks');

        navToggle.addEventListener('click', () => {
            navLinks.classList.toggle('open');
        });
    </script>

