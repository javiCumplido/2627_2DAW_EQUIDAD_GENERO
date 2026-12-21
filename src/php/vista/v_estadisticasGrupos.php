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

?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Memory Equidad - Estadísticas de grupo</title>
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
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarEstadisticas">Estadísticas</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Estadisticas&amp;metodo=mostrarEstadisticasGrupos" class="activo">Grupos</a>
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
                    <p class="migas">RANKING POR SALAS</p>
                    <h1>Estadísticas de grupos</h1>
                </div>
            </div>

            <?php if (empty($datos['salas'])) : ?>
                <div class="tarjeta-tabla">
                    <p class="descripcion-tabla" class="texto-centrado">Todavía no has jugado en ninguna sala. Únete con un código desde el panel.</p>
                </div>
            <?php else : ?>
                <!-- resumen del jugador: solo con sesion iniciada -->
                <?php if ($datos['estaLogueado']) : ?>
                <section class="tarjetas-resumen">
                    <div class="tarjeta-resumen">
                        <span class="resumen-numero"><?php echo (int) $datos['resumen']['salas']; ?></span>
                        <span class="resumen-texto">Salas jugadas</span>
                    </div>
                    <div class="tarjeta-resumen">
                        <span class="resumen-numero"><?php echo (int) $datos['resumen']['partidas']; ?></span>
                        <span class="resumen-texto">Partidas jugadas</span>
                    </div>
                    <div class="tarjeta-resumen">
                        <span class="resumen-numero"><?php echo (int) $datos['resumen']['victorias']; ?></span>
                        <span class="resumen-texto">Victorias</span>
                    </div>
                </section>
                <?php endif; ?>

                <!-- filtro de sala -->                <form action="index.php?controlador=C_Estadisticas&metodo=mostrarEstadisticasGrupos" method="GET" class="cabecera-seccion filtro-seccion">
                    <input type="hidden" name="controlador" value="C_Estadisticas">
                    <input type="hidden" name="metodo" value="mostrarEstadisticasGrupos">
                    <div>
                        <label for="idSala"><strong>Sala:</strong></label>
                        <select name="idSala" id="idSala" onchange="this.form.submit()">
                            <?php $partidaActual = null; ?>
                            <?php foreach ($datos['salas'] as $sala) : ?>
                                <?php if ($sala['nombrePartida'] !== $partidaActual) : ?>
                                    <?php if ($partidaActual !== null) : ?></optgroup><?php endif; ?>
                                    <optgroup label="<?php echo htmlspecialchars($sala['nombrePartida']); ?>">
                                    <?php $partidaActual = $sala['nombrePartida']; ?>
                                <?php endif; ?>
                                <option value="<?php echo (int) $sala['id_sala']; ?>"<?php echo (int) $sala['id_sala'] === (int) $datos['salaElegida']['id_sala'] ? ' selected' : ''; ?>>
                                    Sala #<?php echo htmlspecialchars($sala['codigo']); ?> · <?php echo (int) $sala['totalTerminadas']; ?> terminadas
                                </option>
                            <?php endforeach; ?>
                            <?php if ($partidaActual !== null) : ?></optgroup><?php endif; ?>
                        </select>
                    </div>
                </form>

                <?php
                    $sala = $datos['salaElegida'];
                    $ranking = $datos['ranking'];
                    $top3 = array_slice($ranking, 0, 3);
                ?>

                <!-- podio 2º, 1º y 3º en orden visual -->
                <?php if ($top3) : ?>
                    <?php if (!$ranking) : ?>
                        <p class="mensaje-vacio">Todavía no hay ninguna partida terminada en esta sala.</p>
                    <?php endif; ?>

                    <section class="podio-simple">
                        <?php foreach ([1, 0, 2] as $i) : ?>
                            <?php if (!isset($top3[$i])) continue; ?>
                            <?php
                                $p = $top3[$i];
                                $pos = $i + 1;
                                $soyYo = $datos['estaLogueado'] && (int) $p['id_jugador'] === (int) $_SESSION['id'];
                            ?>
                            <div class="podio-item podio-<?php echo $pos; ?>">
                                <?php if ($pos === 1) : ?>
                                    <span class="corona-top1" title="Número 1">👑</span>
                                <?php endif; ?>
                                <div class="perfil-avatar-cuadrado cfg-avatar cfg-avatar-grande">
                                    <?php if (!empty($p["foto"])) : ?>
                                        <img src="<?php echo htmlspecialchars($p["foto"]); ?>" alt="Avatar">
                                    <?php else : ?>
                                        <?php echo strtoupper(substr($p['nickname'], 0, 1)); ?>
                                    <?php endif; ?>
                                </div>
                                <span class="podio-puesto"><?php echo $pos; ?>º</span>
                                <strong class="podio-puntos"><?php echo (int) $p['puntuacion']; ?> pts</strong>
                                <span class="podio-nombre"><?php echo htmlspecialchars($p['nickname']); ?><?php echo $soyYo ? ' (tú)' : ''; ?></span>
                            </div>
                        <?php endforeach; ?>
                    </section>
                <?php endif; ?>

                <div class="tarjeta-tabla tarjeta-ranking-tabla">
                    <p class="descripcion-tabla">
                        Partida: <strong><?php echo htmlspecialchars($sala['nombrePartida']); ?></strong>
                        &nbsp;|&nbsp; Sala: <strong>#<?php echo htmlspecialchars($sala['codigo']); ?></strong>
                        &nbsp;|&nbsp; <?php echo htmlspecialchars($sala['categoria'] ?? '-'); ?> · <?php echo htmlspecialchars($sala['dificultad'] ?? '-'); ?>
                    </p>
                    <table class="tabla-datos tabla-estadisticas">
                        <thead>
                            <tr>
                                <th>POS</th>
                                <th>AVATAR</th>
                                <th>NOMBRE</th>
                                <th>PUNTUACIÓN</th>
                                <th>TIEMPO RESTANTE</th>
                                <th>FALLOS</th>
                                <th>FECHA</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($ranking) : ?>
                                <?php foreach ($ranking as $i => $p) : ?>
                                    <?php
                                        $pos = $i + 1;
                                        $soyYo = $datos['estaLogueado'] && (int) $p['id_jugador'] === (int) $_SESSION['id'];
                                    ?>
                                    <tr class="<?php echo $pos === 1 ? 'fila-primero' : ''; ?><?php echo $soyYo ? ' fila-propia' : ''; ?>">
                                        <td><strong><?php echo $pos === 1 ? '1º 👑' : $pos . 'º'; ?></strong></td>
                                        <td>
                                            <span class="avatar-mini">
                                                <?php if (!empty($p["foto"])) : ?>
                                                    <img src="<?php echo htmlspecialchars($p["foto"]); ?>" alt="Avatar">
                                                <?php else : ?>
                                                    <?php echo strtoupper(substr($p['nickname'], 0, 1)); ?>
                                                <?php endif; ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($p['nickname']); ?><?php echo $soyYo ? ' <span class="descripcion-tabla">(tú)</span>' : ''; ?></td>
                                        <td><?php echo (int) $p['puntuacion']; ?> pts</td>
                                        <td><?php echo (int) $p['tiempo_restante']; ?> s</td>
                                        <td><?php echo (int) $p['fallos']; ?></td>
                                        <td><?php echo htmlspecialchars(substr($p['fecha_hora'], 0, 16)); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="7" class="mensaje-vacio">Ningún jugador ha terminado todavía esta sala.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- mejor resultado de cada grupo -->
                <div class="cabecera-seccion">
                    <div>
                        <p class="migas">MEJOR RESULTADO DE CADA GRUPO</p>
                        <h2>Mejor de cada sala</h2>
                        <p class="descripcion-tabla">Las salas que juegan la misma partida se muestran juntas para comparar los grupos.</p>
                    </div>
                </div>

                <div class="tarjeta-tabla tarjeta-ranking-tabla">
                    <table class="tabla-datos tabla-estadisticas">
                        <thead>
                            <tr>
                                <th>PARTIDA</th>
                                <th>SALA</th>
                                <th>AVATAR</th>
                                <th>MEJOR JUGADOR</th>
                                <th>PUNTUACIÓN</th>
                                <th>TIEMPO RESTANTE</th>
                                <th>FALLOS</th>
                                <th>TERMINADAS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($datos['mejores']) : ?>
                                <?php $partidaActual = null; ?>
                                <?php foreach ($datos['mejores'] as $fila) : ?>
                                    <?php $esPrimeraDePartida = $fila['nombrePartida'] !== $partidaActual; ?>
                                    <?php if ($esPrimeraDePartida) : $partidaActual = $fila['nombrePartida']; endif; ?>
                                    <tr class="<?php echo $esPrimeraDePartida ? 'inicio-grupo' : ''; ?>">
                                        <td><?php echo $esPrimeraDePartida ? htmlspecialchars($fila['nombrePartida']) : ''; ?></td>
                                        <td>Sala #<?php echo htmlspecialchars($fila['codigo']); ?></td>
                                        <td>
                                            <span class="avatar-mini">
                                                <?php if (!empty($fila["fotoMejor"])) : ?>
                                                    <img src="<?php echo htmlspecialchars($fila["fotoMejor"]); ?>" alt="Avatar">
                                                <?php else : ?>
                                                    <?php echo strtoupper(substr($fila['mejorJugador'], 0, 1)); ?>
                                                <?php endif; ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($fila['mejorJugador']); ?></td>
                                        <td><?php echo (int) $fila['puntuacion']; ?> pts</td>
                                        <td><?php echo (int) $fila['tiempo_restante']; ?> s</td>
                                        <td><?php echo (int) $fila['fallos']; ?></td>
                                        <td><?php echo (int) $fila['totalTerminadas']; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="8" class="mensaje-vacio">Ningún jugador ha terminado todavía una partida de estas salas.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </main>    </body>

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