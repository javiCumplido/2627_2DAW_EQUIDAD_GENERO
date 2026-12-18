<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $logueado = !empty($_SESSION['nickname']);

    // bloquea el acceso a administradores
    if (($_SESSION['admin'] ?? false) === true) {
        $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario";
        require __DIR__ . '/v_accesoDenegado.php';
        exit;
    }

    // usa los datos de la bd o los de ejemplo si esta vacio
    $partidas = !empty($datos['partidas']) ?$datos['partidas'] : [
        ['fecha' => '09/12/26', 'hora' => '17:00', 'puntaje' => 4000, 'esGrupo' => false, 'nombreGrupo' => '-', 'tiempo' => '1 m'],
        ['fecha' => '07/12/26', 'hora' => '16:00', 'puntaje' => 3000, 'esGrupo' => false, 'nombreGrupo' => '-', 'tiempo' => '1 m'],
        ['fecha' => '05/12/26', 'hora' => '15:00', 'puntaje' => 2500, 'esGrupo' => true,  'nombreGrupo' => 'LOS FOREING', 'tiempo' => '1 m'],
        ['fecha' => '04/12/26', 'hora' => '14:00', 'puntaje' => 1500, 'esGrupo' => false, 'nombreGrupo' => '-', 'tiempo' => '1 m'],
    ];

    // ordena de mayor a menor puntaje
    usort($partidas, fn($a,$b) => (int)$b['puntaje'] <=> (int)$a['puntaje']);
    $top3 = array_slice($partidas, 0, 3);

?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Memory Equidad - Estadísticas</title>
        <link rel="stylesheet" href="css/estilos.css">
        <link rel="icon" href="img/icono.png" type="image/png">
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
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarSobreNosotros">Sobre nosotros</a>
                </div>
            </nav>

            <!-- muestra perfil si hay sesion o botones de login/registro si es invitado -->
            <?php if ($logueado): ?>
                <div class="acciones-auth">
                    <a href="index.php?controlador=C_Usuario&metodo=configurarPerfil" id="Perfil" class="enlace-perfil-header">
                        <span class="avatar-mini">
                            <?php if (!empty($_SESSION["fotoActual"])): ?>
                                <img src="<?php echo htmlspecialchars($_SESSION["fotoActual"]); ?>" alt="Avatar">
                            <?php else: ?>
                                <?php echo strtoupper(substr($_SESSION['nickname'], 0, 1)); ?>
                            <?php endif; ?>
                        </span>
                        <span><?php echo htmlspecialchars($_SESSION['nickname']); ?></span>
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

            <!-- podio 2º, 1º y 3º en orden visual -->
            <section class="podio-simple">
                <?php
                    $ordenPodio = [1, 0, 2]; // 2º a la izquierda, 1º en el centro, 3º a la derecha
                    foreach ($ordenPodio as $i):
                        if (!isset($top3[$i])) continue;
                        $p = $top3[$i];
                        $pos = $i + 1;
                        $nombre = !empty($p['esGrupo']) && !empty($p['nombreGrupo']) && $p['nombreGrupo'] !== '-'
                            ? $p['nombreGrupo']
                            : 'Individual';
                ?>
                    <div class="podio-item podio-<?php echo $pos; ?>">
                        <?php if ($pos === 1): ?>
                            <span class="corona-top1" title="Número 1">👑</span>
                        <?php endif; ?>
                        <span class="podio-puesto"><?php echo $pos; ?>º</span>
                        <strong class="podio-puntos"><?php echo (int)$p['puntaje']; ?> pts</strong>
                        <span class="podio-nombre"><?php echo htmlspecialchars($nombre); ?></span>
                    </div>
                <?php endforeach; ?>
            </section>

            <!-- tabla original -->
            <div class="tarjeta-tabla tarjeta-ranking-tabla">
                <table class="tabla-datos tabla-estadisticas">
                    <thead>
                        <tr>
                            <th>POS</th>
                            <th>FECHA Y HORA</th>
                            <th>PUNTAJE</th>
                            <th>GRUPO</th>
                            <th>NOMBRE GRUPO</th>
                            <th class="col-tiempo">TIEMPO</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($partidas as $i =>$partida):
                            $pos =$i + 1;
                        ?>
                            <tr class="<?php echo $pos === 1 ? 'fila-primero' : ''; ?>">
                                <td><strong><?php echo $pos === 1 ? '1º 👑' : $pos . 'º'; ?></strong></td>
                                <td>
                                    <?php echo htmlspecialchars($partida['fecha']); ?>
                                    <span class="texto-secundario-tabla"> · <?php echo htmlspecialchars($partida['hora']); ?></span>
                                </td>
                                <td><?php echo (int)$partida['puntaje']; ?> pts</td>
                                <td>
                                    <?php if (!empty($partida['esGrupo'])): ?>
                                        <span class="badge-grupo-si">SÍ</span>
                                    <?php else: ?>
                                        <span class="badge-grupo-no">NO</span>
                                    <?php endif; ?>
                                </td>
                                <td class="nombre-grupo-tabla"><?php echo !empty($partida['nombreGrupo']) ? htmlspecialchars($partida['nombreGrupo']) : '-'; ?></td>
                                <td class="col-tiempo"><?php echo htmlspecialchars($partida['tiempo']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>

        <script>
            document.addEventListener("DOMContentLoaded", () => {
                const canvas = document.getElementById("confetti-canvas");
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