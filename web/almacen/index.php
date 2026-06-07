<?php

require_once "../verificar.php";

verificarRol(['administracion', 'desarrollo']);

?>

<?php

include '../db.php';

$msg = '';
$error = '';
if (isset($_GET['msg'])) $msg = $_GET['msg'];
if (isset($_GET['error'])) $error = $_GET['error'];

$sql = "SELECT id, Descripcion, Cod, Codigo_SIESA, Stock_Semana, Stock_Antiguo, Faltante FROM almacen ORDER BY id";
$res = $conn->query($sql);

$items = [];
if ($res) while ($row = $res->fetch_assoc()) $items[] = $row;
else $error = "Error al obtener datos: " . $conn->error;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Inventario – Stock semanal</title>
  <link rel="stylesheet" href="../css/style.css" />
  <link rel="icon" href="../IMG/icono.ico" type="image/x-icon">
  <link rel="stylesheet" href="../libs/datatables/assets/css/jquery.dataTables.min.css" />
</head>
<body>
  <header class="header-top">
    <div class="logo-container">
      <img src="../IMG/LogoMenu.png" alt="Logo" class="logo">
      <h1 class="company-name">Almacén De Repuestos</h1>
    </div>
    <button class="menu-toggle" onclick="toggleMenu()">☰</button>
    <nav class="nav-container">
      <div class="navlinks" id="navLinks">
        <a href="../index.php">WMS</a>
        <a href="../etiquetadoras/index.php">Etiquetadoras</a>
        <a href="../ap/index.php">Access Points</a>
        <a href="../mantenimiento/index.php">Mantenimiento</a>
        <a href="../almacen/index.php" class="active">Almacén</a>
        <a href="../logout.php" class="button small danger">Cerrar sesión</a>
      </div>
    </nav>
  </header>

  <div class="container">
    <h1>Inventario – Stock semanal</h1>

    <?php if ($msg): ?>
      <div class="card" style="background-color: #d1e7dd; color: #0f5132;"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
      <div class="card" style="background-color: #f8d7da; color: #842029;"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if (count($items) > 0): ?>
    <form method="post" action="guardar_inventario.php" id="form-inventario">
      <div class="table-responsive">
  <table id="tablaInventario" class="table">
    <thead>
      <tr>
        <th>Codigo</th>
        <th>Descripción</th>
        <th>Cantidad (Stock Semana)</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($items as $item): ?>
      <tr>
        <td><?= htmlspecialchars($item['Cod']) ?></td>
        <td><?= htmlspecialchars($item['Descripcion']) ?></td>
        <td>
          <input type="number" class="form-input" name="stock_semana[<?= $item['id'] ?>]" min="0" step="1" value="<?= htmlspecialchars($item['Stock_Semana']) ?>" />
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
	 
      <button type="submit" class="button">Guardar cambios</button>
      <button type="button" id="btnExportar" class="button" style="background-color: #28a745; margin-left: 10px;">Exportar Excel completo</button>
    </form>
    <?php else: ?>
      <p>No hay registros para mostrar.</p>
    <?php endif; ?>
  </div>

  <script src="../libs/datatables/assets/js/jquery-3.7.1.min.js"></script>
  <script src="../libs/datatables/assets/js/jquery.dataTables.min.js"></script>
  <script>
    document.querySelectorAll('.navlinks a').forEach(link => {
      link.addEventListener('click', () => {
        document.querySelector('.navlinks').classList.remove('show');
      });
    });

    $(document).ready(function() {
      $('#tablaInventario').DataTable({
        language: { url: "../libs/datatables/assets/js/es-ES.json" },
        paging: true,
        searching: true,
        info: true,
        pageLength: 25,
        columnDefs: [{ targets: 1, orderable: false }]
      });

      $('#btnExportar').on('click', function() {
        window.location.href = 'export_almacen.php';
      });
    });

    $('#form-inventario').on('submit', function() {
      return true;
    });

    // --- MENÚ RESPONSIVO ---
    function toggleMenu() {
      const nav = document.getElementById('navLinks');
      nav.classList.toggle('show');
    }
    document.addEventListener('click', function(e) {
      const nav = document.getElementById('navLinks');
      const toggle = document.querySelector('.menu-toggle');
      if (!nav.contains(e.target) && !toggle.contains(e.target)) {
        nav.classList.remove('show');
      }
    });
  </script>
</body>
</html>