 <!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/selecao.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="styles/footer.css?v=<?php echo time(); ?>">   
    <link rel="stylesheet" href="styles/menu.css?v=<?php echo time();?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
        <!------Biblioteca AOS JS para animações----->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
      <link rel="shortcut icon" href="images/android-chrome-192x192.png" type="image/x-icon">

    <title>ZTraining - Escolha seu perfil</title>
</head>

<body>

    <?php include '_inc/menu.php'; ?>

    <main class="tipo-cadastro">

        <div class="tipo-header">
            <span class="mini-titulo"></span>

            <h1>Como você vai usar a<br><span>ZTraining?</span></h1>

            <p>
                Escolha seu perfil para continuarmos
                sua experiência.
            </p>
        </div>

     

            <div class="tipos-container">

                <!-- USUÁRIO -->
                <label class="tipo-card" data-aos = "fade-right" data-aos-duration = 1000>

                    <input type="radio" name="type" id="aluno" onclick="enabledButton()">

                    <div class="card-conteudo" >

                        <div class="icone">
                            <i class="ti ti-user"></i>
                        </div>

                        <div class="card-texto">
                            <h2>Aluno</h2>

                            <p>
                                Quero treinar, acompanhar minha evolução
                                e alcançar meus objetivos.
                            </p>
                        </div>

                        <div class="radio-check">
                            <i class="ti ti-check"></i>
                        </div>

                    </div>

                </label>


                <!-- PERSONAL -->
                <label class="tipo-card" data-aos ="fade-left" data-aos-duration= 1000>

                    <input type="radio" name="type" id="personal" onclick="enabledButton()">

                    <div class="card-conteudo">

                        <div class="icone">
                            <i class="ti ti-barbell"></i>
                        </div>

                        <div class="card-texto">
                            <h2>Personal Trainer</h2>

                            <p>
                                Quero criar treinos e acompanhar
                                meus alunos de forma profissional.
                            </p>
                        </div>

                        <div class="radio-check">
                            <i class="ti ti-check"></i>
                        </div>

                    </div>

                </label>

            </div>


            <div class="avancar-container">

                <button type="submit" id="btnAvancar" disabled onclick="redirecionar(redirecionamentos)">
                    Avançar
                    <i class="ti ti-arrow-right"></i>
                </button>

            </div>

     
    </main>


    <?php include '_inc/footer.php'; ?>

      <!---Biblioteca JS para animações de Scrol--->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script> 
    <script src="js/script.js"> </script>
    



</body>

</html>