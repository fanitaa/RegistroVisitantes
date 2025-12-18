<?php
require_once("../Modelo/Visitante.php");

$obj = new Visitante();
$tuplas = $obj->Consultar();

foreach ($tuplas as $tupla){
        $ide = $tupla['id_visitante'];
        $nombre = $tupla['nombre'];
        $apellidos =$tupla['apellidos'];
        $email = $tupla['email'];
        $telefono = $tupla['telefono'];
        $fecha_nac = $tupla['fecha_nacimiento'];
        $categoria = $tupla['categoria'];

        echo "<tr id='$ide'>
                <td>$ide</td>
                <td>$nombre $apellidos</td>
                <td>$email</td>
                <td>$telefono</td>
                <td>$fecha_nac</td>
                <td>$categoria</td>
                <td>";
                     if (isset($_SESSION['categoria']) && $_SESSION['categoria'] == 'Admin') {
        echo "<i class='material-icons edit'
               data-ide='$ide'
               data-nombre='$nombre'
               data-apellidos='$apellidos'
               data-email='$email'
               data-telefono='$telefono'
               data-fecha='$fecha_nac'
               data-categoria='$categoria'>
               create
            </i>
            <i class='material-icons delete' data-ide='$ide'>
               delete_forever
            </i>";
    } else {
        echo "<span class='grey-text'>Sin permisos</span>";
    }
    
    echo "</td>
          </tr>";
    }
?>
