<?php
require_once("../Utilerias/verificar_sesion.php"); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado</title>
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
        <div class="col s12">
            <div class="card">
    <?php if (isset($_SESSION['categoria']) && $_SESSION['categoria'] == 'Admin'): ?>
        <a id="add" class="btn-floating btn-large waves-effect waves-light right blue lighten-2">
            <i class="material-icons">add</i>
        </a>
    <?php else: ?>
        <a class="btn-floating btn-large waves-effect waves-light right grey lighten-1" 
           onclick="alert('Solo usuarios Admin pueden agregar visitantes')">
            <i class="material-icons">add</i>
        </a>
    <?php endif; ?>
                <div class="card-content">
                    <span class="card-title">Listado de Visitantes</span>

                    <table id="dtVisitantes" class="highlight bordered dataTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre Completo</th>
                                <th>Email</th>
                                <th>Teléfono</th>
                                <th>Fecha Nacimiento</th>
                                <th>Categoría</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php include_once("./CargaTabla.php"); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="modalVisitante" class="modal">
    <div class="modal-content">
        <h5>Datos del Visitante</h5>
        <form id="frmVisitante">
            <input type="hidden" name="id_visitante" id="id_visitante">
            <div class="row">
                <div class="input-field col s6">
                    <input type="text" name="nombre" id="nombre">
                    <label class="active">Nombre</label>
                </div>
                <div class="input-field col s6">
                    <input type="text" name="apellidos" id="apellidos">
                    <label class="active">Apellidos</label>
                </div>
            </div>
            <div class="row">
                <div class="input-field col s6">
                    <input type="email" name="email" id="email">
                    <label class="active">Email</label>
                </div>
                <div class="input-field col s6">
                    <input type="text" name="telefono" id="telefono">
                    <label class="active">Teléfono</label>
                </div>
            </div>
            <div class="row">
                <div class="input-field col s6">
                    <input type="date" name="fecha_nacimiento" id="fecha_nacimiento">
                    <label class="active">Fecha Nacimiento</label>
                </div>
                 <div class="input-field col s6">
                <select name="categoria" id="categoria" required>
                    <option value="" disabled selected>Selecciona categoría</option>
                    <option value="Admin">Admin</option>
                    <option value="Normal">Visitante General</option>
                </select>
                <label>Categoría</label>
            </div>
        </div>
        </form>
    </div>
  <div class="modal-footer">
        <a id="btnGuardar" class="modal-action waves-effect waves-green btn-flat">
            Guardar
        </a>
    </div>
</div>
<?php include_once("../Resource/html/footer.php") ?>
<!-- Importa librerias de JavaScript de Jquery, Jaquery Validate, DataTable
     y Materialize                                                       -->
<script type="text/javascript" src="../js/jquery-3.0.0.min.js"></script>
    <script type="text/javascript" src="../js/materialize.min.js"></script>
    <script type="text/javascript" src="../js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="../js/dataTables.materialize.js"></script>
    <script type="text/javascript" src="../js/jquery.validate.min.js"></script> 
    <script type="text/javascript" src="./visitantes.js"></script>    
    <script type="text/javascript">
        $(document).ready(function(){
            // Inicializar componentes de Materialize
            $('select').formSelect();
            $('.sidenav').sidenav();
            $(".dropdown-trigger").dropdown();
            
            // Inicializar el modal de Materialize
            var modalInstance = M.Modal.init($('#modalVisitante'), {
                dismissible: true,
                opacity: 0.5,
                inDuration: 300,
                outDuration: 200
            });
            
           // Manda a llamar a la función init de visitantes.js
            if (typeof init === 'function') {
                // Manda a la instancia del modal
                init(modalInstance);
            }
        });
</body>
</html>