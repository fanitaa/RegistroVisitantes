<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home</title>
    <!-- Importa librerias de estilos de Materialize, DataTable e Iconos -->
    <link type="text/css" rel="stylesheet" href="../css/materialize.min.css" media="screen,projection"/>
    <link type="text/css" rel="stylesheet" href="../css/dataTables.materialize.css"/>
    <link type="text/css" rel="stylesheet" href="../css/default.css"/>
    <link rel="icon" type="image/x-icon" href="../fonts/tecnm.ico" />
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<style>
        .carousel {
            height: 600px;
        }
        .carousel .carousel-item {
            width: 100%;
            height: 100%;
        }
        .carousel img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
    </style>
<body>
<?php include_once("../Resource/html/header.php"); ?>
<!--Seccion del carousel consultando las imagenes directamente de la Base de datos-->
<section>
    <div class="carousel carousel-slider">
    <?php
        require_once("../Modelo/Carousel.php"); 
        $objCarousel = new Carousel();
        $imagenes = $objCarousel->obtenerImagenes(); 

        foreach ($imagenes as $img) {
            echo "<a class='carousel-item' href='#!'><img src='" . $img['imagen'] . "'></a>";
        }
        ?>
    </div>
</section>

<?php include_once("../Resource/html/footer.php") ?>

<!-- Script para carrusel -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var elems = document.querySelectorAll('.carousel');
        M.Carousel.init(elems, {
            fullWidth: true,
            indicators: true,
            duration: 300,
            noWrap: false
        });

        // Desplaza manualmente al hacer clic
        var carouselInstance = M.Carousel.getInstance(elems[0]);
        document.querySelectorAll('.carousel-item').forEach(item => {
            item.addEventListener('click', () => {
                carouselInstance.next(); // Avanza solo al hacer clic
            });
        });
    });
</script>

<!-- Importa librerias de JavaScript de Jquery, Jaquery Validate, DataTable
     y Materialize                                                       -->
<script type="text/javascript" src="../js/jquery-3.0.0.min.js"></script>
    <script type="text/javascript" src="../js/materialize.min.js"></script>
    <script type="text/javascript" src="../js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="../js/dataTables.materialize.js"></script>
    <script type="text/javascript" src="../js/jquery.validate.min.js"></script>     
    <script type="text/javascript" src="./valida.js"></script>     
    <script type="text/javascript">
     $(document).ready(function(){
        $('select').formSelect();
        $('.sidenav').sidenav();
        $(".dropdown-trigger").dropdown();
        $('.tooltipped').tooltip(); 
     });
   
</script>     
</body>
</html>