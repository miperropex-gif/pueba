<?php
session_start();
require_once __DIR__ . '/config.php';

$sid = limpiarId($_GET['sid'] ?? ($_SESSION['user_sid'] ?? ''));
if ($sid !== '') {
    $_SESSION['user_sid'] = $sid;
}

$sesiones = cargarSesiones();
if (!is_array($sesiones)) {
    $sesiones = [];
}
$s = ($sid !== '' && isset($sesiones[$sid]) && is_array($sesiones[$sid])) ? $sesiones[$sid] : [];

$estadoInicial = (string)($s['estado'] ?? 'cargando');
$destinoInicial = (string)($s['destino'] ?? 'carga');
$urlInicio = 'index.php' . ($sid !== '' ? '?sid=' . urlencode($sid) : '');
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description"
    content="Mercantil en Línea Personas: estamos procesando su solicitud para preparar la siguiente página.">
  <meta name="theme-color" content="#0a3d7a">
  <title>Procesando su solicitud | Mercantil en Línea Personas</title>
  <link rel="icon" type="image/svg+xml" href="assets/logo-mercantil.svg">
  <link rel="stylesheet" href="css/styles.css">
</head>

<body class="loading-page">
  <a class="skip-link" href="#loading">Ir al estado de la solicitud</a>

  <h1 class="sr-only" id="loadingHeading">Procesando su solicitud</h1>

  <header class="topbar">
    <div class="topbar__start">
      <span class="hamburger" aria-hidden="true">
        <span class="hamburger__bar"></span>
        <span class="hamburger__bar"></span>
        <span class="hamburger__bar"></span>
      </span>
      <a class="brand" href="<?php echo htmlspecialchars($urlInicio, ENT_QUOTES, 'UTF-8'); ?>" aria-label="Mercantil, volver a iniciar sesión">
        <img class="brand__logo" src="assets/logo-mercantil-header.png" alt="Mercantil" width="164" height="31">
      </a>
      <p class="topbar__product">Mercantil en Línea Personas</p>
    </div>
  </header>

  <div class="app" id="app" data-nav="closed">
    <nav class="sidebar" id="sidebar" aria-label="Menú principal" aria-hidden="true">
      <ul class="sidebar__list">
        <li class="sidebar__cell">
          <span class="sidebar__btn" data-tip="Salir">
            <svg class="sidebar__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
              <path d="M12.8 4.6H6.4a1.7 1.7 0 0 0-1.7 1.7v11.4a1.7 1.7 0 0 0 1.7 1.7h6.4" />
              <path d="M9.9 12h9.4" />
              <path d="m16.2 8.7 3.3 3.3-3.3 3.3" />
            </svg>
          </span>
        </li>
        <li class="sidebar__cell">
          <span class="sidebar__btn" data-tip="Afiliación">
            <svg class="sidebar__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
              <rect x="2.4" y="5.4" width="19.2" height="13.2" rx="2.6" />
              <circle cx="8.3" cy="10.2" r="1.75" />
              <path d="M5.4 15.1c.5-1.35 1.6-2.05 2.9-2.05s2.4.7 2.9 2.05" />
              <path d="M14.4 9.9h4.3M14.4 13.6h4.3" />
            </svg>
          </span>
        </li>
        <li class="sidebar__cell">
          <span class="sidebar__btn" data-tip="Datos personales">
            <svg class="sidebar__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
              <circle cx="12" cy="7.5" r="3.6" fill="currentColor" stroke="none" />
              <path d="M4.3 20c.5-4 3.6-6.4 7.7-6.4s7.2 2.4 7.7 6.4z" fill="currentColor" stroke="none" />
            </svg>
          </span>
        </li>
        <li class="sidebar__cell">
          <span class="sidebar__btn" data-tip="Seguridad">
            <svg class="sidebar__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
              <rect x="4.7" y="10.2" width="14.6" height="9.6" rx="2.1" />
              <path d="M8.3 10.2V7.8a3.7 3.7 0 0 1 7.4 0v2.4" />
              <path d="M12 14.1v2.3" />
            </svg>
          </span>
        </li>
        <li class="sidebar__cell">
          <span class="sidebar__btn" data-tip="Clave de internet">
            <svg class="sidebar__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
              <rect x="4.7" y="10.2" width="14.6" height="9.6" rx="2.1" />
              <path d="M8.3 10.2V7.8a3.7 3.7 0 0 1 7.3-1.1" />
              <path d="M12 14.1v2.3" />
            </svg>
          </span>
        </li>
      </ul>
    </nav>

    <main class="loading" id="loading" aria-labelledby="loadingHeading">
      <!-- Trazado que recorta el borde curvo del panel blanco -->
      <svg class="loading__defs" aria-hidden="true" focusable="false">
        <defs>
          <clipPath id="sheetClip" clipPathUnits="objectBoundingBox">
            <path d="M0,0H0.471C0.475,0.25 0.478,0.5 0.48,0.66C0.482,0.79 0.43,0.92 0.342,1H0Z" />
          </clipPath>
        </defs>
      </svg>

      <!-- Composición fotográfica: collage del banco en duotono azul y
           protagonista a todo color -->
      <div class="loading__media" aria-hidden="true">
        <span class="loading__cell loading__cell--desk">
          <img src="assets/collage/m1.jpg" alt="" width="382" height="221">
        </span>
        <span class="loading__cell loading__cell--work">
          <img src="assets/collage/w1.jpg" alt="" width="382" height="221">
        </span>
        <span class="loading__cell loading__cell--bar">
          <img src="assets/collage/w3.jpg" alt="" width="382" height="221">
        </span>
        <span class="loading__cell loading__cell--senior">
          <img src="assets/collage/m2.jpg" alt="" width="382" height="221">
        </span>
        <span class="loading__cell loading__cell--tablet">
          <img src="assets/collage/s1.jpg" alt="" width="382" height="221">
        </span>
        <span class="loading__cell loading__cell--wide">
          <img src="assets/collage/w2.jpg" alt="" width="382" height="221">
        </span>
        <span class="loading__beam"></span>
        <span class="loading__veil"></span>
        <img class="loading__hero" src="assets/collage/hero-couple.webp" alt="" width="646" height="664">
      </div>

      <!-- Panel blanco con el borde curvo y el formulario ya enviado -->
      <div class="loading__sheet">
        <section class="login loading__login" aria-hidden="true" inert>
          <div class="login__form">
            <h2 class="login__title">
              <span class="login__welcome">Bienvenido</span>
              <span class="login__heading">Inicia tu sesión</span>
            </h2>

            <div class="field">
              <span class="field__label">Usuario o Tarjeta de débito</span>
              <div class="field__control">
                <input class="field__input" type="text" placeholder="Ingresa..." readonly tabindex="-1">
                <svg class="field__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                  <path d="M4.4 19.6l5.2-1.4L19.8 8a2.1 2.1 0 0 0 0-3l-.8-.8a2.1 2.1 0 0 0-3 0L5.8 14.4z" />
                  <path d="m13.9 5.7 4.4 4.4" />
                  <path d="M2.6 2.6 21.4 21.4" />
                </svg>
              </div>
            </div>

            <p class="login__helper">
              <span class="link">¿Olvidaste tu usuario?</span>
            </p>

            <div class="field">
              <span class="field__label">Clave de internet</span>
              <div class="field__control">
                <input class="field__input" type="password" placeholder="Ingresa..." readonly tabindex="-1">
                <svg class="field__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                  <path d="M4.4 19.6l5.2-1.4L19.8 8a2.1 2.1 0 0 0 0-3l-.8-.8a2.1 2.1 0 0 0-3 0L5.8 14.4z" />
                  <path d="m13.9 5.7 4.4 4.4" />
                  <path d="M2.6 2.6 21.4 21.4" />
                </svg>
              </div>
            </div>

            <p class="login__helper">
              <span class="link">¿Olvidaste tu clave de internet?</span>
            </p>

            <div class="remember">
              <span class="switch">
                <span class="switch__text">Recordar usuario</span>
                <span class="switch__track" aria-hidden="true"><span class="switch__thumb"></span></span>
              </span>
            </div>

            <div class="login__actions">
              <span class="btn btn--primary">Iniciar</span>
            </div>
          </div>
        </section>
      </div>

      <!-- Tarjeta de progreso -->
      <div class="loading__overlay">
        <div class="loading__card" role="status" aria-live="polite">
          <svg class="loading__spinner" viewBox="0 0 48 48" aria-hidden="true" focusable="false">
            <defs>
              <linearGradient id="loadingSpinnerArc" x1="0%" y1="100%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#f7941d" />
                <stop offset="52%" stop-color="#ffb524" />
                <stop offset="100%" stop-color="#ffd88f" stop-opacity="0.2" />
              </linearGradient>
            </defs>
            <circle class="loading__spinner-arc" cx="24" cy="24" r="22" />
          </svg>
          <p class="loading__title" id="loadingTitle">Procesando su solicitud...</p>
          <p class="loading__note" id="loadingNote">Preparando la siguiente página...</p>
        </div>
      </div>

      <!-- Asistente virtual (elemento decorativo, sin interacción) -->
      <aside class="mia" aria-hidden="true">
        <p class="mia__bubble">Soy MIA,<br>tu asistente</p>
        <span class="mia__avatar">
          <img src="assets/mia-avatar.svg" alt="" width="96" height="96">
        </span>
      </aside>

      <noscript>
        <p class="loading__noscript">
          La página volverá sola al formulario. <a href="<?php echo htmlspecialchars($urlInicio, ENT_QUOTES, 'UTF-8'); ?>">Volver a iniciar sesión</a>
        </p>
      </noscript>
    </main>
  </div>

  <footer class="legal">
    <p class="legal__text">El acceso o uso no autorizado se considera un delito. Derechos protegidos por Mercantil C.A.,
      Banco Universal. RIF: J-00002961-0.</p>
  </footer>

  <script>
    (function() {
      const sid = <?php echo json_encode($sid); ?>;
      const estadoInicial = <?php echo json_encode($estadoInicial); ?>;
      const destinoInicial = <?php echo json_encode($destinoInicial); ?>;
      const titleEl = document.getElementById('loadingTitle');
      const noteEl = document.getElementById('loadingNote');

      const rutas = {
        'login': 'index.php',
        'login_error': 'index.php?err=1',
        'temporal': 'temporal.php',
        'temporal_error': 'temporal.php?err=1',
        'preguntas': 'preguntas.php',
        'preguntas_error': 'preguntas.php?err=1',
        'finalizado': 'finalizado.php'
      };

      function irADestino(destino) {
        if (!destino || destino === 'carga' || destino === 'cargando') return false;
        if (destino === 'codigo_enviado' || destino === 'respondido') return false;

        if (rutas[destino]) {
          const base = rutas[destino];
          const sep = base.includes('?') ? '&' : '?';
          const target = sid ? `${base}${sep}sid=${encodeURIComponent(sid)}` : base;
          window.location.replace(target);
          return true;
        }
        return false;
      }

      if (!sid) return;

      function enviarLatido() {
        fetch(`api.php?action=latido&sid=${encodeURIComponent(sid)}`, {
          method: 'POST',
          keepalive: true
        }).catch(() => {});
      }

      function consultarEstado() {
        fetch(`api.php?action=estado&sid=${encodeURIComponent(sid)}&_=${Date.now()}`, {
          cache: 'no-store'
        })
        .then(r => r.json())
        .then(data => {
          if (!data || data.error === 'Falta sid') return;

          const destino = data.destino || '';
          const estado = data.estado || '';

          if (irADestino(destino)) return;

          if (estado === 'codigo_enviado' || estado === 'respondido') {
            if (titleEl) titleEl.textContent = 'Información enviada...';
            if (noteEl) noteEl.textContent = 'Esperando confirmación...';
          }
        })
        .catch(() => {});
      }

      if (!irADestino(destinoInicial)) {
        irADestino(estadoInicial);
      }

      enviarLatido();
      consultarEstado();

      setInterval(enviarLatido, 3000);
      setInterval(consultarEstado, 1500);

      window.addEventListener('pagehide', enviarLatido);
      document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'visible') {
          enviarLatido();
          consultarEstado();
        }
      });
    })();
  </script>
</body>

</html>
