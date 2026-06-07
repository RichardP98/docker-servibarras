//<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

// CSRF
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

include '../db.php';
$msg = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF token
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $error = 'Token de seguridad inválido.';
    } else {
        $action = $_POST['action'] ?? '';
        $ip = trim($_POST['IP'] ?? '');
        $nombre = trim($_POST['Nombre'] ?? '');
        $ubic = trim($_POST['Ubicacion'] ?? '');
        $no = trim($_POST['No_Maquina'] ?? '');

        // Validacion IP
        if (empty($ip) || !filter_var($ip, FILTER_VALIDATE_IP)) {
            $error = 'IP inválida o requerida.';
        } else {
            if ($action === 'add') {
                // Verificar IP duplicada
                $check = $conn->prepare("SELECT COUNT(*) FROM dispositivos WHERE IP = ?");
                $check->bind_param('s', $ip);
                $check->execute();
                $check->bind_result($count);
                $check->fetch();
                $check->close();

                if ($count > 0) {
                    $error = 'IP ya existe.';
                } else {
                    $stmt = $conn->prepare("INSERT INTO dispositivos (IP,Nombre,Ubicacion,No_Maquina) VALUES (?,?,?,?)");
                    $stmt->bind_param('ssss', $ip, $nombre, $ubic, $no);
                    if ($stmt->execute()) {
                        $msg = 'Registro agregado correctamente.';
                    } else {
                        $error = 'Error al guardar: ' . $stmt->error;
                    }
                    $stmt->close();
                }
            } elseif ($action === 'update') {
                $old_ip = trim($_POST['old_ip'] ?? '');
                if (empty($old_ip)) {
                    $error = 'IP original requerida.';
                } else {
                    // Verificar IP duplicada (excluyendo el registro actual)
                    $check = $conn->prepare("SELECT COUNT(*) FROM dispositivos WHERE IP = ? AND IP != ?");
                    $check->bind_param('ss', $ip, $old_ip);
                    $check->execute();
                    $check->bind_result($count);
                    $check->fetch();
                    $check->close();

                    if ($count > 0) {
                        $error = 'IP ya existe en otro registro.';
                    } else {
                        $stmt = $conn->prepare("UPDATE dispositivos SET IP=?, Nombre=?, Ubicacion=?, No_Maquina=? WHERE IP = ?");
                        $stmt->bind_param('sssss', $ip, $nombre, $ubic, $no, $old_ip);
                        if ($stmt->execute()) {
                            $msg = 'Registro actualizado correctamente.';
                        } else {
                            $error = 'Error al actualizar: ' . $stmt->error;
                        }
                        $stmt->close();
                    }
                }
            }
        }
    }
} elseif (isset($_GET['delete'])) {
    $del = trim($_GET['delete']);
    if (!empty($del) && filter_var($del, FILTER_VALIDATE_IP)) {
        $stmt = $conn->prepare("DELETE FROM dispositivos WHERE IP = ?");
        $stmt->bind_param('s', $del);
        if ($stmt->execute()) {
            $msg = 'Registro eliminado correctamente.';
        } else {
            $error = 'Error al eliminar: ' . $stmt->error;
        }
        $stmt->close();
    } else {
        $error = 'IP inválida para eliminar.';
    }
    header('Location: index.php');
    exit;
}

try {
    $rows = $conn->query("SELECT * FROM dispositivos ORDER BY IP");
    if (!$rows) {
        throw new Exception("Error en consulta: " . $conn->error);
    }
} catch (Exception $e) {
    $error = $e->getMessage();
    $rows = false;
}
-----------------------------

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dispositivos</title>
    <link rel="icon" href="../IMG/icono.ico" type="image/x-icon">
    <link rel="stylesheet" href="../css/style.css" />
    <link rel="stylesheet" href="../libs/datatables/assets/css/jquery.dataTables.min.css" />
</head>
<body>
<header class="header-top">
  <div class="logo-container">
    <img src="../IMG/LogoMenu.png" alt="Logo" class="logo" />
    <h1 class="company-name">Dispositivos</h1>
  </div>
  <button class="menu-toggle" aria-label="Abrir menú" onclick="toggleMenu()">☰</button>
  <nav class="nav-container" role="navigation">
    <div class="navlinks" id="navLinks">
      <a href="../index.php">WMS</a>
      <a href="../etiquetadoras/index.php">Etiquetadoras</a>
      <a href="../ap/index.php">Access Points</a>
      <a href="../mantenimiento/index.php">Mantenimiento</a>
      <a href="../dispositivos/index.php" class="active">Dispositivos</a>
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
      <h3>Listado Dispositivos</h3>
      <button id="openAddModal" class="button primary" aria-label="Agregar nuevo Dispositivo">Agregar Dispositivo</button>
      <div class="table-responsive">
        <table id="tablaDispositivos" class="table" role="table" aria-label="Tabla de Dispositivos">
          <thead>
            <tr>
              <th scope="col">IP</th>
              <th scope="col">Nombre</th>
              <th scope="col">Ubicación</th>
              <th scope="col">N° Máquina</th>
              <th scope="col">Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($rows && $rows->num_rows > 0):
                while ($r = $rows->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($r['IP']) ?></td>
              <td><?= htmlspecialchars($r['Nombre']) ?></td>
              <td><?= htmlspecialchars($r['Ubicacion']) ?></td>
              <td><?= htmlspecialchars($r['No_Maquina']) ?></td>
              <td class="actions">
                <button class="button ghost small editBtn"
                  data-ip="<?= htmlspecialchars($r['IP']) ?>"
                  data-nombre="<?= htmlspecialchars($r['Nombre']) ?>"
                  data-ubicacion="<?= htmlspecialchars($r['Ubicacion']) ?>"
                  data-no="<?= htmlspecialchars($r['No_Maquina']) ?>"
                  aria-label="Editar Dispositivo <?= htmlspecialchars($r['IP']) ?>">
                  Editar
                </button>
              </td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="5">No hay registros</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
</div>

<!-- Modal Agregar -->
<div class="modal-overlay" id="modalAddOverlay" role="dialog" aria-labelledby="modalAddTitle" aria-hidden="true">
  <div class="modal" role="document">
    <div class="modal-header">
      <h3 id="modalAddTitle">Agregar Dispositivo</h3>
      <button class="close-btn" aria-label="Cerrar" onclick="closeModal('modalAddOverlay')">&times;</button>
    </div>
    <div class="modal-body">
      <form method="post">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
        <input type="hidden" name="action" value="add" />
        <label for="IP" class="form-label">IP <span class="required">*</span></label>
        <input type="text" name="IP" id="IP" class="form-input" required placeholder="192.168.1.1" />
        <label for="Nombre" class="form-label">Nombre</label>
        <input type="text" name="Nombre" id="Nombre" class="form-input" />
        <label for="Ubicacion" class="form-label">Ubicación</label>
        <input type="text" name="Ubicacion" id="Ubicacion" class="form-input" />
        <label for="No_Maquina" class="form-label">N° Máquina</label>
        <input type="text" name="No_Maquina" id="No_Maquina" class="form-input" />
        <div class="modal-footer">
          <button type="submit" class="button primary">Guardar</button>
          <button type="button" class="button danger cancelBtn" onclick="closeModal('modalAddOverlay')">Cancelar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Editar -->
<div class="modal-overlay" id="modalEditOverlay" role="dialog" aria-labelledby="modalEditTitle" aria-hidden="true">
  <div class="modal" role="document">
    <div class="modal-header">
      <h3 id="modalEditTitle">Editar Dispositivo</h3>
      <button class="close-btn" aria-label="Cerrar" onclick="closeModal('modalEditOverlay')">&times;</button>
    </div>
    <div class="modal-body">
      <form method="post">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
        <input type="hidden" name="action" value="update" />
        <input type="hidden" name="old_ip" id="edit_old_ip" />
        <label for="edit_IP" class="form-label">IP <span class="required">*</span></label>
        <input type="text" name="IP" id="edit_IP" class="form-input" required />
        <label for="edit_Nombre" class="form-label">Nombre</label>
        <input type="text" name="Nombre" id="edit_Nombre" class="form-input" />
        <label for="edit_Ubicacion" class="form-label">Ubicación</label>
        <input type="text" name="Ubicacion" id="edit_Ubicacion" class="form-input" />
        <label for="edit_No_Maquina" class="form-label">N° Máquina</label>
        <input type="text" name="No_Maquina" id="edit_No_Maquina" class="form-input" />
        <div class="modal-footer">
          <div class="footer-left">
            <button type="button"
                    class="button danger small deleteBtn"
                    data-ip=""
                    onclick="confirmDelete(this.dataset.ip)"
                    aria-label="Eliminar este Dispositivo">
              Eliminar
            </button>
          </div>
          <div class="footer-right">
            <button type="submit" class="button success">Actualizar</button>
            <button type="button" class="button primary cancelBtn" onclick="closeModal('modalEditOverlay')">Cancelar</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="../libs/datatables/assets/js/jquery-3.7.1.min.js"></script>
<script src="../libs/datatables/assets/js/jquery.dataTables.min.js"></script>
<script>
function confirmDelete(ip) {
    if (confirm('¿Está seguro de eliminar el Dispositivo ' + ip + '?')) {
        window.location.href = '?delete=' + encodeURIComponent(ip);
    }
}

$(document).ready(function () {
    $('#tablaDispositivos').DataTable({
        language: { url: "../libs/datatables/assets/js/es-ES.json" },
        columnDefs: [{ targets: -1, orderable: false, searchable: false }],
        pageLength: 25,
        responsive: true
    });

    // Modal Agregar
    $('#openAddModal').on('click', function() {
        $('#modalAddOverlay').fadeIn().css('display', 'flex');
        $('body').css('overflow', 'hidden');
    });

    // Modal Editar
    $(document).on('click', '.editBtn', function() {
        const ip = $(this).data('ip');
        $('#modalEditOverlay').fadeIn().css('display', 'flex');
        $('#edit_old_ip').val(ip);
        $('#edit_IP').val(ip);
        $('#edit_Nombre').val($(this).data('nombre'));
        $('#edit_Ubicacion').val($(this).data('ubicacion'));
        $('#edit_No_Maquina').val($(this).data('no'));
        $('.deleteBtn').attr('data-ip', ip);
        $('body').css('overflow', 'hidden');
    });

    // Cerrar modal
    $(document).on('click', '.close-btn, .cancelBtn', function() {
        $(this).closest('.modal-overlay').fadeOut();
        $('body').css('overflow', 'auto');
    });

    // Click fuera del modal
    $('.modal-overlay').on('click', function(e) {
        if (e.target === this) {
            $(this).fadeOut();
            $('body').css('overflow', 'auto');
        }
    });

    // Evitar envío accidental con Enter
    $('.modal-body').on('keypress', 'input', function(e) {
        if (e.which === 13 && !$(this).is('textarea')) {
            e.preventDefault();
        }
    });
});

function toggleMenu() {
    $('#navLinks').toggleClass('show');
}

$(document).on('click', function(e) {
    const nav = $('#navLinks');
    const toggle = $('.menu-toggle');
    if (!nav.is(e.target) && nav.has(e.target).length === 0 && 
        !toggle.is(e.target) && toggle.has(e.target).length === 0) {
        nav.removeClass('show');
    }
});
</script>
</body>
</html>
