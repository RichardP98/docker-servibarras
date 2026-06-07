<?php
session_start();
if (!isset($_SESSION['usuario'])) {
  header('Location: ../login.php');
  exit;
}
include __DIR__ . '/../db.php';

// Traer historial + nombre del mantenimiento
$sql = "
  SELECT h.id, m.nombre, m.grupo, h.realizado, h.tecnico, h.anotacion
  FROM mantenimientos_historial h
  JOIN mantenimientos m ON h.mantenimiento_id = m.id
  ORDER BY h.id DESC
  LIMIT 27
";
$hist = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Historial de Mantenimientos</title>
  <link rel="stylesheet" href="../css/style.css">
  <link rel="icon" href="../IMG/icono.ico" type="image/x-icon">
  <link rel="stylesheet" href="../libs/datatables/assets/css/jquery.dataTables.min.css">
</head>
<body>

<header class="header-top">
  <div class="logo-container">
    <img src="../IMG/LogoMenu.png" alt="Logo" class="logo">
    <h1 class="company-name">Historial De Mantenimientos</h1>
  </div>

  <button class="menu-toggle" onclick="toggleMenu()">☰</button>

  <nav class="nav-container">
    <div class="navlinks" id="navLinks">
      <a href="../index.php">WMS</a>
      <a href="../etiquetadoras/index.php">Etiquetadoras</a>
      <a href="../ap/index.php">Access Points</a>
      <a href="../mantenimiento/index.php" class="active">Mantenimiento</a>
      <a href="../almacen/index.php">Almacén</a>
      <a href="../logout.php" class="button small danger">Cerrar sesión</a>
    </div>
  </nav>
</header>

<div class="container">
  <div class="card">
    <div class="card-header">
      <h2 class="card-title">Último Mantenimiento Completado</h2>
      <div class="header-actions">
        <button id="btnExportar" class="button small success">Exportar Excel</button>
        <a href="index.php" class="button small">Volver</a>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th>#</th>
            <th>Equipo</th>
            <th>Grupo</th>
            <th>Realizado</th>
            <th>Técnico</th>
            <th>Anotación</th>
          </tr>
        </thead>
        <tbody>
        <?php if ($hist && $hist->num_rows): ?>
          <?php while ($r = $hist->fetch_assoc()): ?>
            <tr>
              <td><?= (int)$r['id'] ?></td>
              <td><?= htmlspecialchars($r['nombre']) ?></td>
              <td><?= htmlspecialchars($r['grupo']) ?></td>
              <td><?= $r['realizado'] ? 'Sí' : 'No' ?></td>
              <td><?= htmlspecialchars($r['tecnico'] ?? '') ?></td>
              <td><?= htmlspecialchars($r['anotacion'] ?? '') ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="6">No hay historial registrado.</td>
          </tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

</script>
<script src="../libs/datatables/assets/js/jquery-3.7.1.min.js"></script>
<script src="../libs/datatables/assets/js/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function() {
  // DataTables
  $('.table').DataTable({
    language: { url: "../libs/datatables/assets/js/es-ES.json" },
    pageLength: 27,
    columnDefs: [
      { targets: -1, orderable: false, searchable: false }
    ]
  });
  
  // Exportar Excel
  $('#btnExportar').on('click', function() {
    window.location.href = 'export_mantenimiento.php';
  });
});

// Menú hamburguesa
const navLinks = document.getElementById('navLinks');
function toggleMenu() {
  navLinks.classList.toggle('show');
}
</script>
</body>
</html>
