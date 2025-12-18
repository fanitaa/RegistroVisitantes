<?php
require "../Utilerias/conexion.php";

class Visitante {

    public function Consultar(){
        $sql = "SELECT * FROM visitantes ORDER BY nombre";
        return Consulta($sql);
    }

    public function Insertar($post){
        
        $nombre = $post['nombre'];
        $apellidos = $post['apellidos'];
        $email = $post['email'];
        $telefono = $post['telefono'];
        $fecha = $post['fecha_nacimiento'];
        $categoria = $post['categoria'];

        $sql = "INSERT INTO visitantes 
        (nombre, apellidos, email, telefono, fecha_nacimiento, categoria)
        VALUES
        ('$nombre','$apellidos','$email','$telefono','$fecha','$categoria')";

        return Ejecuta($sql);
    }

    public function Actualizar($post){
        $id = $post['id_visitante'];
        $nombre = $post['nombre'];
        $apellidos = $post['apellidos'];
        $email = $post['email'];
        $telefono = $post['telefono'];
        $fecha = $post['fecha_nacimiento'];
        $categoria = $post['categoria'];

        $sql = "UPDATE visitantes SET
        id_visitante = '$id',
        nombre='$nombre',
        apellidos='$apellidos',
        email='$email',
        telefono='$telefono',
        fecha_nacimiento='$fecha',
        categoria='$categoria'
        WHERE id_visitante=$id";

        return Ejecuta($sql);
    }

    public function Eliminar($post){
        $id = $post['id_visitante'];
        return Ejecuta("DELETE FROM visitantes WHERE id_visitante=$id");
    }
}

?>