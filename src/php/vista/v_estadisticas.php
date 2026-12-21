<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $logueado = !empty($_SESSION['nickname']);

    if (($_SESSION['admin'] ?? false) === true) {
        $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario";
        require __DIR__ . '/v_accesoDenegado.php';
        exit;
    }

    // el controlador entrega el ranking y el resumen del jugador; aqui solo hace falta el ranking
    $resumenJugador = $datos['resumen'] ?? null;
    $datos = $datos['ranking'] ?? $datos;
    $top3 = array_slice($datos, 0, 3);
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Memory Equidad - Estadísticas</title>
        <link rel="stylesheet" href="css/base.css">
        <link rel="stylesheet" href="css/portada.css">
        <link rel="stylesheet" href="css/salas.css"><link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <canvas id="confetti-canvas"></canvas>

        <header>
            <div id="Icono">
                <a href="index.php?controlador=C_Usuario&metodo=<?php echo $logueado ? 'mostrarHomeUsuario' : 'mostrarHome'; ?>">
                    <img src="img/Logotipo.png" alt="Logotipo Memory Equidad">
                </a>
            </div>

            <nav id="Botones">
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=<?php echo $logueado ? 'mostrarHomeUsuario' : 'mostrarHome'; ?>">Inicio</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarEstadisticas" class="activo">Estadísticas</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Estadisticas&amp;metodo=mostrarEstadisticasGrupos">Grupos</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarSobreNosotros">Sobre nosotros</a>
                </div>
            </nav>

            <?php if ($logueado): ?>
                <?php $inicialHeader = strtoupper(function_exists('mb_substr') ? mb_substr($_SESSION['nickname'], 0, 1, 'UTF-8') : substr($_SESSION['nickname'], 0, 1)); ?>
                <div class="acciones-auth">
                    <a href="index.php?controlador=C_Usuario&metodo=configurarPerfil" id="Perfil" class="enlace-perfil-header">
                        <span class="avatar-mini">
                            <?php if (!empty($_SESSION["fotoActual"])): ?>
                                <img src="<?php echo htmlspecialchars($_SESSION["fotoActual"], ENT_QUOTES, 'UTF-8'); ?>" alt="Avatar">
                            <?php else: ?>
                                <?php echo htmlspecialchars($inicialHeader, ENT_QUOTES, 'UTF-8'); ?>
                            <?php endif; ?>
                        </span>
                        <span><?php echo htmlspecialchars($_SESSION['nickname'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </a>
                    <a href="index.php?controlador=C_Usuario&metodo=cerrarSesion" class="btn-auth-login">➜]</a>
                </div>
            <?php else: ?>
                <div class="acciones-auth">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarInicioSesionJugador" class="btn-auth-login">Iniciar sesión</a>
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarRegistrarJugador" class="btn-auth-registro">Registrarse</a>
                </div>
            <?php endif; ?>
        </header>

        <hr id="Linea-Separadora">

        <main class="contenedor contenedor-stats-simple ranking-contenido">
            <div class="cabecera-seccion">
                <div>
                    <p class="migas">RANKING</p>
                    <h1>Estadísticas de Partidas</h1>
                </div>
            </div>

            <?php $resumen = $logueado ? $resumenJugador : null; ?>
            <?php if ($resumen) : ?>
            <!-- resumen del jugador conectado -->
            <section class="estadisticas-resumen">
                <div class="tarjeta-resumen">
                    <span class="resumen-numero"><?php echo $resumen['puesto'] > 0 ? $resumen['puesto'] . 'º' : '-'; ?></span>
                    <span class="resumen-texto">Tu puesto (de <?php echo (int) $resumen['totalJugadores']; ?>)</span>
                </div>
                <div class="tarjeta-resumen">
                    <span class="resumen-numero"><?php echo (int) $resumen['puntos']; ?> pts</span>
                    <span class="resumen-texto">Tus puntos</span>
                </div>
                <div class="tarjeta-resumen">
                    <span class="resumen-numero"><?php echo (int) $resumen['salas']; ?></span>
                    <span class="resumen-texto">Salas jugadas</span>
                </div>
                <div class="tarjeta-resumen">
                    <span class="resumen-numero"><?php echo (int) $resumen['victorias']; ?></span>
                    <span class="resumen-texto">Victorias</span>
                </div>
            </section>
            <?php endif; ?>

            <section class="podio-simple">
                <?php
                    $ordenPodio = [1, 0, 2];
                    foreach ($ordenPodio as $i):
                        if (!isset($top3[$i])) continue;
                        $p = $top3[$i];
                        $pos = $i + 1;
                        $nombre = $p['nickname'];
                        $inicialP = strtoupper(function_exists('mb_substr') ? mb_substr($nombre, 0, 1, 'UTF-8') : substr($nombre, 0, 1));
                ?>
                    <div class="podio-item podio-<?php echo $pos; ?>">
                        <?php if ($pos === 1): ?>
                            <span class="corona-top1" title="Número 1">👑</span>
                        <?php endif; ?>
                        <div class="perfil-avatar-cuadrado cfg-avatar cfg-avatar-grande">
                            <?php if (!empty($p["foto"])): ?>
                                <img src="<?php echo htmlspecialchars($p["foto"], ENT_QUOTES, 'UTF-8'); ?>" alt="Avatar">
                            <?php else: ?>
                                <?php echo htmlspecialchars($inicialP, ENT_QUOTES, 'UTF-8'); ?>
                            <?php endif; ?>
                        </div>
                        <span class="podio-puesto"><?php echo $pos; ?>º</span>
                        <strong class="podio-puntos"><?php echo (int)$p['puntuacion_total']; ?> pts</strong>
                        <span class="podio-nombre"><?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                <?php endforeach; ?>
            </section>

            <div class="tarjeta-tabla tarjeta-ranking-tabla">
                <table class="tabla-datos tabla-estadisticas">
                    <thead>
                        <tr>
                            <th>POS</th>
                            <th>AVATAR</th>
                            <th>NOMBRE</th>
                            <th>PUNTUACIÓN TOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($datos as $i => $dato):
                            $pos = $i + 1;
                            $inicialD = strtoupper(function_exists('mb_substr') ? mb_substr($dato['nickname'], 0, 1, 'UTF-8') : substr($dato['nickname'], 0, 1));
                        ?>
                            <?php $soyYo = $logueado && (int) $dato['id_jugador'] === (int) ($_SESSION['id'] ?? 0); ?>
                            <tr class="<?php echo $pos === 1 ? 'fila-primero' : ''; ?><?php echo $soyYo ? ' fila-propia' : ''; ?>">
                                <td><strong><?php echo $pos === 1 ? '1º 👑' : $pos . 'º'; ?></strong></td>
                                <td>
                                    <span class="avatar-mini">
                                        <?php if (!empty($dato["foto"])): ?>
                                            <img src="<?php echo htmlspecialchars($dato["foto"], ENT_QUOTES, 'UTF-8'); ?>" alt="Avatar">
                                        <?php else: ?>
                                            <?php echo htmlspecialchars($inicialD, ENT_QUOTES, 'UTF-8'); ?>
                                        <?php endif; ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($dato['nickname'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo (int)$dato['puntuacion_total']; ?> pts</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>

        <script>
            document.addEventListener("DOMContentLoaded", () => {
                const canvas = document.getElementById("confetti-canvas");
                if (!canvas) return;
                const ctx = canvas.getContext("2d");
                canvas.width = window.innerWidth;
                canvas.height = window.innerHeight;

                const colores = ["#ffd700", "#865ff0", "#19c37d", "#ffffff"];
                const trozos = Array.from({ length: 40 }, () => ({
                    x: Math.random() * canvas.width,
                    y: Math.random() * -canvas.height,
                    r: Math.random() * 4 + 3,
                    v: Math.random() * 2 + 1.5,
                    c: colores[Math.floor(Math.random() * colores.length)]
                }));

                let frames = 0;
                function animar() {
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                    ctx.globalAlpha = Math.max(0, 1 - frames / 200);
                    trozos.forEach((t) => {
                        t.y += t.v;
                        ctx.fillStyle = t.c;
                        ctx.beginPath();
                        ctx.arc(t.x, t.y, t.r, 0, Math.PI * 2);
                        ctx.fill();
                    });
                    frames++;
                    if (frames < 200) {
                        requestAnimationFrame(animar);
                    } else {
                        ctx.clearRect(0, 0, canvas.width, canvas.height);
                    }
                }
                animar();
            });
        </script>
    </body>
</html>