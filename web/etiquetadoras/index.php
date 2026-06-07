<?php

require_once "../verificar.php";

verificarRol(['administracion', 'desarrollo']);



error_reporting(E_ALL);
ini_set('display_errors', 1);

// CSRF
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/../db.php';

$msg   = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // JEFE NO PUEDE MODIFICAR
    if ($_SESSION['rol'] == 'jefe') {

        die("No tiene permisos para modificar");
    }

    // Validar token CSRF
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {

        $error = 'Token de seguridad inválido.';

    } else {

        $action = $_POST['action'] ?? '';

        $ip     = trim($_POST['IP_Impresora'] ?? '');
        $nline  = trim($_POST['No_linea'] ?? '');
        $serial = trim($_POST['Serial'] ?? '');
        $activo = trim($_POST['Activo_Fijo'] ?? '');
        $aplic  = trim($_POST['Serial_Aplicador'] ?? '');
        $modelo = trim($_POST['Modelo'] ?? '');
        $mac    = trim($_POST['MAC'] ?? '');
        $obs    = trim($_POST['Observaciones'] ?? '');

        // Validación IP
        if (empty($ip) || !filter_var($ip, FILTER_VALIDATE_IP)) {

            $error = 'IP inválida o requerida.';

        } elseif (
            !empty($mac) &&
            !preg_match('/^([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})$/', $mac)
        ) {

            $error = 'MAC inválida.';

        } else {

            // =========================
            // AGREGAR
            // =========================
            if ($action === 'add') {

                $check = $conn->prepare("
                    SELECT COUNT(*) 
                    FROM etiquetadoras 
                    WHERE IP_Impresora = ?
                ");

                $check->bind_param('s', $ip);

                $check->execute();

                $check->bind_result($count);

                $check->fetch();

                $check->close();

                if ($count > 0) {

                    $error = 'La IP ya existe.';

                } else {

                    $stmt = $conn->prepare("
                        INSERT INTO etiquetadoras
                        (
                            IP_Impresora,
                            No_linea,
                            Serial,
                            Activo_Fijo,
                            Serial_Aplicador,
                            Modelo,
                            MAC,
                            Observaciones
                        )
                        VALUES (?,?,?,?,?,?,?,?)
                    ");

                    $stmt->bind_param(
                        'ssssssss',
                        $ip,
                        $nline,
                        $serial,
                        $activo,
                        $aplic,
                        $modelo,
                        $mac,
                        $obs
                    );

                    if ($stmt->execute()) {

                        $msg = 'Registro agregado correctamente.';

                    } else {

                        $error = 'Error al guardar.';
                    }

                    $stmt->close();
                }
            }

            // =========================
            // ACTUALIZAR
            // =========================
            elseif ($action === 'update') {

                $old_ip = trim($_POST['old_ip'] ?? '');

                $stmt = $conn->prepare("
                    UPDATE etiquetadoras
                    SET
                        IP_Impresora=?,
                        No_linea=?,
                        Serial=?,
                        Activo_Fijo=?,
                        Serial_Aplicador=?,
                        Modelo=?,
                        MAC=?,
                        Observaciones=?
                    WHERE IP_Impresora=?
                ");

                $stmt->bind_param(
                    'sssssssss',
                    $ip,
                    $nline,
                    $serial,
                    $activo,
                    $aplic,
                    $modelo,
                    $mac,
                    $obs,
                    $old_ip
                );

                if ($stmt->execute()) {

                    $msg = 'Registro actualizado correctamente.';

                } else {

                    $error = 'Error al actualizar.';
                }

                $stmt->close();
            }
        }
    }
}

// ELIMINAR
if (isset($_GET['delete'])) {

    // JEFE NO PUEDE ELIMINAR
    if ($_SESSION['rol'] == 'jefe') {

        die("No tiene permisos para eliminar");
    }

    $del = trim($_GET['delete']);

    if (!empty($del) && filter_var($del, FILTER_VALIDATE_IP)) {

        $stmt = $conn->prepare("
            DELETE FROM etiquetadoras
            WHERE IP_Impresora = ?
        ");

        $stmt->bind_param('s', $del);

        if ($stmt->execute()) {

            $msg = 'Registro eliminado correctamente.';

        } else {

            $error = 'Error al eliminar.';
        }

        $stmt->close();
    }

    header('Location: index.php');
    exit;
}

// CONSULTA TABLA
$rows = $conn->query("
    SELECT *
    FROM etiquetadoras
    ORDER BY IP_Impresora
");

// ARREGLO DE LINEAS
$lineasEtq = [];

if ($rows && $rows->num_rows > 0) {

    $rows->data_seek(0);

    while ($rLinea = $rows->fetch_assoc()) {

        $lineasEtq[$rLinea['No_linea']] = true;
    }

    $rows->data_seek(0);
}

// ACTIVOS
$activosEtq = [];

$resultActEtq = $conn->query("
    SELECT Activo_Fijo, Serial, Modelo, MAC
    FROM etq_activos
    ORDER BY Activo_Fijo
");

if ($resultActEtq && $resultActEtq->num_rows > 0) {

    while ($rowA = $resultActEtq->fetch_assoc()) {

        $activosEtq[$rowA['Activo_Fijo']] = $rowA;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Etiquetadoras</title>
    <link rel="icon" href="../IMG/icono.ico" type="image/x-icon">
    <link rel="stylesheet" href="../css/style.css" />
    <link rel="stylesheet" href="../libs/datatables/assets/css/jquery.dataTables.min.css" />
</head>
<body>
<header class="header-top">
  <div class="logo-container">
    <img src="../IMG/LogoMenu.png" alt="Logo" class="logo" />
    <h1 class="company-name">Etiquetadoras</h1>
  </div>
  <button class="menu-toggle" aria-label="Abrir menú" onclick="toggleMenu()">☰</button>
  <nav class="nav-container" role="navigation">
    <div class="navlinks" id="navLinks">
      <a href="../index.php">WMS</a>
      <a href="../etiquetadoras/index.php" class="active">Etiquetadoras</a>
      <a href="../ap/index.php">Access Points</a>
      <a href="../mantenimiento/index.php">Mantenimiento</a>
      <a href="../almacen/index.php">Almacén</a>
      <a href="../logout.php" class="button small danger">Cerrar sesión</a>
    </div>
  </nav>
</header>

<div class="container">
    <?php if ($msg): ?>
    <div class="card success"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
    <div class="card error">Error: <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    
    <div class="card">
      <h3>Listado Etiquetadoras</h3>
      <?php if ($_SESSION['rol'] != 'jefe'): ?>

<button id="btnOpenAddEtq"
        class="button primary"
        aria-label="Agregar nueva Etiquetadora">
    Agregar Etiquetadora
</button>

<button id="btnOpenChangeEtq"
        class="button primary"
        aria-label="Realizar cambios en Etiquetadora">
    Realizar Cambios
</button>

<?php endif; ?>
      <div class="table-responsive">
        <table id="tablaEtiquetadoras" class="table" role="table" aria-label="Tabla de Etiquetadoras">
          <thead>
            <tr>
              <th scope="col">IP Impresora</th>
              <th scope="col">N° Línea</th>
              <th scope="col">Serial</th>
              <th scope="col">Activo Fijo</th>
              <th scope="col">Serial Aplicador</th>
              <th scope="col">Modelo</th>
              <th scope="col">MAC</th>
              <th scope="col">Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($rows && $rows->num_rows > 0):
                while ($r = $rows->fetch_assoc()): ?>
            <tr>
              <td>
                <a href="http://<?= htmlspecialchars($r['IP_Impresora']) ?>/"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="link-ip">
                  <?= htmlspecialchars($r['IP_Impresora']) ?>
                </a>
              </td>
              <td><?= htmlspecialchars($r['No_linea']) ?></td>
              <td><?= htmlspecialchars($r['Serial']) ?></td>
              <td><?= htmlspecialchars($r['Activo_Fijo']) ?></td>
              <td><?= htmlspecialchars($r['Serial_Aplicador']) ?></td>
              <td><?= htmlspecialchars($r['Modelo']) ?></td>
              <td><?= htmlspecialchars($r['MAC']) ?></td>
              
              <td class="actions">

<?php if ($_SESSION['rol'] != 'jefe'): ?>

    <button class="button small editBtn"
        onclick='openEditEtqModal(<?= json_encode($r, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'
        aria-label="Editar Etiquetadora <?= htmlspecialchars($r['IP_Impresora']) ?>">
        Editar
    </button>

<?php else: ?>

    <span style="color:#888;">Solo lectura</span>

<?php endif; ?>

</td>

            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="8">No hay registros</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
</div>

<!-- Modal Único Etiquetadoras -->
<div class="modal-overlay" id="modalEtqOverlay" role="dialog" aria-labelledby="modalEtqTitle" aria-hidden="true">
  <div class="modal" role="document">
    <div class="modal-header">
      <h3 id="modalEtqTitle">Agregar Etiquetadora</h3>
      <button class="close-btn" aria-label="Cerrar" onclick="closeEtqModal()">&times;</button>
    </div>
    <div class="modal-body">
      <form method="post" id="etqForm">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
        <input type="hidden" name="action" id="etq_action" value="add" />
        <input type="hidden" name="old_ip" id="etq_old_ip" />

        <label for="etq_IP_Impresora" class="form-label">IP Impresora <span class="required">*</span></label>
        <div class="input-group">
          <!-- Input IP normal para Agregar/Editar -->
          <input type="text" name="IP_Impresora" id="etq_IP_Impresora" class="form-input" required placeholder="192.168.1.1" />
          
          <!-- Select de N° Línea solo para Realizar cambios -->
          <div id="etq_usarIpWrapper">
            <select id="etq_linea_select" class="form-input">
              <option value="">-- Seleccionar N° línea --</option>
              <?php foreach ($lineasEtq as $lineaKey => $_): ?>
                <option value="<?= htmlspecialchars($lineaKey) ?>">
                  <?= htmlspecialchars($lineaKey) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <label for="etq_No_linea" class="form-label">N° Línea</label>
        <input type="text" name="No_linea" id="etq_No_linea" class="form-input" />

        <label for="etq_Serial" class="form-label">Serial Impresora</label>
        <input type="text" name="Serial" id="etq_Serial" class="form-input" />

        <label for="etq_Activo_Fijo" class="form-label">Activo Fijo</label>
        <input type="text" name="Activo_Fijo" id="etq_Activo_Fijo" class="form-input" />

        <label for="etq_Serial_Aplicador" class="form-label">Serial Aplicador</label>
        <input type="text" name="Serial_Aplicador" id="etq_Serial_Aplicador" class="form-input" />

        <label for="etq_Modelo" class="form-label">Modelo</label>
        <input type="text" name="Modelo" id="etq_Modelo" class="form-input" />

        <label for="etq_MAC" class="form-label">MAC</label>
        <input type="text" name="MAC" id="etq_MAC" class="form-input" placeholder="AA:BB:CC:DD:EE:FF" />

        <!-- Desplegable solo para flujo Realizar cambios -->
        <div id="etq_activoWrapper">
          <label for="etq_select_activo" class="form-label">Buscar Activo Fijo</label>
          <select id="etq_select_activo" class="form-input">
            <option value="">-- Seleccionar activo --</option>
            <?php if (!empty($activosEtq)): ?>
              <?php foreach ($activosEtq as $activoKey => $data): ?>
                <option value="<?= htmlspecialchars($activoKey) ?>"
                        data-serial="<?= htmlspecialchars($data['Serial']) ?>"
                        data-modelo="<?= htmlspecialchars($data['Modelo']) ?>"
                        data-mac="<?= htmlspecialchars($data['MAC']) ?>">
                  <?= htmlspecialchars($activoKey) ?>
                </option>
              <?php endforeach; ?>
            <?php endif; ?>
          </select>
        </div>

        <div id="etq_obsWrapper">
          <label for="etq_Observaciones" class="form-label">Observaciones</label>
          <textarea name="Observaciones" id="etq_Observaciones" class="form-input form-textarea"></textarea>
        </div>

        <div class="modal-footer">
          <div class="footer-left">
            <button type="button"
                    id="etq_deleteBtnModal"
                    class="button danger small"
                    onclick="confirmDeleteEtq(document.getElementById('etq_IP_Impresora').value)"
                    aria-label="Eliminar esta Etiquetadora">
              Eliminar
            </button>
          </div>
          <div class="footer-right">
            <button type="submit" id="etq_saveBtnModal" class="button primary">Guardar</button>
            <button type="button" class="button danger cancelBtn" onclick="closeEtqModal()">Cancelar</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="../libs/datatables/assets/js/jquery-3.7.1.min.js"></script>
<script src="../libs/datatables/assets/js/jquery.dataTables.min.js"></script>
<script>
function confirmDeleteEtq(ip) {
    if (!ip) {
        alert('No hay IP para eliminar.');
        return;
    }
    if (confirm('¿Está seguro de eliminar la Etiquetadora ' + ip + '?')) {
        window.location.href = '?delete=' + encodeURIComponent(ip);
    }
}

function resetEtqForm() {
    const form = document.getElementById('etqForm');
    form.reset();
    document.getElementById('etq_old_ip').value = '';
}

function openAddEtqModal() {
    resetEtqForm();

    const overlay   = document.getElementById('modalEtqOverlay');
    const title     = document.getElementById('modalEtqTitle');
    const action    = document.getElementById('etq_action');
    const deleteBtn = document.getElementById('etq_deleteBtnModal');
    const saveBtn   = document.getElementById('etq_saveBtnModal');
    const cancelBtn = document.querySelector('#modalEtqOverlay .cancelBtn');
    const activoBox = document.getElementById('etq_activoWrapper');
    const usarLinea = document.getElementById('etq_usarIpWrapper');
    const obsBox    = document.getElementById('etq_obsWrapper');
    const selLinea  = document.getElementById('etq_linea_select');

    title.innerText = 'Agregar Etiquetadora';
    action.value    = 'add';
    deleteBtn.style.display = 'none';

    saveBtn.textContent = 'Guardar';
    saveBtn.className   = 'button primary';
    cancelBtn.className = 'button danger cancelBtn';

    // En alta no usamos select de línea ni de activo
    activoBox.style.display = 'none';
    usarLinea.style.display = 'none';
    obsBox.style.display    = 'block';

    // Mostrar todos los campos
    document.getElementById('etq_IP_Impresora').readOnly = false;

    function showField(id) {
        const input = document.getElementById(id);
        if (!input) return;
        input.style.display = '';
        const label = document.querySelector('label[for="' + id + '"]');
        if (label) label.style.display = '';
    }

    showField('etq_No_linea');
    showField('etq_Serial');
    showField('etq_Activo_Fijo');
    showField('etq_Serial_Aplicador');
    showField('etq_Modelo');
    showField('etq_MAC');

    if (selLinea) selLinea.value = '';

    overlay.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function openChangeEtqModal() {
    openAddEtqModal();

    const title     = document.getElementById('modalEtqTitle');
    const action    = document.getElementById('etq_action');
    const deleteBtn = document.getElementById('etq_deleteBtnModal');
    const activoBox = document.getElementById('etq_activoWrapper');
    const usarLinea = document.getElementById('etq_usarIpWrapper');
    const obsBox    = document.getElementById('etq_obsWrapper');

    title.innerText = 'Realizar cambios Etiquetadora';
    action.value    = 'change';

    // Mostrar solo desplegable de línea y de activo
    activoBox.style.display = 'block';
    usarLinea.style.display = 'block';
    deleteBtn.style.display = 'none';
    obsBox.style.display    = 'none';

    // Ocultar todos los inputs
    function hideField(id) {
        const input = document.getElementById(id);
        if (!input) return;
        input.style.display = 'none';
        const label = document.querySelector('label[for="' + id + '"]');
        if (label) label.style.display = 'none';
    }

    hideField('etq_No_linea');
    hideField('etq_Serial');
    hideField('etq_Activo_Fijo');
    hideField('etq_Serial_Aplicador');
    hideField('etq_Modelo');
    hideField('etq_MAC');

    // IP solo lectura (se rellenará según la línea)
    document.getElementById('etq_IP_Impresora').readOnly = true;
}

function openEditEtqModal(data) {
    resetEtqForm();

    const overlay   = document.getElementById('modalEtqOverlay');
    const title     = document.getElementById('modalEtqTitle');
    const action    = document.getElementById('etq_action');
    const deleteBtn = document.getElementById('etq_deleteBtnModal');
    const saveBtn   = document.getElementById('etq_saveBtnModal');
    const cancelBtn = document.querySelector('#modalEtqOverlay .cancelBtn');
    const activoBox = document.getElementById('etq_activoWrapper');
    const usarLinea = document.getElementById('etq_usarIpWrapper');
    const obsBox    = document.getElementById('etq_obsWrapper');
    const selLinea  = document.getElementById('etq_linea_select');

    title.innerText = 'Editar Etiquetadora';
    action.value    = 'update';
    
    document.getElementById('etq_old_ip').value           = data.IP_Impresora;
    document.getElementById('etq_IP_Impresora').value     = data.IP_Impresora;
    document.getElementById('etq_No_linea').value         = data.No_linea;
    document.getElementById('etq_Serial').value           = data.Serial;
    document.getElementById('etq_Activo_Fijo').value      = data.Activo_Fijo;
    document.getElementById('etq_Serial_Aplicador').value = data.Serial_Aplicador;
    document.getElementById('etq_Modelo').value           = data.Modelo;
    document.getElementById('etq_MAC').value              = data.MAC;
    document.getElementById('etq_Observaciones').value    = data.Observaciones;

    deleteBtn.style.display = 'inline-block';
    saveBtn.textContent     = 'Actualizar';
    saveBtn.className       = 'button success';
    cancelBtn.className     = 'button primary cancelBtn';

    // En editar no usamos desplegables
    activoBox.style.display = 'none';
    usarLinea.style.display = 'none';
    obsBox.style.display    = 'block';

    // Mostrar todos los inputs
    function showField(id) {
        const input = document.getElementById(id);
        if (!input) return;
        input.style.display = '';
        const label = document.querySelector('label[for="' + id + '"]');
        if (label) label.style.display = '';
    }

    showField('etq_No_linea');
    showField('etq_Serial');
    showField('etq_Activo_Fijo');
    showField('etq_Serial_Aplicador');
    showField('etq_Modelo');
    showField('etq_MAC');

    document.getElementById('etq_IP_Impresora').readOnly = false;
    if (selLinea) selLinea.value = '';

    overlay.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeEtqModal() {
    document.getElementById('modalEtqOverlay').style.display = 'none';
    document.body.style.overflow = 'auto';
}

function fillEtqFromLinea(linea) {
    const inputIp = document.getElementById('etq_IP_Impresora');
    if (!linea) {
        inputIp.value = '';
        document.getElementById('etq_old_ip').value        = '';
        document.getElementById('etq_No_linea').value      = '';
        document.getElementById('etq_Serial').value        = '';
        document.getElementById('etq_Activo_Fijo').value   = '';
        document.getElementById('etq_Serial_Aplicador').value = '';
        document.getElementById('etq_Modelo').value        = '';
        document.getElementById('etq_MAC').value           = '';
        return;
    }

    let found = false;
    $('#tablaEtiquetadoras tbody tr').each(function() {
        const lineaCell = $(this).find('td').eq(1).text().trim(); // columna N° Línea
        if (lineaCell === linea) {
            const ipCell = $(this).find('td').eq(0).text().trim();
            inputIp.value = ipCell;
            document.getElementById('etq_old_ip').value        = ipCell;
            document.getElementById('etq_No_linea').value      = lineaCell;
            document.getElementById('etq_Serial').value        = $(this).find('td').eq(2).text().trim();
            document.getElementById('etq_Activo_Fijo').value   = $(this).find('td').eq(3).text().trim();
            document.getElementById('etq_Serial_Aplicador').value = $(this).find('td').eq(4).text().trim();
            document.getElementById('etq_Modelo').value        = $(this).find('td').eq(5).text().trim();
            document.getElementById('etq_MAC').value           = $(this).find('td').eq(6).text().trim();
            found = true;
            return false;
        }
    });

    if (!found) {
        alert('No se encontró ninguna etiquetadora con esa línea.');
    }
}

document.addEventListener('DOMContentLoaded', function () {
    // Autocompletar desde select de activo
    const selectActivo = document.getElementById('etq_select_activo');
    if (selectActivo) {
        selectActivo.addEventListener('change', function () {
            const opt = this.options[this.selectedIndex];
            const activo = opt.value;
            if (!activo) return;

            const serial  = opt.getAttribute('data-serial') || '';
            const modelo  = opt.getAttribute('data-modelo') || '';
            const mac     = opt.getAttribute('data-mac') || '';

            document.getElementById('etq_Activo_Fijo').value = activo;
            if (serial) document.getElementById('etq_Serial').value = serial;
            document.getElementById('etq_Modelo').value = modelo;
            document.getElementById('etq_MAC').value    = mac;
        });
    }

    // Cargar datos al seleccionar línea
    const selectLinea = document.getElementById('etq_linea_select');
    if (selectLinea) {
        selectLinea.addEventListener('change', function () {
            fillEtqFromLinea(this.value);
        });
    }

    // DataTable
    $('#tablaEtiquetadoras').DataTable({
        language: { url: "../libs/datatables/assets/js/es-ES.json" },
        columnDefs: [{ targets: -1, orderable: false, searchable: false }],
        pageLength: 25,
        responsive: true
    });

    // Botones del modal
   const btnAdd = document.getElementById('btnOpenAddEtq');
const btnChange = document.getElementById('btnOpenChangeEtq');

if (btnAdd) {
    btnAdd.addEventListener('click', openAddEtqModal);
}

if (btnChange) {
    btnChange.addEventListener('click', openChangeEtqModal);
}

    // Cerrar modal clic fuera
    document.addEventListener('click', function (e) {
        const overlay = document.getElementById('modalEtqOverlay');
        const modal   = overlay ? overlay.querySelector('.modal') : null;
        if (!overlay || !modal) return;
        if (overlay.style.display === 'flex' && 
            e.target === overlay && 
            !modal.contains(e.target)) {
            closeEtqModal();
        }
    });

    // Enter no envía formulario en inputs (solo textarea)
    $('.modal-body').on('keypress', 'input', function(e) {
        if (e.which === 13 && !$(this).is('textarea')) {
            e.preventDefault();
        }
    });
});

// Menú hamburguesa
function toggleMenu() {
    $('#navLinks').toggleClass('show');
}

$(document).on('click', function(e) {
    const nav    = $('#navLinks');
    const toggle = $('.menu-toggle');
    if (!nav.is(e.target) && nav.has(e.target).length === 0 && 
        !toggle.is(e.target) && toggle.has(e.target).length === 0) {
        nav.removeClass('show');
    }
});
</script>
</body>
</html>
