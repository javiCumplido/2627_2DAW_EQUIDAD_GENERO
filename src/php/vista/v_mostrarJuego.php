<!doctype html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <title>Memory Equidad - Juego</title>
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0"
    />
    <link rel="stylesheet" href="css/estilos.css" />
  </head>
  <body>
    <header>
      <div id="Icono">
          <a href="index.php?controlador=C_Usuario&metodo=mostrarHome">
              <img src="img/Logotipo.png" alt="Logotipo Memory Equidad">
          </a>
      </div>
 
      <nav id="Botones">
          <div class="btn">
              <a href="index.php?controlador=C_Usuario&metodo=mostrarHome" class="activo">Inicio</a>
          </div>
          <div class="btn">
              <a href="index.php?controlador=C_Usuario&metodo=mostrarEstadisticas">Estadísticas</a>
          </div>
          <div class="btn">
              <a href="index.php?controlador=C_Usuario&metodo=mostrarSobreNosotros">Sobre nosotros</a>
          </div>
      </nav>
 
        <div class="acciones-auth">
            <a href="index.php?controlador=C_Sala&metodo=mostrarPerfil" id="Perfil" class="enlace-perfil-header">
                <span class="avatar-mini">
                    <?php echo strtoupper(substr(htmlspecialchars($_SESSION['nickname'] ?? $datos['usuario']['nickname'] ?? 'U'), 0, 1)); ?>
                </span>
                <span><?php echo htmlspecialchars($_SESSION['nickname'] ?? $datos['usuario']['nickname'] ?? 'Usuario'); ?></span>
            </a>
            <a href="index.php?controlador=C_Sala&metodo=mostrarPerfil" class="btn-ajustes-header" title="Ajustes y perfil">⚙</a>
        </div>
    </header>
 
    <hr id="Linea-Separadora" />
 
    <main class="contenedor juego" data-controlador="<?= $nombreControlador ?>">
      <!-- Barra superior de navegación y etiquetas -->
      <div class="cabecera-seccion">
        <div>
          <p class="migas">MODO DE JUEGO · PARTIDA ACTIVA</p>
          <h1>Tablero de juego</h1>
          <p class="subtitulo-formulario" style="margin-bottom: 0;">
            Encuentra las parejas de conceptos, símbolos y referentes históricos
            de la igualdad de género antes de agotar tus movimientos.
          </p>
        </div>
 
        <a href="index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario" class="btn-atras">
          <span>←</span> Volver al panel
        </a>
      </div>
 
      <!-- Estructura principal en 2 columnas (Tablero + Panel Lateral) -->
      <div class="perfil-cuerpo">
        <!-- Columna izquierda: Marcadores y Tablero -->
        <section class="perfil-col-principal">
          <!-- Marcadores con el estilo de tus expositores de datos -->
          <div class="expositor-datos">
            <div class="expositor-numero">
              <span>
                <span class="material-symbols-outlined" style="font-size: 16px; vertical-align: middle;">schedule</span>
                Tiempo
              </span>
              <strong>02:15</strong>
            </div>
 
            <div class="expositor-numero">
              <span>
                <span class="material-symbols-outlined" style="font-size: 16px; vertical-align: middle;">touch_app</span>
                Movimientos
              </span>
              <strong>8 / 20</strong>
            </div>
 
            <div class="expositor-numero">
              <span>
                <span class="material-symbols-outlined" style="font-size: 16px; vertical-align: middle;">stars</span>
                Parejas
              </span>
              <strong style="color: rgb(25, 195, 125);">3 / 6</strong>
            </div>
          </div>
 
          <!-- Tarjeta del tablero -->
          <div class="tarjeta-formulario" style="max-width: 100%;">
            <div class="fila-info-cuenta" style="padding-top: 0; margin-bottom: 20px;">
              <span>Dificultad: <strong>Normal</strong></span>
              <span>Categoría: <strong>Igualdad de Género &amp; Referentes</strong></span>
            </div>
 
            <!-- Lista donde main.js inyectará las cartas -->
            <!-- La zona contiene el tablero y el mazo desde el que se reparten las cartas -->
            <div class="zona-tablero">
              <ul class="tablero-cartas">
                <!-- Cartas de tablero -->
              </ul>
            </div>
 
            <div class="botones-formulario">
              <button type="button" class="btn-jugar" style="border: none; cursor: pointer; padding: 12px 24px; font-size: 15px;">
                <span class="material-symbols-outlined">refresh</span>
                <span>Reiniciar partida</span>
              </button>
              <button type="button" class="btn-como-jugar" style="cursor: pointer; padding: 12px 24px; font-size: 15px;">
                <span class="material-symbols-outlined">pause</span>
                <span>Pausar</span>
              </button>
            </div>
          </div>
        </section>
 
        <!-- Columna derecha: Cartas misteriosas y Puntuación -->
        <aside class="perfil-col-lateral">
          <div class="bloque-perfil">
            <div class="perfil-puntos-box" style="text-align: center; margin-bottom: 20px;">
              <span class="etiqueta-puntos">PUNTUACIÓN ACTUAL</span>
              <span class="valor-puntos">450 pts</span>
            </div>
 
            <h2 class="titulo-grupos" style="font-size: 15px; justify-content: flex-start; gap: 8px;">
              <span class="material-symbols-outlined" style="color: rgb(148, 108, 245);">auto_awesome</span>
              <span>CARTAS EXTRA MISTERIOSAS</span>
            </h2>
 
            <p class="subtitulo-formulario" style="font-size: 13px; margin-bottom: 16px;">
              Desbloquea cartas especiales al alcanzar metas o tiempo límite
              (Desbloqueo en <strong>00:45</strong>)
            </p>
 
            <ul class="lista-jugadores" style="max-height: none;">
              <li class="item-jugador item-esperando" style="flex-direction: column; gap: 6px; padding: 18px; text-align: center;">
                <span class="material-symbols-outlined" style="color: rgb(148, 108, 245);">lock</span>
                <strong style="color: white; font-style: normal;">Bloqueada</strong>
                <span style="font-size: 12px;">Próximo logro</span>
              </li>
 
              <li class="item-jugador item-esperando" style="flex-direction: column; gap: 6px; padding: 18px; text-align: center;">
                <span class="material-symbols-outlined" style="color: rgb(148, 108, 245);">lock</span>
                <strong style="color: white; font-style: normal;">Bloqueada</strong>
                <span style="font-size: 12px;">Desbloqueo en 00:45</span>
              </li>
            </ul>
          </div>
        </aside>
      </div>
    </main>
 
    <script type="module" src="js/main.js"></script>
  </body>
</html>
 