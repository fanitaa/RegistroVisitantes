<?php
require_once("../Utilerias/conexion.php");

$response = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!isset($_SESSION)) {
        session_start();
    }
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $sql = "SELECT id_usuario, nombre, categoria, password 
            FROM usuarios 
            WHERE email = '$email'";

    $resultado = Consulta($sql);

    if ($resultado && count($resultado) > 0) {

        $usuario = $resultado[0];

        if (password_verify($password, $usuario['password'])) {

            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['nombre']    = $usuario['nombre'];
            $_SESSION['categoria'] = $usuario['categoria'];

            $response['status'] = 1;
            $response['msg'] = "Acceso correcto";

        } else {
            $response['status'] = 0;
            $response['msg'] = "Contraseña incorrecta";
        }

    } else {
        $response['status'] = 0;
        $response['msg'] = "Usuario no encontrado";
    }

} else {
    $response['status'] = 0;
    $response['msg'] = "Solicitud inválida";
}

echo json_encode($response);
