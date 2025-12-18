<?php
if (!isset($_SESSION)) {
    session_start();
}

function verificarSesion() {
    if (!isset($_SESSION['id_usuario'])) {
        return false;
    }
    return true;
}

function esAdmin() {
    if (!isset($_SESSION['categoria'])) {
        return false;
    }
    return ($_SESSION['categoria'] == 'Admin');
}
?>