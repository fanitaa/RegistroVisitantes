<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso</title>
<!--Se importan las librerias de Materialize,DataTables e Iconos-->
<link type="text/css" rel="stylesheet" href="../css/materialize.min.css" media="screen,projection"/>
    <link type="text/css" rel="stylesheet" href="../css/dataTables.materialize.css"/>
    <link type="text/css" rel="stylesheet" href="../css/default.css"/>
    <link rel="icon" type="image/x-icon" href="../fonts/tecnm.ico" />
    <link type="text/css" rel="stylesheet" href="../css/styles.css"/>
</head>
</head>
<body>
  <?php include_once("../Resource/html/header.php"); ?>
<div class="container">
    <div class="row">
        <div class="col s12 m8 offset-m2">
            <div class="card">
                <div class="card-content">
                    <span class="card-title center-align">LOGIN</span>
                    <br>
                    <form id="frm" name="frm" method="post">
                        <!-- Email -->
                        <div class="row">
                            <div class="input-field col s12">
                                <input type="email" name="email" id="email" required>
                                <label for="email">Correo electrónico</label>
                            </div>
                        </div>

                        <!-- Contraseña -->
                        <div class="row">
                            <div class="input-field col s12">
                                <input type="password" name="password" id="password" minlength="8" required>
                                <label for="password">Contraseña</label>
                            </div>
                        </div>

                        <!-- Botones de confirmacion-->
                        <div class="row">
                            <div class="input-field col s12 center-align">

                                <!-- Acceder -->
                                <button class="btn waves-effect waves-light grey" type="submit">
                                    Acceder
                                </button>

                                <!-- Registrar -->
                                <a href="registro.php" class="btn waves-effect waves-light grey">
                                    Registrar
                                </a>

                            </div>
                        </div>

                    </form>

                </div>
            </div>
        </div>      
    </div>
</div>
<?php include_once("../Resource/html/footer.php"); ?>
<!-- Importa librerias de JavaScript de Jquery, Jaquery Validate, DataTable
     y Materialize                                                       -->
<script src="../js/jquery-3.0.0.min.js"></script>
<script src="../js/materialize.min.js"></script>
<script src="../js/jquery.validate.min.js"></script>
<script src="valAcceso.js"></script>
<script>
    $(document).ready(function(){
        $('select').formSelect();
        $('.sidenav').sidenav();
    });
</script>
</body>
</html>