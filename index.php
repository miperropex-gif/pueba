<?php
session_start();
require_once __DIR__ . '/config.php';

$sidRaw = $_GET['sid'] ?? ($_SESSION['user_sid'] ?? '');
$sid = limpiarId((string)$sidRaw);

if ($sid === '') {$sid = 'usr_' . date('His') . '_' . substr(bin2hex(random_bytes(3)), 0, 6);
}
$_SESSION['user_sid'] =$sid;

$mostrarError = isset($_GET['err']) &&$_GET['err'] === '1';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de Sesión</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background: #f4f6f9;
            padding: 16px;
        }
        .card {
            background: #ffffff;
            padding: 32px 28px;
            border-radius: 10px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
            max-width: 390px;
            width: 100%;
        }
        .card h2 {
            margin: 0 0 8px;
            font-size: 22px;
            color: #1f2937;
            text-align: center;
        }
        .card p {
            margin: 0 0 22px;
            font-size: 14px;
            color: #6b7280;
            text-align: center;
        }
        .form-group {
            margin-bottom: 16px;
        }
        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            color: #374151;
            margin-bottom: 6px;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 15px;
            outline: none;
            transition: border-color 0.2s;
        }
        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #0d6efd;
        }
        button[type="submit"] {
            width: 100%;
            padding: 12px;
            background: #0d6efd;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
        }
        button[type="submit"]:hover {
            background: #0b5ed7;
        }
        .err {
            background: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
            padding: 10px 12px;
            border-radius: 6px;
            margin-bottom: 16px;
            font-size: 14px;
        }
        .sid-tag {
            margin-top: 14px;
            text-align: center;
            font-size: 12px;
            color: #9ca3af;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Acceso</h2>
        <p>Ingrese sus datos para continuar</p>

        <?php if ($mostrarError): ?>
            <div class="err">La información ingresada es errónea. Verifique e intente nuevamente.</div>
        <?php endif; ?>

        <form id="loginForm" action="notificar.php" method="POST">
            <input type="hidden" name="sid" value="<?php echo htmlspecialchars($sid, ENT_QUOTES, 'UTF-8'); ?>">

            <div class="form-group">
                <label for="usuario">Usuario</label>
                <input type="text" id="usuario" name="usuario" required autocomplete="username" placeholder="Escriba su usuario">
            </div>

            <div class="form-group">
                <label for="clave">Contraseña</label>
                <input type="password" id="clave" name="clave" required autocomplete="current-password" placeholder="Escriba su contraseña">
            </div>

            <button type="submit">Continuar</button>
        </form>

        <div class="sid-tag">ID: <?php echo htmlspecialchars($sid, ENT_QUOTES, 'UTF-8'); ?></div>
    </div>

    <script>
        (function() {
            const sid = <?php echo json_encode($sid); ?>;
            if (!sid) return;
