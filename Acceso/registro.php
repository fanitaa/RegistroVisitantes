<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <!--Se importan las librerias de Materialize,DataTables e Iconos-->
    <link type="text/css" rel="stylesheet" href="../css/materialize.min.css" media="screen,projection"/>
    <link type="text/css" rel="stylesheet" href="../css/dataTables.materialize.css"/>
    <link type="text/css" rel="stylesheet" href="../css/default.css"/>
    <link rel="icon" type="image/x-icon" href="../fonts/tecnm.ico" />
    <link type="text/css" rel="stylesheet" href="../css/styles.css"/>
</head>
<body>
<?php include_once("../Resource/html/header.php"); ?>
<div class="container">
    <div class="row">
        <div class="col s12 m10 offset-m1">
            <div class="card">
                <div class="card-content">
                    <span class="card-title center-align">REGISTRO</span>
                    <br>
                    <form id="frmRegistro" method="post">
                        <!-- Bootones de campos a llenar en el registro -->
                        <div class="row compact-form">
                            <div class="col s12 m6">
                                <input type="text" name="nombre" placeholder="Nombre(s)" required>
                            </div>

                            <div class="col s12 m6">
                                <input type="text" name="apellidos" placeholder="Apellidos" required>
                            </div>

                            <div class="col s12 m6">
                                <input type="tel" name="telefono" placeholder="Teléfono" required>
                            </div>

                            <div class="col s12 m6">
                                <input type="date" name="fecha_nacimiento" required>
                            </div>

                            <div class="col s12">
                                <input type="email" name="email" placeholder="Correo electrónico" required>
                            </div>

                            <div class="col s12 m6">
                                <input type="password" name="password" placeholder="Contraseña" required>
                            </div>

                            <div class="col s12 m6">
                                <input type="password" name="confirmar" placeholder="Confirmar contraseña" required>
                            </div>

                            <div class="col s12">
                                <select name="categoria" required>
                                    <option value="" disabled selected>Categoría</option>
                                    <option value="Admin">Admin</option>
                                    <option value="Normal">Normal</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Botón para registrarse -->
                        <div class="row">
                            <div class="input-field col s12 center-align">
                                <button class="btn waves-effect waves-light grey" type="submit">
                                    Registrarse
                                </button>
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
     y Materialize -->
<script src="../js/jquery-3.0.0.min.js"></script>
<script src="../js/materialize.min.js"></script>
<script>
    $(document).ready(function(){
        $('select').formSelect();
        $('.sidenav').sidenav();
        
        // Agregar script para manejar el envío del formulario con AJAX
        $('#frmRegistro').on('submit', function(e){
            e.preventDefault();
            
            // Valida que las contraseñas sean correctas
            var password = $('input[name="password"]').val();
            var confirmar = $('input[name="confirmar"]').val();
            
            if (password !== confirmar) {
                M.toast({
                    html: 'Las contraseñas no coinciden',
                    classes: 'rounded red lighten-2'
                });
                return false;
            }
            
            // Envia los datos al AJAX
            $.ajax({
                type: "POST",
                url: "guardar_usuario.php",
                dataType: 'json',
                data: $(this).serialize(),
                success: function(respuesta){
                    if (respuesta.status == 1){
                        // Moensaje de éxito
                        M.toast({
                            html: respuesta.msg,
                            classes: 'rounded green lighten-2'
                        });
                        
                        // Redirige al login enseguida de registrar
                        setTimeout(function(){
                            window.location.href = "login.php";
                        }, 1500);
                        
                    } else {
                        // Mensaje de error
                        M.toast({
                            html: respuesta.msg,
                            classes: 'rounded red lighten-2'
                        });
                    }
                },
                error: function(){
                    M.toast({
                        html: 'Error en la conexión',
                        classes: 'rounded red lighten-2'
                    });
                }
            });
        });
    });
</script>
</body>
</html>