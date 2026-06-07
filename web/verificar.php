<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario'])) {

    header("Location: /login.php");
    exit;
}

function verificarRol($rolesPermitidos)
{
    $rol = $_SESSION['rol'] ?? '';

    if (!in_array($rol, $rolesPermitidos)) {

        echo "<h2>Acceso denegado</h2>";
        echo "<p>No tiene permisos para ingresar a este modulo.</p>";
        exit;
    }
}