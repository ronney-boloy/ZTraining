
<?php
include_once '_inc/base.php';
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sobre | ZTraining</title>

    <link rel="stylesheet" href="styles/sobre.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="styles/footer.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="styles/menu.css?v=<?php echo time(); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap"
          rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="shortcut icon" href="images/android-chrome-192x192.png" type="image/x-icon">
</head>

<body class="pagina-sobre">

    <?php include '_inc/menu.php'; ?>

    <!-- BANNER -->
    <section class="banner-sobre">

        <div class="container">

            <div class="texto-banner" data-aos="fade-right">

                <h1>Sobre o <span>ZTraining</span></h1>

                <p>
                   Conheça o nosso projeto escolar da ETEC Prof Alfredo de Barros Santos (Guaratinguetá-SP) do curso técnico de Desenvolvimento de Sistemas e cada um de seus integrantes responsáveis pela sua construção.
                </p>

            </div>

        </div>

    </section>

    <main>

        <!-- SOBRE E OBJETIVO -->
        <section class="informacoes-sobre">

            <div class="container">

                <div class="row g-4">

                    <!-- DESCRIÇÃO -->
                    <div class="col-12 col-lg-6" data-aos="fade-up">

                        <article class="painel-info">

                            <div class="cabecalho-info">

                                <div class="icone-info">
                                    <i class="ti ti-activity"></i>
                                </div>

                                <h2>O que é o ZTraining?</h2>

                            </div>

                            <div class="conteudo-info">
                                <p>
                                    O Ztraining é uma plataforma de criação e gerenciamento de treinos personalizados de musculação. Os exercicios recomendados para a montagem dos treinos estão alinhados de acordo com as caractéristica, dados e objetivo dos alunos (ficha técnica) visando trazer um ambiente seguro, incluso e adaptativo para cada usuário.
                                </p>
                            </div>

                        </article>

                    </div>

                    <!-- OBJETIVO -->
                    <div class="col-12 col-lg-6" data-aos="fade-up" data-aos-delay="100">

                        <article class="painel-info">

                            <div class="cabecalho-info">

                                <div class="icone-info">
                                    <i class="ti ti-target-arrow"></i>
                                </div>

                                <h2>Nosso Objetivo</h2>

                            </div>

                            <div class="conteudo-info">
                                <p>
                                   Este sistema foi pensado e projetado com a finalidade de auxiliar praticantes de musculação que não possuem condições financeiras adequadas para pagar um personal-trainer e desejam incluir nas suas rotinas os melhores treinos com exercicios adequados para o seu objetivo dentro do universo da musculação.
                                </p>
                            </div>

                        </article>

                    </div>

                </div>

            </div>

        </section>

        <!-- EQUIPE -->
        <section class="secao-equipe">

            <div class="container">

                <div class="titulo-secao" data-aos="fade-up">

                   

                    <h2>Nossa <span>Equipe</span></h2>

                    <p>
                        Conheça os quatro integrantes responsáveis
                        pelo desenvolvimento do ZTraining.
                    </p>

                </div>


                <!----Caard 1 --->
                <div class="row g-4 justify-content-center">

                        <div class="col-12 col-sm-6 col-lg-3"
                             data-aos="fade-up"
                             data-aos-delay="">

                            <article class="card-integrante">

                                <div class="foto-integrante">
                        
                                    <img src="images/equipe/Marcela.jpeg">
                                  
                                </div>

                                <h3> Marcela Ferreira </h3>

                                <span class="funcao-integrante">
                                   Função: Back-End e Banco de Dados
                                </span>

                                <div class="contribuicao-integrante">

                                    <h4>
                                        <i class="ti ti-code"></i>
                                        Contribuições
                                    </h4>

                                    <p>
                                      Marcela foi responsável pela criação, gerenciamento e atualização do banco de dados. Implementou funcionalides do back-end utilizadas dentro do sistema como a verificação de emails, edição da ficha técnica, fluxos de cadastros. Além de participar e colaborar no processo de análise de sistema e da sua documentação. 

                                    </p>

                                </div>

                            </article>

                        </div>


             <!---CARD 2-->
                           <div class="col-12 col-sm-6 col-lg-3"
                             data-aos="fade-up"
                             data-aos-delay="">

                            <article class="card-integrante">

                                <div class="foto-integrante">
                                 
                                    <img src="images/equipe/Ronney.jfif">
                                    
                                </div>

                                <h3> Ronney Louis </h3>

                                <span class="funcao-integrante">
                                   Função: Full-Stack
                                </span>

                                <div class="contribuicao-integrante">

                                    <h4>
                                        <i class="ti ti-code"></i>
                                        Contribuições
                                    </h4>

                                    <p>
                                      Ronney realizou atividades envolvendo o Front-end e Back-End do sistema, implementando funcionalidades no dashboard, definindo fluxos seguidos, realizando a comunicação entre cliente e servidor entre outros. Participou da criação do Banco de Dados e o integrou de forma segura o  atualizando e gerenciando 
                                    </p>

                                </div>

                            </article>

                        </div>

            <!---CARD 3-->
                          <div class="col-12 col-sm-6 col-lg-3"
                             data-aos="fade-up"
                             data-aos-delay="">

                            <article class="card-integrante">

                                <div class="foto-integrante">
                                  

                                    <img src="images/equipe/Nikolas.jpeg">
                                    
                                    
                                </div>

                                <h3> Nikolas Cavalca </h3>

                                <span class="funcao-integrante">
                                   Função: Front-End e Banco de Dados
                                </span>

                                <div class="contribuicao-integrante">

                                    <h4>
                                        <i class="ti ti-code"></i>
                                        Contribuições
                                    </h4>

                                    <p>
                                       Nikolas foi o pilar da identidade visual do ZTraining, definindo paletas de cores, tipografia, layouts das páginas. Tudo pensado e projetado para atrair o público-alvo e trazer uma sensação de elegância, modernidade e energia aos alunos. Ofereceu apoio a atividades relacionadas ao banco de dados, corrigindo bugs, sugerindo ideias novas e soluções.
                                    </p>

                                </div>

                            </article>

                        </div>

                        <!---CARD 4-->
                            <div class="col-12 col-sm-6 col-lg-3"
                             data-aos="fade-up"
                             data-aos-delay="">

                            <article class="card-integrante">

                                <div class="foto-integrante">
                                
                                    <img src="images/equipe/Luizao.jpg">
                                  
                                </div>

                                <h3> Luiz Miguel </h3>

                                <span class="funcao-integrante">
                                   Função: Front-End e Análise 
                                </span>

                                <div class="contribuicao-integrante">

                                    <h4>
                                        <i class="ti ti-code"></i>
                                        Contribuições
                                    </h4>

                                    <p>
                                       Luiz Miguel auxiliou na construção das páginas relacionadas ao Front-End, participou efetivamento nos processos de pesquisa de dados confiáveis que foram utilizados visando trazer um ambiente seguro e confiável aos usuário, propôs idéias e sugestões das funcionalidades que são apresentadas dentro do ZTraining
                                    </p>

                                </div>

                            </article>

                        </div>

            </div>

        </section>

    </main>

    <?php include '_inc/footer.php'; ?>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        AOS.init({
            duration: 800,
            once: true,
            offset: 80
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
