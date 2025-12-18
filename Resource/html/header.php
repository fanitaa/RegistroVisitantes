<?php 
if (!isset($_SESSION)){
    $corr = "";
}
$corr = isset($_SESSION["email"]) ? $_SESSION["email"] : "";
$idrol = isset($_SESSION["rol"]) ? $_SESSION["rol"] : "";
$img = isset($_SESSION["imagen"]) ? $_SESSION["imagen"] : "";
$idSess = session_id();

// Control de los permisos mediante sus variables 
$logueado = isset($_SESSION['id_usuario']) ? true : false;
$esAdmin = (isset($_SESSION['categoria']) && $_SESSION['categoria'] == 'Admin') ? true : false;
$nombreUsuario = isset($_SESSION['nombre']) ? $_SESSION['nombre'] : "";
?>
<header>
  <nav class="custom-nav">
    <div class="nav-wrapper">
      <a href="../Home/" class="brand-logo">
        <img src="../fonts/info.ico" alt="Logo" style="height:40px; vertical-align: middle; margin-right: 10px;">
        Visitantes
      </a>
      <a href="#" data-target="slide-out" class="sidenav-trigger right"><i class="material-icons">menu</i></a>
      <ul class="right hide-on-med-and-down">
        <?php
          if (!$logueado) {
            echo "<li><a href='../Acceso/login.php'>Iniciar sesión</a></li>";
          } else {
            // Muestra si el nombre y email están disponibles
            $textoUsuario = $corr;
            if (!empty($nombreUsuario)) {
              $textoUsuario = $nombreUsuario . " (" . $corr . ")";
            }
            echo "<li><a href='../Acceso/destruir.php' class='white-text'>" . htmlspecialchars($textoUsuario) . " (Cerrar)</a></li>";
          }
        ?>
      </ul>
    </div>
  </nav>

  <ul id="slide-out" class="sidenav">
    <li>
      <div class="user-view">
        <?php
          if ($img == "")
            echo "<a href='#user'><img class='circle' src='../Imagenes/logo.png'></a>";
          else
            echo "<a href='#user'><img class='circle' src='$img'></a>";
          
          echo "<a href='#name'><span class='black-text name'>Listado de Visitantes</span></a>";
          
          if ($logueado) {
            echo "<a href='#email'><span class='black-text email'>$corr</span></a>";
            if ($esAdmin) {
              echo "<a href='#rol'><span class='black-text'><i class='material-icons tiny'>security</i> Administrador</span></a>";
            }
          }
        ?>
      </div>
    </li>
    <li><div class="divider"></div></li>
    <li><a class="subheader">Menú Principal</a></li>
    <li><a href="../Visitantes/listar_visitantes.php">Visitantes</a></li>
    
    <?php if (!$logueado): ?>
      <li><a href="../Acceso/registro.php">Registro</a></li>
    <?php else: ?>
      <?php if ($esAdmin): ?>
        <li><a href="#" class="admin-only"><i class="material-icons">security</i>Panel Admin</a></li>
      <?php endif; ?>
      <li><a href="../Acceso/destruir.php"><i class="material-icons">exit_to_app</i>Cerrar sesión</a></li>
    <?php endif; ?>
    
    <li><div class="divider"></div></li>
  </ul>
  
  <script>
  document.addEventListener('DOMContentLoaded', function() {
      // Inicializacion del sidenav
      var sidenavElems = document.querySelectorAll('.sidenav');
      var sidenavInstances = M.Sidenav.init(sidenavElems, {
          edge: 'left',
          draggable: true
      });
      
      // Previene el dirrecionamiento a otros enlaces
      document.querySelectorAll('a[href="#"]').forEach(function(link) {
          link.addEventListener('click', function(e) {
              e.preventDefault();
          });
      });
  });
  </script>
  
  <style>
    .sidenav-trigger i {
      color: white !important;
      font-size: 24px;
    }
    .custom-nav {
      background-color: #200b51ff !important;
    }
    /* Asegurar que el botón del menú sea visible */
    .sidenav-trigger {
      display: block !important;
      margin: 0 15px;
    }
  </style>
</header>