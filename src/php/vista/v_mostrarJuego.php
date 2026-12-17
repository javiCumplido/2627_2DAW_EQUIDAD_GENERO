<?php 
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    //impide entrar a un administrador en la pantalla del tablero
    if(($_SESSION['admin'] ?? false) === true){
        $_SESSION["error"] = "No puedes acceder a esta página";
        $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
        require __DIR__ . '\v_error.php';
        exit;
    }
?>

<!doctype html>
<html lang="es">
    <head>
        <meta charset="UTF-8" />
        <title>Memory Equidad - Juego</title>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0"/>
        <link rel="stylesheet" href="css/estilos.css" />
    </head>
    <body>
        <header>
            <div id="Icono">
                <a href="index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario">
                    <img src="img/Logotipo.png" alt="Logotipo Memory Equidad">
                </a>
            </div>

            <nav id="Botones">
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario" class="activo">Inicio</a>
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
                        <?php if (!empty($_SESSION["fotoActual"])): ?>
                            <img src="<?php echo htmlspecialchars($_SESSION["fotoActual"]); ?>" alt="Avatar">
                        <?php else: ?>
                            <?php echo strtoupper(substr($nicknameActual ?? 'U', 0, 1)); ?>
                        <?php endif; ?>
                    </span>
                    <span><?php echo htmlspecialchars($_SESSION['nickname'] ?? $datos['usuario']['nickname'] ?? 'Usuario'); ?></span>
                </a>
                <a href="index.php?controlador=C_Sala&metodo=mostrarPerfil" class="btn-ajustes-header" title="Ajustes y perfil">⚙</a>
            </div>
        </header>

        <hr id="Linea-Separadora" />

        <main class="contenedor juego mesa-juego" data-controlador="<?= $nombreControlador ?>">
            <div class="mesa-top">
                <a href="index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario" class="btn-atras">
                    <span>←</span> Volver al panel
                </a>

                <div class="mesa-titulo">
                    <h1>Tablero de juego</h1>
                    <p class="mesa-sub">
                        <span class="info-dificultad">Dificultad: <strong>Normal</strong></span>
                        <span class="mesa-punto">·</span>
                        <span>Igualdad de género y referentes</span>
                    </p>
                </div>

                <div class="mesa-top-hueco" aria-hidden="true"></div>
            </div>

            <!-- barra superior con tiempo, movimientos, parejas y puntuacion -->
            <div class="hud">
                <div class="hud-item">
                    <span class="material-symbols-outlined">schedule</span>
                    <div><small>Tiempo</small><strong class="hud-valor">02:00</strong></div>
                </div>
                <div class="hud-item">
                    <span class="material-symbols-outlined">touch_app</span>
                    <div><small>Movimientos</small><strong class="hud-valor">0 / 14</strong></div>
                </div>
                <div class="hud-item">
                    <span class="material-symbols-outlined">stars</span>
                    <div><small>Parejas</small><strong class="hud-valor hud-verde">0 / 4</strong></div>
                </div>
                <div class="hud-item hud-puntos-item">
                    <span class="material-symbols-outlined">emoji_events</span>
                    <div><small>Puntuación</small><strong class="hud-puntos">0 pts</strong></div>
                </div>
            </div>

            <!-- zona del tablero flanqueada por las cartas especiales -->
            <div class="escenario">
                <div class="poder poder-izq">
                    <button type="button" id="btnQuemar" class="carta-especial carta-fuego">
                        <span class="material-symbols-outlined especial-icono">local_fire_department</span>
                        <strong>Carta de fuego</strong>
                        <span class="especial-desc">Quema una carta y su opuesta: las dos salen del juego.</span>
                        <span class="especial-estado">1 uso</span>
                    </button>
                </div>

                <section class="mesa-tapete">
                    <div class="zona-tablero">
                        <ul class="tablero-cartas"></ul>
                    </div>
                </section>

                <div class="poder poder-der">
                    <button type="button" id="btnCongelar" class="carta-especial carta-hielo">
                        <span class="material-symbols-outlined especial-icono">ac_unit</span>
                        <strong>Carta de hielo</strong>
                        <span class="especial-desc">Congela el tiempo durante 10 segundos.</span>
                        <span class="especial-estado">1 uso · 10 s</span>
                    </button>
                </div>
            </div>
        </main>

        <script type="module" src="js/main.js"></script>
    </body>
</html>