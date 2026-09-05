 <?php

require '_inc/config.php';

?>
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

    <title>ZTraining - Escolha seu perfil</title>
</head>

<body>

    <?php include '_inc/menu.php'; ?>

    <main class="tipo-cadastro">

        <div class="tipo-header">
            <span class="mini-titulo">ZTRAINING</span>

            <h1>Como você vai usar a<br><span>ZTraining?</span></h1>

            <p>
                Escolha seu perfil para continuarmos
                sua experiência.
            </p>
        </div>

     

            <div class="tipos-container">

                <!-- USUÁRIO -->
                <label class="tipo-card">

                    <input type="radio" name="type" id="aluno">

                    <div class="card-conteudo">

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
                <label class="tipo-card">

                    <input type="radio" name="type" id="personal">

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

                <button type="submit" id="btnAvancar" disabled onclick="redirecionar()">
                    Avançar
                    <i class="ti ti-arrow-right"></i>
                </button>

            </div>

     
    </main>


    <?php include '_inc/footer.php'; ?>


    <script>

        const selector = document.querySelectorAll('input[name="type"]');
        const botao = document.getElementById('btnAvancar');

    
        //Codigo para habilitar o botão assim que uma opção for escolhid
       selector.forEach(radio => {

            radio.addEventListener('change', () => {

                botao.disabled = false;

             
            });

        });

         function redirecionar() {

                 const aluno = document.getElementById('aluno');
                 const personal = document.getElementById('personal');
         if(aluno.checked) {
                    window.location.href = "cadastro/cadastroAluno.php";
                } else if(personal.checked){
                    window.location.href = "cadastro/cadastroPersonal.php";
                }
      }

    </script>

</body>

</html>