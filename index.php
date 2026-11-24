<?php
include_once '_inc/base.php';
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/index.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="styles/footer.css?v=<?php echo time(); ?>">   
    <link rel="stylesheet" href="styles/menu.css?v=<?php echo time();?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <!------LINK DO BOOTSTRAP-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!----FONT DE ICONES TABLER ICONS----->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <!------Biblioteca AOS JS para animações----->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
      <link rel="shortcut icon" href="images/android-chrome-192x192.png" type="image/x-icon">
    <title>ZTraining</title> 
</head>

<body>

    <?php include '_inc/menu.php';?>
 
    <!-- ----------------------------BANNER---------------------------------------------->

    <div class="banner">
        <div class=blc>
            <div class="texto-banner">
                <h1>Transforme seu corpo. <br> Eleve sua mente</h1>
                <p>Descubra o poder do treino personalizado e alcance seus objetivos fitness com a ZTraining</p>
                <a href="selecao.php" class="btnComecar">COMECE AGORA</a>
            </div>
        </div>
    </div>


    <!-----------SESSÃO DE EXPLICAÇAO SOBRE O SITE--------------------------->
    <div class="container-sobre" data-aos="fade-up" data-aos-duration = 2000>
        <h3 class="title-one">Sem <span class="destaque">desculpas</span>. Só <span class="destaque">resultados</span>!
        </h3>
        <div class="container">
            <div class="titleSobre">
                <h4>Evolua com estratégia e atinje seus resultados de maneira eficiente!</ <h4>
            </div>
            <div class="textSobre" data-aos="fade-left" data-aos-duration = 10000>
                <p>Com nossa a tecnologia inteligente, você recebe treinos personalizados que se adaptam ao seu nível,
                    objetivos e rotina. Chega de perder tempo com planos genéricos. Resultados reais começam com
                    estratégia certa</p>
            </div>
        </div>
    </div>

    <!----------------Sessão de CARDS dos treinos ----------------------------->

    <!------CARD1-->
    <section class="treinos">

        <div class="treinos-title">
            <h3>Quem treina com propósito, alcança o impossível. </h3>
        </div>

        <div class="container mt-5 container-treinos">
            <div class="row">
                <div class="col-md-4 personalizado">
                    <div class="card card-personalizado">
                        <img src=images/Treino-Peito.jpg class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">Construa força e não desculpas</h5>
                            <hr>
                            <p class="card-text">Atinja o peitoral de aço que você deseja com a Z-Training.</p>
                            <a href="#" class="btn btn-primary button-red">Gerar meu Treino</a>
                        </div>
                    </div>
                </div>

                <!----CARD2-->
                <div class="col-md-4 personalizado">
                    <div class="card card-personalizado">
                        <img src="images/Treino-Perna2.jpg" class="card-img-top" alt="... ">
                        <div class="card-body">
                            <h5 class="card-title">Perna forte, base forte</h5>
                            <hr>
                            <p class="card-text">Pode ser um dos treinos mais desafiadores, mas o resultado é certeiro.
                            </p>
                            <a href="#" class="btn btn-primary button-red">Gerar meu Treino</a>
                        </div>
                    </div>
                </div>


                <!-----CARD3----->
                <div class="col-md-4 personalizado">
                    <div class="card card-personalizado">
                        <img src="images/Treino-Resistencia.jpg" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">Seu limite é só o começo</h5>
                            <hr>
                            <p class="card-text"> Supere seus limites e evolua 100% de sua resistência física.
                            </p>
                            <a href="#" class="btn btn-primary button-red">Gerar meu Treino </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



 

    <!-----------------SESSSÃO SOBRE AS FUNCIONALIDADES DO SITE-->

    

     <section class="functions">
         <div class="container">
             <div class="functions-wrapper">


                 <div class="functions-header" data-aos = "flip-left" data-aos-duration= 2000>
                     <h3 class="functions-title">O que podemos oferecer?</h3>
                     <p class="functions-subtitle">Tudo que você precisa para treinar com estratégia, em um só lugar.</p>
                 </div>


                 <div class="container-functions">
                     <div id="carouselExampleFade" class="carousel slide carousel-fade">
                         <div class="carousel-inner">

                             <div class="carousel-item active">
                                 <div class="row">
                                     <div class="col-sm-6 mb-3 mb-sm-0">
                                         <div class="card-functions" data-aos="zoom-in-right" data-aos-duration = 2000 data-aos-easing="linear">
                                             <div class="card-bodyf">
                                                 <div class="simbolo">
                                                     <i class="ti ti-adjustments-bolt"></i>
                                                 </div>
                                                 <h5 class="card-title">Treino sob medida para você</h5>
                                                 <hr class="hr-card">
                                                 <p class="card-text">Diga seu objetivo: emagrecer, ganhar massa ou aumentar força e receba um treino gerado especificamente para as suas caracteristicas e metas.</p>
                                             </div>
                                         </div>
                                     </div>

                                     <div class="col-sm-6">
                                         <div class="card-functions" data-aos = "zoom-in-left" data-aos-duration = 2000 data-aos-easing="linear">
                                             <div class="card-bodyf">
                                                 <div class="simbolo">
                                                     <i class="ti ti-calendar-week"></i>
                                                 </div>
                                                 <h5 class="card-title">Agenda semanal inteligente</h5>
                                                 <hr class="hr-card">
                                                 <p class="card-text">Deixe o sistema montar sua semana de treinos de forma equilibrada, respeitando o seu corpo para um melhor desempenho e bem estar.</p>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>

                             <div class="carousel-item">
                                 <div class="row">
                                     <div class="col-sm-6 mb-3 mb-sm-0">
                                         <div class="card-functions">
                                             <div class="card-bodyf">
                                                 <div class="simbolo">
                                                     <i class="ti ti-trophy"></i>
                                                 </div>
                                                 <h5 class="card-title">Seus recordes sempre visíveis</h5>
                                                 <hr class="hr-card">
                                                 <p class="card-text">Acompanhe o maior peso que você já levantou em cada exercício e veja o volume total acumulado ao longo dos seus treinos.</p>
                                             </div>
                                         </div>
                                     </div>

                                     <div class="col-sm-6">
                                         <div class="card-functions">
                                             <div class="card-bodyf">
                                                 <div class="simbolo">
                                                     <i class="ti ti-history"></i>
                                                 </div>
                                                 <h5 class="card-title">Histórico completo de treinos</h5>
                                                 <hr class="hr-card">
                                                 <p class="card-text">Revise detalhadamente tudo o que você já fez: séries, repetições, pesos e tempo. Cada treino concluído fica salvo para a sua análise.</p>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>

                             <div class="carousel-item">
                                 <div class="row">
                                     <div class="col-sm-6 mb-3 mb-sm-0">
                                         <div class="card-functions">
                                             <div class="card-bodyf">
                                                 <div class="simbolo">
                                                     <i class="ti ti-barbell"></i>
                                                 </div>
                                                 <h5 class="card-title">Catálogo de exercícios</h5>
                                                 <hr class="hr-card">
                                                 <p class="card-text">Visualize uma grande variedade de exercícios, com instruções detalhadas e imagens ilustrativas para garantir a execução correta e segura de cada movimento.</p>
                                             </div>
                                         </div>
                                     </div>

                                     <div class="col-sm-6">
                                         <div class="card-functions">
                                             <div class="card-bodyf">
                                                 <div class="simbolo">
                                                     <i class="ti ti-device-mobile"></i>
                                                 </div>
                                                 <h5 class="card-title">Plataforma Simples e Intuitiva</h5>
                                                 <hr class="hr-card">
                                                 <p class="card-text">Interface desenvolvida para ser simples de usar e intuitiva, atendendo desde iniciantes até atletas mais experientes que desejam evoluir.</p>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>

                         </div>

                         <!-- Indicadores de slides -->
                         <div class="carousel-indicators">
                             <button type="button" data-bs-target="#carouselExampleFade" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                             <button type="button" data-bs-target="#carouselExampleFade" data-bs-slide-to="1" aria-label="Slide 2"></button>
                             <button type="button" data-bs-target="#carouselExampleFade" data-bs-slide-to="2" aria-label="Slide 3"></button>
                         </div>

                         <!-- Controles do carrossel -->
                         <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev">
                             <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                             <span class="visually-hidden">Previous</span>
                         </button>
                         <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next">
                             <span class="carousel-control-next-icon" aria-hidden="true"></span>
                             <span class="visually-hidden">Next</span>
                         </button>

                     </div>
                 </div>

             </div>
         </div>
     </section>

                <!----Animação de controle do carrousel--->

                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>

            </div>

        </div>
    </section>


       <!-----------------SESSÃO DE FRASE MOTIVACIONAL-->
    <section class="frase-motivacional">
      <div class="frase-container" data-aos = "zoom-out" data-aos-duration="1000" >
        <i class="ti ti-quote"></i>
        <p class="frase-texto">Disciplina é a coragem de fazer o que precisa ser feito, mesmo quando a motivação falha.</p>
        <span class="frase-autor" data-aos ="fade-up" data-aos-duration=4000> Equipe ZTraining</span>
      </div>
   </section>

    <!-- -------------------------------------footer----------------------------------------- -->

   <?php include '_inc/footer.php'?>

  <!---Biblioteca JS para animações de Scrol--->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!----Inicialização do AOS--->
    <script>
        AOS.init();
    </script>
    <!---JavaScript do Bootstrap para algumas animações CSS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>