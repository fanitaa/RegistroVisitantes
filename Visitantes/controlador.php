<?php
require_once("../Modelo/Visitante.php");
$obj = new Visitante();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $post = $_POST;

    // Limpieza de datos
    $post['id_visitante'] = isset($post['id_visitante']) ? limpiarCadena($post['id_visitante']) : "";
    $post['nombre'] = isset($post['nombre']) ? limpiarCadena($post['nombre']) : "";
    $post['apellidos'] = isset($post['apellidos']) ? limpiarCadena($post['apellidos']) : "";
    $post['email'] = isset($post['email']) ? limpiarCadena($post['email']) : "";
    $post['telefono'] = isset($post['telefono']) ? limpiarCadena($post['telefono']) : "";
    $post['fecha_nacimiento'] = isset($post['fecha_nacimiento']) ? limpiarCadena($post['fecha_nacimiento']) : "";
    $post['categoria'] = isset($post['categoria']) ? limpiarCadena($post['categoria']) : "";

    $accion = $post["accion"];

    if ($accion == "Ins") {
        $result = $obj->Insertar($post);
    }
    if ($accion == "Act") {
        $result = $obj->Actualizar($post);
    }
    if ($accion == "Eli") {
        $result = $obj->Eliminar($post);
    }

    if ($result) {
        $response['status'] = 1;
        $response['data'] = $post;
    } else {
        $response['status'] = 0;
        $response['data'] = $post;
    }
} else {
    $response['status'] = 0;
}

echo json_encode($response);
?>