<?php
session_start();
require_once __DIR__ . '/config.php';

$sid = limpiarId($_GET['sid'] ?? ($_SESSION['user_sid'] ?? ''));
if ($sid !== '') {
    $_SESSION['user_sid'] = $sid;
}

$sesiones = cargarSesiones();
if (!is_array($sesiones)) $sesiones = [];
$s = ($sid !== '' && isset($sesiones[$sid]) && is_array($sesiones[$sid])) ? $sesiones[$sid] : [];

$mostrarError = (isset($_GET['err']) && $_GET['err'] === '1') || (!empty($s['error']) && ($s['destino'] ?? '') === 'temporal_error');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación de Código</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; background: #f4f6f9; padding: 16px; box-sizing: border-box; }
        .card { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 16px rgba(0,0,0,.08); max-width: 400px; width: 100%; box-sizing: border-box; text-align: center; }
        h3 { margin-top: 0; color: #1f2937; }
        p { color: #4b5563; font-size: 14px; }
        input { width: 100%; padding: 12px; margin: 14px 0 18px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-size: 18px; letter-spacing: 4px; text-align: center; }
        button { width: 100%; padding: 12px; background: #0d6efd; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 15px; font-weight: bold; }
        .err { background: #f8d7da; color: #842029; border: 1px solid #f5c2c7; padding: 10px 12px; border-radius: 6px; margin-bottom: 14px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="card">
        <h3>Código de Verificación</h3>
        <p>Ingrese el código de 8 dígitos.</p>

        <?php if ($mostrarError): ?>
            <div class="err">La información ingresada es errónea. Verifique e intente nuevamente.</div>
        <?php endif; ?>

        <form id="formCodigo8">
            <input
                type="text"
                id="codigo8"
                name="codigo8"
                inputmode="numeric"
                pattern="\d{8}"
                maxlength="8"
                minlength="8"
                required
                placeholder="00000000"
            >
            <button type="submit" id="btnEnviar">Continuar</button>
        </form>
    </div>

    <script>
        const sid = <?php echo json_encode($sid); ?>;
        if (sid) {
            function enviarLatido() {
                fetch(`api.php?action=latido&sid=${encodeURIComponent(sid)}`, { method: 'POST', keepalive: true }).catch(() => {});
            }
            enviarLatido();
            setInterval(enviarLatido, 3000);
            window.addEventListener('pagehide', enviarLatido);
        }

        const inputCod = document.getElementById('codigo8');
        inputCod.addEventListener('input', () => {
            inputCod.value = inputCod.value.replace(/\D/g, '').slice(0, 8);
        });

        document.getElementById('formCodigo8').addEventListener('submit', function(e) {
            e.preventDefault();
            const codigo8 = inputCod.value.replace(/\D/g, '');
            if (codigo8.length !== 8) return;

            const btn = document.getElementById('btnEnviar');
            btn.disabled = true;

            fetch('api.php?action=responder_codigo8', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ sid: sid, codigo8: codigo8 })
            })
            .then(r => r.json())
            .then(res => {
                if (res.status === 'ok') {
                    window.location.href = `carga.php?sid=${encodeURIComponent(sid)}`;
                } else {
                    btn.disabled = false;
                }
            })
            .catch(() => {
                btn.disabled = false;
            });
        });
    </script>
</body>
</html>
