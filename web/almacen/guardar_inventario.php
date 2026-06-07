<?php

require_once '../verificar.php';

// Jefe NO puede modificar
if ($_SESSION['rol'] == 'jefe') {

    die("No tiene permisos para modificar");
}
?>

<?php
// guardar_inventario.php
include '../db.php';

$msg = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['stock_semana'])) {
    $items = $_POST['stock_semana'];

    $conn->begin_transaction();
    try {
        $stmtSet = $conn->prepare("UPDATE almacen SET Stock_Semana = ? WHERE id = ?");
        $stmtNull = $conn->prepare("UPDATE almacen SET Stock_Semana = NULL WHERE id = ?");

        $total = count($items);
        $ok = 0;

        foreach ($items as $id => $val) {
            $id = (int)$id;
            if ($val === '' || $val === null) {
                $stmtNull->bind_param('i', $id);
                if ($stmtNull->execute()) $ok++;
            } else {
                $num = max(0, (int)$val);
                $stmtSet->bind_param('ii', $num, $id);
                if ($stmtSet->execute()) $ok++;
            }
        }

        // Recalcular Faltante
        $sqlUpdateFaltantes = "UPDATE almacen SET Faltante = Stock_Antiguo - Stock_Semana";
        if (!$conn->query($sqlUpdateFaltantes)) {
            throw new Exception($conn->error);
        }

        $conn->commit();
        $msg = "Inventario guardado correctamente. Procesados: $total. OK: $ok.";
    } catch (Throwable $e) {
        $conn->rollback();
        $error = "Error al guardar inventario: " . $e->getMessage();
    }
} else {
    $error = "No se recibieron datos para guardar.";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Guardar Inventario</title>
    <link rel="stylesheet" href="../css/style.css" />
    <link rel="icon" href="../IMG/icono.ico" type="image/x-icon">
</head>
<body>
  <header class="header-top">
    <div class="logo-container">
      <img src="../IMG/LogoMenu.png" alt="Logo" class="logo" />
      <h1 class="company-name">Almacen De Repuestos</h1>
    </div>
  </header>

  <div class="container" style="max-width: 600px; margin-top: 40px;">
      <?php if ($msg): ?>
          <div class="card" style="background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; font-weight: 600; padding: 20px; margin-bottom: 20px; border-radius: 10px;">
              <?= htmlspecialchars($msg) ?>
          </div>
      <?php endif; ?>
      <?php if ($error): ?>
          <div class="card" style="background-color: #f8d7da; color: #842029; border: 1px solid #f5c2c7; font-weight: 600; padding: 20px; margin-bottom: 20px; border-radius: 10px;">
              <?= htmlspecialchars($error) ?>
          </div>
      <?php endif; ?>
      <a href="index.php" class="button" style="display: inline-block; padding: 10px 24px; font-size: 1rem;">
          Volver al inventario
      </a>
  </div>
</body>
</html>
