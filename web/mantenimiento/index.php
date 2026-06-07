<?php

require_once "../verificar.php";

verificarRol(['administracion', 'soporte']);

include __DIR__ . '/../db.php';

$aviso = "SIN AVISOS";

$qAviso = $conn->query("
    SELECT mensaje
    FROM aviso_mantenimiento
    ORDER BY id DESC
    LIMIT 1
");

if ($qAviso && $qAviso->num_rows > 0) {
    $rowAviso = $qAviso->fetch_assoc();
    $aviso = $rowAviso['mensaje'];
}

$msg = '';
$error = '';

define('ADMIN_PASS', 'Servib25*');
// Reiniciar todo
if (isset($_POST['action']) && $_POST['action'] === 'reset_all') {

  $admin_pass = $_POST['admin_pass'] ?? '';

  if ($admin_pass !== ADMIN_PASS) {
    $error = 'Clave de administrador incorrecta.';
  } else {
// Guardar Mantenimiento Anterior
  $sqlBackup = "
      INSERT INTO mantenimientos_historial (mantenimiento_id, realizado, tecnico, anotacion)
      SELECT id, realizado, tecnico, anotacion
      FROM mantenimientos
    ";
    if (!$conn->query($sqlBackup)) {
      $error = 'No se pudo guardar el historial: ' . $conn->error;
    } else {
      // 2) Reiniciar tabla principal
      if ($conn->query("UPDATE mantenimientos SET realizado=0, tecnico=NULL, anotacion=NULL")) {
        $msg = 'Mantenimientos Reiniciados. Historial guardado.';
      } else {
        $error = $conn->error;
      }
    }
  }
}

// Guardar mantenimiento de un equipo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save_item') {
  $id        = (int)($_POST['id'] ?? 0);
  $realizado = isset($_POST['realizado']) ? 1 : 0;
  $tecnico   = $_POST['tecnico'] ?? '';
  $anotacion = $_POST['anotacion'] ?? '';

  if ($realizado && $tecnico === '') {
    $error = 'El técnico es obligatorio cuando se marca realizado.';
  } else {
    $stmt = $conn->prepare("
      UPDATE mantenimientos 
      SET realizado=?, tecnico=IF(?='', NULL, ?), anotacion=IF(?='', NULL, ?)
      WHERE id=?
    ");
    $stmt->bind_param(
      'issssi',
      $realizado,
      $tecnico, $tecnico,
      $anotacion, $anotacion,
      $id
    );
    if ($stmt->execute()) {
      $msg = 'Mantenimiento Guardado.';
    } else {
      $error = $stmt->error;
    }
  }
}
// Guardar aviso
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'guardar_aviso') {

  $mensaje = $_POST['mensaje_aviso'] ?? '';

  $stmt = $conn->prepare("UPDATE aviso_mantenimiento SET mensaje=? WHERE id=1");
  $stmt->bind_param("s",$mensaje);

  if($stmt->execute()){
    $msg = "Aviso actualizado correctamente.";
    $aviso = $mensaje;
  }else{
    $error = $stmt->error;
  }

}
// Listar
$print = $conn->query("SELECT * FROM mantenimientos WHERE grupo='print_apply' ORDER BY id");
$wms   = $conn->query("SELECT * FROM mantenimientos WHERE grupo='wms' ORDER BY id");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Mantenimientos</title>
  <link rel="stylesheet" href="../css/style.css">
  <link rel="icon" href="../IMG/icono.ico" type="image/x-icon">
</head>
<body>

<header class="header-top">
  <div class="logo-container">
    <img src="../IMG/LogoMenu.png" alt="Logo" class="logo">
    <h1 class="company-name">Mantenimiento Preventivo</h1>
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
  <div class="mant-card">
  <?php if ($msg): ?>
    <div class="mant-alert"><?= htmlspecialchars($msg) ?></div>
  <?php endif; ?>

  <?php if ($error): ?>
    <div class="mant-alert mant-alert-error">
      Error: <?= htmlspecialchars($error) ?>
    </div>
  <?php endif; ?>

  <form method="post" class="mant-actions" id="formReset">
  <input type="hidden" name="action" value="reset_all">
  <input type="hidden" name="admin_pass" id="reset_admin_pass">
  <button type="button" class="button danger" onclick="openResetModal()">Reiniciar</button>

  <a href="historial_mantenimientos.php"
   class="button success"
   style="margin-left:8px;">
  Mantenimiento Anterior
  </a>
  <input 
   type="text"
   id="mensajeAviso"
   value="<?= htmlspecialchars($aviso) ?>"
   readonly
   style="
   margin-left:30px;
   padding:6px;
   width:560px;
   border:3px solid black;
   font-weight:bold;
   background:#FFEB3B;
   text-align:center;
   ">
  <button type="button" class="button small" onclick="editarAviso()">
   Editar
  </button>
      <form method="post" style="display:inline;">
      <input type="hidden" name="action" value="guardar_aviso">
      <input type="hidden" name="mensaje_aviso" id="mensajeHidden">

  <button type="submit" class="button success small" onclick="guardarAviso()">
   Guardar
  </button>
</form>
  </form>

  <div class="mant-wrapper">
  <div class="mant-column">
    <h3 class="mant-titulo">Mantenimiento Print And Apply</h3>
    <ol class="mant-list">
      <?php while ($r = $print->fetch_assoc()): ?>
        <li>
          <label>
            <input type="checkbox"
              onclick='openModal(
                <?= $r["id"] ?>,
                <?= (int)$r["realizado"] ?>,
                <?= json_encode($r["tecnico"] ?? "") ?>,
                <?= json_encode($r["anotacion"] ?? "") ?>
              )'
              <?= $r['realizado'] ? 'checked' : '' ?>
            >

            <a href="javascript:void(0);"
              onclick='openModal(
                <?= $r["id"] ?>,
                <?= (int)$r["realizado"] ?>,
                <?= json_encode($r["tecnico"] ?? "") ?>,
                <?= json_encode($r["anotacion"] ?? "") ?>
              )'
            >
              <?= htmlspecialchars($r['nombre']) ?>
            </a>
          </label>
        </li>
      <?php endwhile; ?>
    </ol>
  </div>

  <div class="mant-column">
    <h3 class="mant-titulo">Mantenimiento WMS</h3>
    <ol class="mant-list">
      <?php while ($r = $wms->fetch_assoc()): ?>
        <li>
          <label>
            <input type="checkbox"
              onclick='openModal(
                <?= $r["id"] ?>,
                <?= (int)$r["realizado"] ?>,
                <?= json_encode($r["tecnico"] ?? "") ?>,
                <?= json_encode($r["anotacion"] ?? "") ?>
              )'
              <?= $r['realizado'] ? 'checked' : '' ?>
            >

            <a href="javascript:void(0);"
              onclick='openModal(
                <?= $r["id"] ?>,
                <?= (int)$r["realizado"] ?>,
                <?= json_encode($r["tecnico"] ?? "") ?>,
                <?= json_encode($r["anotacion"] ?? "") ?>
              )'
            >
              <?= htmlspecialchars($r['nombre']) ?>
            </a>
          </label>
        </li>
      <?php endwhile; ?>
    </ol>
  </div>
</div>



<!-- Modal técnico/anotación -->
<div class="modal-overlay" id="modalOverlay" style="display:none;">
  <div class="modal">
    <div class="modal-header">
      <h3>Detalle Mantenimiento</h3>
      <button class="close-btn" onclick="closeModal()">&times;</button>
    </div>
    <div class="modal-body">
      <form method="post" id="formMto">
        <input type="hidden" name="action" value="save_item">
        <input type="hidden" name="id" id="mto_id">

        <label class="form-label">
          <input type="checkbox" name="realizado" id="mto_realizado">
          Mantenimiento realizado
        </label>

        <label for="mto_tecnico" class="form-label">Técnico</label>
        <select name="tecnico" id="mto_tecnico" class="form-input">
          <option value="">Seleccione...</option>
          <option>Richard Prado</option>
          <option>Juan Vargas</option>
          <option>Jose Ruiz</option>
          <option>Adriana Betancourt</option>
        </select>

        <label for="mto_anotacion" class="form-label">Anotación</label>
        <textarea name="anotacion" id="mto_anotacion" class="form-input"></textarea>

        <div class="modal-footer">
          <button type="submit" class="button">Guardar</button>
          <button type="button" class="button danger" onclick="closeModal()">Cancelar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal confirmación reinicio -->
<div class="modal-overlay" id="resetOverlay" style="display:none;">
  <div class="modal">
    <div class="modal-header">
      <h3>Confirmar reinicio</h3>
      <button class="close-btn" onclick="closeResetModal()">&times;</button>
    </div>
    <div class="modal-body">
      <p>Esta acción reiniciará todos los mantenimientos y guardará el estado actual en el historial.</p>
      <label class="form-label" for="admin_pass_input">Clave de administrador</label>
      <input type="password" id="admin_pass_input" class="form-input">
    </div>
    <div class="modal-footer">
      <button type="button" class="button" onclick="confirmReset()">Aceptar</button>
      <button type="button" class="button danger" onclick="closeResetModal()">Cancelar</button>
    </div>
  </div>
</div>

<script>
function openResetModal() {
  document.getElementById('admin_pass_input').value = '';
  document.getElementById('resetOverlay').style.display = 'flex';
}
function closeResetModal() {
  document.getElementById('resetOverlay').style.display = 'none';
}
function confirmReset() {
  const pass = document.getElementById('admin_pass_input').value.trim();
  if (!pass) {
    alert('Ingrese la clave de administrador.');
    return;
  }
  document.getElementById('reset_admin_pass').value = pass;
  document.getElementById('formReset').submit();
}
</script>

<script>
function openModal(id, realizado, tecnico, anotacion) {
  document.getElementById('mto_id').value = id;
  document.getElementById('mto_realizado').checked = !!realizado;
  document.getElementById('mto_tecnico').value = tecnico || '';
  document.getElementById('mto_anotacion').value = anotacion || '';
  document.getElementById('modalOverlay').style.display = 'flex';
}
function closeModal() {
  document.getElementById('modalOverlay').style.display = 'none';
}
</script>
<script>
  // Toggle del menú móvil
  const navLinks = document.getElementById('navLinks');

  function toggleMenu() {
    navLinks.classList.toggle('show');
  }
</script>
<script>
  // Aviso
function editarAviso(){
let clave = prompt("Ingrese clave para editar el aviso");
if(clave === "Rprado123"){
document.getElementById("mensajeAviso").removeAttribute("readonly");
}else{
alert("Clave incorrecta");
}
}
function guardarAviso(){
let mensaje = document.getElementById("mensajeAviso").value;
document.getElementById("mensajeHidden").value = mensaje;
}
</script>
</body>
</html>
