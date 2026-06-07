<?php

require_once __DIR__ . '/../verificar.php';

verificarRol(['administracion', 'desarrollo']);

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
/* =========================
   MENSAJES
========================= */
$msg = '';
$error = '';

/* =========================
   CSRF
========================= */
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/* =========================
   PROCESO FORMULARIO
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $error = 'Token de seguridad inválido.';
    } else {

        $action  = $_POST['action'] ?? '';
        $ip      = trim($_POST['IP_Reader'] ?? '');
        $num     = trim($_POST['No_Maquina'] ?? '');
        $tipo    = trim($_POST['Tipo'] ?? '');
        $ingreso = trim($_POST['Ingreso'] ?? '');
        $serial  = trim($_POST['Serial'] ?? '');
        $activo  = trim($_POST['Activo'] ?? '');
        $ipap    = trim($_POST['IP_AP'] ?? '');
        $pass    = $_POST['Pass_Reader'] ?? '';

        if (!empty($ip) && !filter_var($ip, FILTER_VALIDATE_IP)) {
            $error = 'IP Reader inválida.';
        } elseif (!empty($ipap) && !filter_var($ipap, FILTER_VALIDATE_IP)) {
            $error = 'IP Access Point inválida.';
        } else {

            if ($action === 'add') {

                $stmt = $conn->prepare("
                    INSERT INTO wms 
                    (IP_Reader, No_Maquina, Tipo, Ingreso, Serial, Activo, IP_AP, Pass_Reader)
                    VALUES (?,?,?,?,?,?,?,?)
                ");

                $stmt->bind_param('ssssssss', $ip, $num, $tipo, $ingreso, $serial, $activo, $ipap, $pass);

                $stmt->execute() ? $msg = 'Registro agregado.' : $error = $stmt->error;

            } elseif ($action === 'update') {

                $old = trim($_POST['old_ip'] ?? '');

                $stmt = $conn->prepare("
                    UPDATE wms 
                    SET IP_Reader=?, No_Maquina=?, Tipo=?, Ingreso=?, Serial=?, Activo=?, IP_AP=?, Pass_Reader=? 
                    WHERE IP_Reader = ?
                ");

                $stmt->bind_param('sssssssss', $ip, $num, $tipo, $ingreso, $serial, $activo, $ipap, $pass, $old);

                if ($stmt->execute()) {

                    if (!empty($activo)) {
                        $stmt2 = $conn->prepare("
                            UPDATE wms_activos 
                            SET Hostname = ?, Serial = ? 
                            WHERE Activo = ?
                        ");
                        $stmt2->bind_param('sss', $ingreso, $serial, $activo);
                        $stmt2->execute();
                        $stmt2->close();
                    }

                    $msg = 'Registro actualizado.';

                } else {
                    $error = $stmt->error;
                }
            }
        }
    }
}

/* =========================
   ELIMINAR
========================= */
if (isset($_GET['delete'])) {

    $del = trim($_GET['delete']);

    if (filter_var($del, FILTER_VALIDATE_IP)) {

        $stmt = $conn->prepare("DELETE FROM wms WHERE IP_Reader = ?");
        $stmt->bind_param('s', $del);

        if ($stmt->execute()) {
            header('Location: index.php');
            exit;
        } else {
            $error = $stmt->error;
        }

    } else {
        $error = 'IP inválida para eliminar.';
    }
}

/* =========================
   CONSULTAS
========================= */
$wmsData = [];
$resultWms = $conn->query("SELECT * FROM wms");

if ($resultWms && $resultWms->num_rows > 0) {
    while ($row = $resultWms->fetch_assoc()) {
        $wmsData[$row['IP_Reader']] = $row;
    }
}

$activosData = [];
$resultAct = $conn->query("SELECT Activo, Hostname, Serial FROM wms_activos");

if ($resultAct) {
    while ($rowA = $resultAct->fetch_assoc()) {
        $activosData[$rowA['Activo']] = $rowA;
    }
}

$rows = $conn->query("SELECT * FROM wms ORDER BY IP_Reader");
?>

<!-- DEBUG OPCIONAL -->
<?php
// echo "WMS OK";
?>

<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../style.css">

<div class="container">
<?php if ($msg): ?>
  <div class="card success"><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
<?php if ($error): ?>
  <div class="card error">Error: <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<div class="card">
  <h3>Listado WMS</h3>
  <button class="button primary" onclick="openModal()">Agregar WMS</button>
  <button class="button primary" onclick="openCambioModal()">Realizar Cambios</button>
  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th>IP Reader</th><th>N° Máquina</th><th>Tipo Máquina</th><th>Hostname</th><th>Serial</th><th>Activo</th><th>IP AP</th><th>Password</th><th>Acciones</th>
        </tr>
      </thead>
      <tbody>
      <?php while($r = $rows->fetch_assoc()) { ?>
        <tr>
          <td><a href="http://<?= htmlspecialchars($r['IP_Reader']) ?>/" target="_blank" class="link-ip"><?= htmlspecialchars($r['IP_Reader']) ?></a></td>
          <td><?= htmlspecialchars($r['No_Maquina']) ?></td>
          <td><?= htmlspecialchars($r['Tipo']) ?></td>
          <td><?= htmlspecialchars($r['Ingreso']) ?></td>
          <td><?= htmlspecialchars($r['Serial']) ?></td>
          <td><?= htmlspecialchars($r['Activo']) ?></td>
          <td><?= htmlspecialchars($r['IP_AP']) ?></td>

          <td>
            <button class="button success" onclick="copyPassword('<?= htmlspecialchars($r['Pass_Reader']) ?>')">Copiar</button>
          </td>

          <td class="actions">
            <button class="button small editBtn"
                    onclick='editModal(<?= json_encode($r, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'
                    aria-label="Editar WMS <?= htmlspecialchars($r['IP_Reader'], ENT_QUOTES, 'UTF-8') ?>">
              Editar
            </button>
          </td>
        </tr>
      <?php } ?>
      </tbody>
    </table>
  </div>
</div>
</div>

<!-- Modal -->
<div class="modal-overlay" id="modalOverlay">
  <div class="modal">
    <div class="modal-header">
      <h3 id="modalTitle">Agregar WMS</h3>
      <button class="close-btn" onclick="closeModal()">X</button>
    </div>
    <div class="modal-body">
      <form method="post" id="modalForm">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
        <input type="hidden" name="action" id="formAction" value="add">
        <input type="hidden" name="old_ip" id="old_ip">

    <label for="IP_Reader" class="form-label">IP Reader</label>
    <div class="input-group">
         <!-- input normal para Agregar / Editar -->
    <input type="text" name="IP_Reader" id="IP_Reader" class="form-input" required>

         <!-- select solo para Realizar cambios -->
    <div id="usarIpWrapper">
        <select id="IP_Reader_select" class="form-input">
        <option value="">-- Seleccionar IP --</option>
        <?php foreach ($wmsData as $ipKey => $row): ?>
              <option value="<?= htmlspecialchars($ipKey, ENT_QUOTES, 'UTF-8') ?>">
        <?= htmlspecialchars($ipKey, ENT_QUOTES, 'UTF-8') ?>
              </option>
        <?php endforeach; ?>
        </select>
     </div>
</div>


        <label for="No_Maquina" class="form-label">N° Máquina</label>
        <input type="text" name="No_Maquina" id="No_Maquina" class="form-input" required>

        <label for="Tipo" class="form-label">Tipo Máquina</label>
        <input type="text" name="Tipo" id="Tipo" class="form-input">

        <label for="Ingreso" class="form-label">Hostname Reader</label>
        <input type="text" name="Ingreso" id="Ingreso" class="form-input">

        <label for="Serial" class="form-label">Serial Reader</label>
        <input type="text" name="Serial" id="Serial" class="form-input">

        <!-- Desplegable solo para flujo Realizar cambios -->
        <div id="activoWrapper">
          <label for="select_activo" class="form-label">Buscar Activo Reader</label>
          <select id="select_activo" class="form-input">
            <option value="">-- Seleccionar activo --</option>
            <?php foreach ($activosData as $activoKey => $data): ?>
              <option value="<?= htmlspecialchars($activoKey, ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($activoKey, ENT_QUOTES, 'UTF-8') ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <label for="Activo" class="form-label">Activo Reader</label>
        <input type="text" name="Activo" id="Activo" class="form-input">

        <label for="IP_AP" class="form-label">IP Access Point</label>
        <input type="text" name="IP_AP" id="IP_AP" class="form-input">

        <input type="hidden" name="Pass_Reader" id="Pass_Reader" value="Servib2023+">

        <div class="modal-footer">
          <div class="footer-left">
            <button type="button"
                    id="deleteBtnModal"
                    class="button danger small"
                    onclick="confirmDelete(document.getElementById('IP_Reader').value)"
                    aria-label="Eliminar este WMS">
              Eliminar
            </button>
          </div>
          <div class="footer-right">
            <button type="submit" id="saveBtnModal" class="button primary">Guardar</button>
            <button type="button" class="button danger cancelBtn" onclick="closeModal()">Cancelar</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
const wmsData     = <?= json_encode($wmsData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
const activosData = <?= json_encode($activosData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

function openModal() {
  const overlay   = document.getElementById('modalOverlay');
  const form      = document.getElementById('modalForm');
  const deleteBtn = document.getElementById('deleteBtnModal');
  const saveBtn   = document.getElementById('saveBtnModal');
  const cancelBtn = document.querySelector('.cancelBtn');
  const activoBox = document.getElementById('activoWrapper');
  const usarIpBox = document.getElementById('usarIpWrapper');

  overlay.style.display = 'flex';
  document.getElementById('modalTitle').innerText = 'Agregar WMS';
  document.getElementById('formAction').value = 'add';
  document.getElementById('old_ip').value = '';

  form.reset();
  document.getElementById('Pass_Reader').value = 'Servib2023+';

  deleteBtn.style.display = 'none';
  saveBtn.textContent = 'Guardar';
  saveBtn.className = 'button primary';
  cancelBtn.className = 'button danger cancelBtn';

  // En alta no se usan ayudas
  activoBox.style.display = 'none';
  usarIpBox.style.display = 'none';

  // En alta, IP editable y select vacío
  document.getElementById('IP_Reader').readOnly = false;
  const sel = document.getElementById('IP_Reader_select');
  if (sel) sel.value = '';
}

function openCambioModal() {
  openModal(); // deja el formulario limpio en modo "add"

  const usarIpBox   = document.getElementById('usarIpWrapper');   // contiene el select de IP
  const activoBox   = document.getElementById('activoWrapper');   // contiene el select de activo
  const ipInput     = document.getElementById('IP_Reader');
  const noMaq       = document.getElementById('No_Maquina');
  const tipo        = document.getElementById('Tipo');
  const ingreso     = document.getElementById('Ingreso');
  const serial      = document.getElementById('Serial');
  const activoInput = document.getElementById('Activo');
  const ipap        = document.getElementById('IP_AP');

  document.getElementById('modalTitle').innerText = 'Realizar cambios WMS';
  document.getElementById('formAction').value = 'update';
  document.getElementById('old_ip').value = '';

  // Mostrar solo los dos desplegables
  usarIpBox.style.display = 'block';
  activoBox.style.display = 'block';

  // Ocultar todos los demás controles (input y su label)
  function hideField(inputEl) {
    if (!inputEl) return;
    inputEl.style.display = 'none';
    const label = document.querySelector('label[for="' + inputEl.id + '"]');
    if (label) label.style.display = 'none';
  }

  hideField(ipInput);     // el input de IP, solo se usará el select
  hideField(noMaq);
  hideField(tipo);
  hideField(ingreso);
  hideField(serial);
  hideField(activoInput); // solo se usará el select de activo
  hideField(ipap);

  // Evitar escritura manual
  ipInput.readOnly     = true;
  activoInput.readOnly = true;
}

// Mantener la lógica de carga por IP y por activo
document.addEventListener('DOMContentLoaded', function () {
  const selIp = document.getElementById('IP_Reader_select');
  if (selIp) {
    selIp.addEventListener('change', function () {
      const ip = this.value;
      const inputIp = document.getElementById('IP_Reader');

      if (!ip || !wmsData[ip]) {
        inputIp.value = '';
        document.getElementById('old_ip').value = '';
        return;
      }

      const data = wmsData[ip];

      inputIp.value = ip;
      document.getElementById('old_ip').value = ip;

      // Aunque los campos estén ocultos, se rellenan para el POST
      document.getElementById('No_Maquina').value = data.No_Maquina || '';
      document.getElementById('Tipo').value       = data.Tipo || '';
      document.getElementById('IP_AP').value      = data.IP_AP || '';
      document.getElementById('Activo').value     = data.Activo || '';
      document.getElementById('Ingreso').value    = data.Ingreso || '';
      document.getElementById('Serial').value     = data.Serial || '';
    });
  }

  const selActivo = document.getElementById('select_activo');
  if (selActivo) {
    selActivo.addEventListener('change', function () {
      const key = this.value;
      if (!key || !activosData[key]) return;

      const data = activosData[key];

      // Solo actualiza el activo; los otros campos los deja como están
      document.getElementById('Activo').value = key;
    });
  }
});

function closeModal() {
  document.getElementById('modalOverlay').style.display = 'none';
}

function editModal(data) {
  openModal();
  const deleteBtn = document.getElementById('deleteBtnModal');
  const saveBtn   = document.getElementById('saveBtnModal');
  const cancelBtn = document.querySelector('.cancelBtn');
  const activoBox = document.getElementById('activoWrapper');
  const usarIpBox = document.getElementById('usarIpWrapper');

  document.getElementById('modalTitle').innerText = 'Editar WMS';
  document.getElementById('formAction').value = 'update';
  document.getElementById('old_ip').value = data.IP_Reader;

  document.getElementById('IP_Reader').value   = data.IP_Reader;
  document.getElementById('No_Maquina').value  = data.No_Maquina;
  document.getElementById('Tipo').value        = data.Tipo;
  document.getElementById('Ingreso').value     = data.Ingreso;
  document.getElementById('Serial').value      = data.Serial;
  document.getElementById('Activo').value      = data.Activo;
  document.getElementById('IP_AP').value       = data.IP_AP;
  document.getElementById('Pass_Reader').value = data.Pass_Reader;

  deleteBtn.style.display = 'inline-block';
  saveBtn.textContent = 'Actualizar';
  saveBtn.className = 'button success';
  cancelBtn.className = 'button primary cancelBtn';

  // En editar no usamos ayudas de IP ni de activo
  activoBox.style.display = 'none';
  usarIpBox.style.display = 'none';

  // Bloquear edición de Hostname (Ingreso), Serial y Activo
  document.getElementById('Ingreso').readOnly = true;
  document.getElementById('Serial').readOnly  = true;
  document.getElementById('Activo').readOnly  = true;

  // IP, tipo, IP_AP sí se pueden editar
  document.getElementById('IP_Reader').readOnly = false;
}

// Cambio de IP desde el desplegable (Realizar cambios)
document.addEventListener('DOMContentLoaded', function () {
  const selIp = document.getElementById('IP_Reader_select');
  if (selIp) {
    selIp.addEventListener('change', function () {
      const ip = this.value;
      const inputIp = document.getElementById('IP_Reader');

      if (!ip || !wmsData[ip]) {
        // Limpiar campos si no hay IP válida
        inputIp.value = '';
        document.getElementById('old_ip').value      = '';
        document.getElementById('No_Maquina').value  = '';
        document.getElementById('Tipo').value        = '';
        document.getElementById('Ingreso').value     = '';
        document.getElementById('Serial').value      = '';
        document.getElementById('Activo').value      = '';
        document.getElementById('IP_AP').value       = '';
        return;
      }

      const data = wmsData[ip];

      inputIp.value = ip;
      document.getElementById('old_ip').value = ip;

      document.getElementById('No_Maquina').value = data.No_Maquina || '';
      document.getElementById('Tipo').value       = data.Tipo || '';
      document.getElementById('IP_AP').value      = data.IP_AP || '';

      if (data.Activo)  document.getElementById('Activo').value  = data.Activo;
      if (data.Ingreso) document.getElementById('Ingreso').value = data.Ingreso;
      if (data.Serial)  document.getElementById('Serial').value  = data.Serial;
    });
  }

  // Autocompletar desde el desplegable de Activo
  const selActivo = document.getElementById('select_activo');
  if (selActivo) {
    selActivo.addEventListener('change', function () {
      const key = this.value;
      if (!key || !activosData[key]) return;

      const data = activosData[key];

      document.getElementById('Activo').value  = key;
      document.getElementById('Ingreso').value = data.Ingreso || '';
      document.getElementById('Serial').value  = data.Serial || '';
    });
  }
});

// Copiar contraseña
async function copyPassword(passwordText) {
  try {
    if (navigator.clipboard && navigator.clipboard.writeText) {
      await navigator.clipboard.writeText(passwordText);
    } else {
      const textarea = document.createElement('textarea');
      textarea.value = passwordText;
      textarea.style.position = 'absolute';
      textarea.style.left = '-9999px';
      document.body.appendChild(textarea);
      textarea.select();
      document.execCommand('copy');
      textarea.remove();
    }
    showToast('¡Contraseña copiada!');
  } catch (err) {
    console.error('Error al copiar:', err);
    showToast('No se pudo copiar');
  }
}

function showToast(text) {
  const msg = document.createElement('div');
  msg.innerText = text;
  msg.style.position = 'fixed';
  msg.style.top = '20px';
  msg.style.right = '20px';
  msg.style.background = '#2d89ef';
  msg.style.color = '#fff';
  msg.style.padding = '8px 18px';
  msg.style.borderRadius = '8px';
  msg.style.zIndex = '9999';
  msg.style.boxShadow = '0 2px 6px rgba(0,0,0,0.2)';
  document.body.appendChild(msg);
  setTimeout(() => msg.remove(), 1200);
}

function confirmDelete(ip) {
  if (confirm('¿Está seguro de eliminar el WMS ' + ip + '?')) {
    window.location.href = '?delete=' + encodeURIComponent(ip);
  }
}

// Cerrar modal al hacer clic fuera
document.addEventListener('click', function (event) {
  const overlay = document.getElementById('modalOverlay');
  const modal   = overlay ? overlay.querySelector('.modal') : null;

  if (!overlay || !modal) return;
  if (overlay.style.display === 'flex' &&
      event.target === overlay &&
      !modal.contains(event.target)) {
    closeModal();
  }
});
</script>

