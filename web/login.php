<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

$ldapconn = ldap_connect("ldap://ldap_server");

ldap_set_option($ldapconn, LDAP_OPT_PROTOCOL_VERSION, 3);
ldap_set_option($ldapconn, LDAP_OPT_REFERRALS, 0);

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $user = trim($_POST['usuario'] ?? '');
    $pass = trim($_POST['clave'] ?? '');

    if ($user === "" || $pass === "") {
        $error = "Debe ingresar usuario y contraseña";
    } else {

        /* =========================
           1. CONEXIÓN ADMIN LDAP
        ========================= */
        $adminDn = "cn=admin,dc=empresa,dc=local";
        $adminPass = "admin123";

        if (!@ldap_bind($ldapconn, $adminDn, $adminPass)) {
            die("Error conexión LDAP");
        }

        /* =========================
           2. BUSCAR USUARIO
        ========================= */
        $searchBase = "dc=empresa,dc=local";
        $filter = "(uid=$user)";

        $result = ldap_search($ldapconn, $searchBase, $filter);

        if (!$result) {
            $error = "Error en búsqueda LDAP";
        } else {

            $entries = ldap_get_entries($ldapconn, $result);

            if ($entries["count"] == 0) {
                $error = "Usuario no existe en LDAP";
            } else {

                $userDn = $entries[0]["dn"];

                /* =========================
                   3. VALIDAR PASSWORD
                ========================= */
                if (@ldap_bind($ldapconn, $userDn, $pass)) {

                    $_SESSION['usuario'] = $user;

                    /* =========================
                       4. ASIGNAR ROL POR OU
                    ========================= */

                    $dnParts = explode(",", $userDn);
                    $ou = "";

                    foreach ($dnParts as $part) {
                        if (strpos($part, "ou=") === 0) {
                            $ou = str_replace("ou=", "", $part);
                            break;
                        }
                    }

                    $_SESSION['rol'] = strtolower($ou);

                    header("Location: index.php");
                    exit;

                } else {
                    $error = "Credenciales incorrectas";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Login LDAP</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container" style="max-width:400px;margin:auto;margin-top:80px;">
    <h2>Iniciar sesión</h2>

    <form method="post">
        <input type="text" name="usuario" placeholder="Usuario" required><br><br>
        <input type="password" name="clave" placeholder="Contraseña" required><br><br>
        <button type="submit">Ingresar</button>
    </form>

    <?php if (!empty($error)): ?>
        <p style="color:red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

</div>

</body>
</html>