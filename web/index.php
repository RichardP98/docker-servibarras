<?php

require_once 'verificar.php';

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

include 'db.php';

$rol = $_SESSION['rol'] ?? '';
$usuario = $_SESSION['usuario'] ?? '';

?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Inventario Red - WMS</title>

  <link rel="stylesheet" href="libs/datatables/assets/css/jquery.dataTables.min.css">
  <link rel="icon" href="IMG/icono.ico" type="image/x-icon">
  <link rel="stylesheet" href="css/style.css">

</head>
<body>

<div style="background:#eee;padding:10px;margin:10px;">
    <strong>Usuario:</strong> <?= htmlspecialchars($usuario) ?><br>
    <strong>Rol:</strong> <?= htmlspecialchars($rol) ?>
</div>

<header class="header-top">

    <div class="logo-container">
        <img src="IMG/LogoMenu.png" alt="Logo" class="logo">
        <h1 class="company-name">Operación Mizooco</h1>
    </div>

    <button class="menu-toggle" onclick="toggleMenu()">☰</button>

    <nav class="nav-container">
        <div class="navlinks" id="navLinks">

            <?php if ($rol == 'administracion'): ?>

                <a href="index.php">WMS</a>
                <a href="etiquetadoras/index.php">Etiquetadoras</a>
                <a href="ap/index.php">Access Points</a>
                <a href="almacen/index.php">Almacén</a>
                <a href="mantenimiento/index.php">Mantenimiento</a>

            <?php endif; ?>

            <?php if ($rol == 'soporte'): ?>

                <a href="mantenimiento/index.php">Mantenimiento</a>

            <?php endif; ?>

            <?php if ($rol == 'desarrollo'): ?>

                <a href="index.php">WMS</a>
                <a href="etiquetadoras/index.php">Etiquetadoras</a>
                <a href="ap/index.php">Access Points</a>
                <a href="almacen/index.php">Almacén</a>

            <?php endif; ?>

            <a href="logout.php" class="button small danger">
                Cerrar sesión
            </a>

        </div>
    </nav>

</header>

<div class="container">
    <?php include 'wms/index.php'; ?>
</div>

<script src="libs/datatables/assets/js/jquery-3.7.1.min.js"></script>
<script src="libs/datatables/assets/js/jquery.dataTables.min.js"></script>

<script>

$(document).ready(function() {

    $('table').DataTable({

        language: {
            url: "libs/datatables/assets/js/es-ES.json"
        },

        pageLength: 25,

        columnDefs: [
            {
                targets: -1,
                orderable: false,
                searchable: false
            }
        ]

    });

});

function toggleMenu() {
    document.getElementById('navLinks').classList.toggle('show');
}

</script>

</body>
</html>