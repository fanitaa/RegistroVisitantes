<?php
require_once("../Utilerias/conexion.php");

// Inicia sesión si no esta iniciada
if (!isset($_SESSION)) {
    session_start();
}

$response = ['status' => 0, 'msg' => ''];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recibe datos
    $nombre  = trim($_POST['nombre']);
    $apellidos = trim($_POST['apellidos']);
    $telefono = trim($_POST['telefono']);
    $fecha_nac = $_POST['fecha_nacimiento'];
    $email   = trim($_POST['email']);
    $password = $_POST['password'];
    $password2 = $_POST['confirmar'];
    $categoria = $_POST['categoria'];

    // Validaciones
    if (
        empty($nombre) || empty($apellidos) || empty($telefono) ||
        empty($fecha_nac) || empty($email) || empty($password) || empty($categoria)
    ) {
        $response['msg'] = "Todos los campos son obligatorios";
        echo json_encode($response);
        exit;
    }

    if ($password !== $password2) {
        $response['msg'] = "Las contraseñas no coinciden";
        echo json_encode($response);
        exit;
    }

    // Verifica que el correo sea único
    $verifica = Consulta("SELECT id_usuario FROM usuarios WHERE email='$email'");
    if ($verifica && count($verifica) > 0) {
        $response['msg'] = "El correo ya está registrado";
        echo json_encode($response);
        exit;
    }

    // Método que encripta la contraseña
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Inserta al usuario
    $sql = "INSERT INTO usuarios 
            (nombre, apellidos, telefono, fecha_nacimiento, email, password, categoria)
            VALUES
            ('$nombre','$apellidos','$telefono','$fecha_nac','$email','$password_hash','$categoria')";

    if (Ejecuta($sql)) {
        $response['status'] = 1;
        $response['msg'] = "Registro exitoso. Redirigiendo...";
        echo json_encode($response);
        exit;
    } else {
        $response['msg'] = "Error al registrar usuario";
        echo json_encode($response);
        exit;
    }

} else {
    $response['msg'] = "Acceso no permitido";
    echo json_encode($response);
}