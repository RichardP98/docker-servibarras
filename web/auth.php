<?php
function permitir($modulo) {

    $rol = $_SESSION['rol'] ?? '';

    // ADMIN: acceso total
    if ($rol == 'administracion') {
        return true;
    }

    // SOPORTE: todo menos mantenimiento
    if ($rol == 'soporte') {
        if ($modulo == 'mantenimiento') {
            return false;
        }
        return true;
    }

    // DESARROLLO: solo mantenimiento
    if ($rol == 'desarrollo') {
        if ($modulo == 'mantenimiento') {
            return true;
        }
        return false;
    }

    return false;
}
?>