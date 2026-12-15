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
      <!-- Cabecera de la partida -->
      <div class="juego-cabecera">
        <div>
          <p class="migas">MODO DE JUEGO · PARTIDA ACTIVA</p>
          <h1>Tablero de juego</h1>
          <p class="juego-subtitulo">
            Encuentra las parejas de conceptos, símbolos y referentes históricos
            de la igualdad de género antes de agotar tus movimientos.
          </p>
        </div>
        <a href="index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario" class="btn-atras">
          <span>←</span> Volver al panel
        </a>
      </div>
 
      <!-- Marcadores -->
      <section class="juego-hud">
        <div class="hud-item">
          <span class="material-symbols-outlined">schedule</span>
          <div><small>Tiempo</small><strong class="hud-valor">02:15</strong></div>
        </div>
        <div class="hud-item">
          <span class="material-symbols-outlined">touch_app</span>
          <div><small>Movimientos</small><strong class="hud-valor">8 / 20</strong></div>
        </div>
        <div class="hud-item hud-verde">
          <span class="material-symbols-outlined">favorite</span>
          <div><small>Parejas</small><strong class="hud-valor">3 / 6</strong></div>
        </div>
        <div class="hud-item hud-puntos">
          <span class="material-symbols-outlined">stars</span>
          <div><small>Puntuación</small><strong id="puntosJuego">450 pts</strong></div>
        </div>
      </section>
 
      <div class="juego-info">
        <span class="info-dificultad">Dificultad: <strong>Normal</strong></span>
        <span>Categoría: <strong>Igualdad de Género &amp; Referentes</strong></span>
      </div>
 
      <!-- Mesa de juego: aquí se reparten y juegan las cartas -->
      <section class="mesa">
        <div class="zona-tablero">
          <ul class="tablero-cartas">
            <!-- Cartas de tablero -->
          </ul>
        </div>
      </section>
 
      <div class="juego-acciones">
        <button type="button" id="btnReiniciar" class="btn-jugar">
          <span class="material-symbols-outlined">refresh</span>
          <span>Reiniciar partida</span>
        </button>
        <button type="button" id="btnPausar" class="btn-como-jugar">
          <span class="material-symbols-outlined">pause</span>
          <span>Pausar</span>
        </button>
      </div>
 
      <!-- Cartas extra misteriosas -->
      <section class="juego-extras">
        <h2><span class="material-symbols-outlined">auto_awesome</span> Cartas extra misteriosas</h2>
        <p>Desbloquea cartas especiales al alcanzar metas o tiempo límite (desbloqueo en <strong>00:45</strong>).</p>
        <div class="extras-lista">
          <div class="extra-carta">
            <span class="material-symbols-outlined">lock</span>
            <strong>Bloqueada</strong>
            <small>Próximo logro</small>
          </div>
          <div class="extra-carta">
            <span class="material-symbols-outlined">lock</span>
            <strong>Bloqueada</strong>
            <small>Desbloqueo en 00:45</small>
          </div>
        </div>
      </section>
    </main>
 
    <script type="module" src="js/main.js"></script>
  </body>
</html>
 