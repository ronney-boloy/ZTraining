<?php
include_once '_inc/base.php';
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/sobre.css?v=<?php echo time(); ?>">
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
    <title>ZTraining</title> 
</head>

<body>

    <?php include '_inc/menu-sobre.php';?>
 
    <!-- ----------------------------BANNER---------------------------------------------->

     <div class="banner-sobre">
        <div class=blc>
            <div class="texto-banner">
                <h1>Transforme seu corpo. <br> Eleve sua mente</h1>
                <p>Descubra o poder do treino personalizado e alcance seus objetivos fitness com a ZTraining</p>
            </div>
        </div>
    </div>

    <div class="cards-sobre">
 <section class="card" style="max-width: 320px">
  <img src="..." class="card-img-top" alt="...">
  <div class="card-body">
    <h4 class="card-title">Card title</h4>
    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
    
  </div>
</section>

<section class="card" style="max-width: 320px">
  <img src="..." class="card-img-top" alt="...  ">
  <div class="card-body">
    <h4 class="card-title">Card title</h4>
    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
    
  </div>
</section>

<section class="card" style="max-width: 320px">
  <img src="..." class="card-img-top" alt="...">
  <div class="card-body">
    <h4 class="card-title">Card title</h4>
    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
    
  </div>
</section>

<section class="card" style="max-width: 320px">
  <img src="..." class="card-img-top" alt="...">
  <div class="card-body">
    <h4 class="card-title">Card title</h4>
    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
    
  </div>
</section>  

    </div>
    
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