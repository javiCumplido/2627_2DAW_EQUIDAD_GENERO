<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $logueado = !empty($_SESSION['nickname']);

    if(($_SESSION['admin'] ?? false) === true){
        $_SESSION["error"] = "No puedes acceder a esta página";
        $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
        require __DIR__ . '\v_error.php';
        exit;
    }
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
        <header>
            <!-- Icono -->
            <div id="Icono">
                <a href="index.php?controlador=C_Usuario&metodo=<?php echo $logueado ? 'mostrarHomeUsuario' : 'mostrarHome'; ?>">
                    <img src="img/Logotipo.png" alt="Logotipo Memory Equidad">
                </a>
            </div>

            <!-- Botones -->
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

            <!-- Perfil si hay sesión o botones de acceso si es invitado -->
            <?php if ($logueado): ?>
                <div class="acciones-auth">
                    <a href="index.php?controlador=C_Usuario&metodo=configurarPerfil" id="Perfil" class="enlace-perfil-header">
                        <span class="avatar-mini">
                        <?php if (!empty($_SESSION["fotoActual"])): ?>
                            <img src="<?php echo htmlspecialchars($_SESSION["fotoActual"]); ?>" alt="Avatar">
                        <?php else: ?>
                            <?php echo strtoupper(substr($nicknameActual, 0, 1)); ?>
                        <?php endif; ?>
                    </span>
                        <span><?php echo htmlspecialchars($_SESSION['nickname']); ?></span>
                    </a>
                    <a href="index.php?controlador=C_Usuario&metodo=cerrarSesion" class="btn-auth-login">Cerrar sesión</a>
                </div>
            <?php else: ?>
                <div class="acciones-auth">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarInicioSesionJugador" class="btn-auth-login">Iniciar sesión</a>
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarRegistrarJugador" class="btn-auth-registro">Registrarse</a>
                </div>
            <?php endif; ?>
        </header>

        <hr id="Linea-Separadora">

        <main class="contenedor">
            <div class="cabecera-seccion">
                <div>
                    <p class="migas">HISTORIAL Y RENDIMIENTO</p>
                    <h1>Estadísticas de Partidas</h1>
                </div>
                <a href="index.php?controlador=C_Usuario&metodo=<?php echo $logueado ? 'mostrarHomeUsuario' : 'mostrarHome'; ?>" class="btn-volver">← Volver al inicio</a>
            </div>

            <?php // Tarjetas resumen superiores ?>
            <div class="estadisticas-resumen">
                <div class="tarjeta-resumen-stat">
                    <span class="etiqueta-stat">PARTIDAS JUGADAS</span>
                    <strong class="numero-stat"><?php echo !empty($datos['partidas']) ? count($datos['partidas']) : 4; ?></strong>
                </div>
                <div class="tarjeta-resumen-stat">
                    <span class="etiqueta-stat">MEJOR PUNTAJE</span>
                    <strong class="numero-stat stat-morado"><?php echo (int)($datos['mejorPuntaje'] ?? 4000); ?> pts</strong>
                </div>
                <div class="tarjeta-resumen-stat">
                    <span class="etiqueta-stat">TIEMPO MEDIO</span>
                    <strong class="numero-stat stat-verde"><?php echo htmlspecialchars($datos['tiempoMedio'] ?? '1m 00s'); ?></strong>
                </div>
            </div>
            <br>
            <br>

            <?php // Tabla elegante usando tu estructura tarjeta-tabla y tabla-datos ?>
            <div class="tarjeta-tabla">
                <table class="tabla-datos tabla-estadisticas">
                    <thead>
                        <tr>
                            <th>FECHA</th>
                            <th>HORA</th>
                            <th>PUNTAJE</th>
                            <th>GRUPO</th>
                            <th>NOMBRE GRUPO</th>
                            <th class="col-tiempo">TIEMPO</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($datos['partidas'])): ?>
                            <?php foreach ($datos['partidas'] as $partida): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($partida['fecha']); ?></td>
                                    <td class="texto-secundario-tabla"><?php echo htmlspecialchars($partida['hora']); ?></td>
                                    <td><span class="badge-puntaje"><?php echo (int)$partida['puntaje']; ?> pts</span></td>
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
                        <?php else: ?>
                            <?php // Filas de ejemplo mientras conectas el modelo ?>
                            <tr>
                                <td>04/12/26</td>
                                <td class="texto-secundario-tabla">14:00</td>
                                <td><span class="badge-puntaje">1500 pts</span></td>
                                <td><span class="badge-grupo-no">NO</span></td>
                                <td class="nombre-grupo-tabla">-</td>
                                <td class="col-tiempo">1 m</td>
                            </tr>
                            <tr>
                                <td>05/12/26</td>
                                <td class="texto-secundario-tabla">15:00</td>
                                <td><span class="badge-puntaje">2500 pts</span></td>
                                <td><span class="badge-grupo-si">SÍ</span></td>
                                <td class="nombre-grupo-tabla">LOS FOREING</td>
                                <td class="col-tiempo">1 m</td>
                            </tr>
                            <tr>
                                <td>07/12/26</td>
                                <td class="texto-secundario-tabla">16:00</td>
                                <td><span class="badge-puntaje">3000 pts</span></td>
                                <td><span class="badge-grupo-no">NO</span></td>
                                <td class="nombre-grupo-tabla">-</td>
                                <td class="col-tiempo">1 m</td>
                            </tr>
                            <tr>
                                <td>09/12/26</td>
                                <td class="texto-secundario-tabla">17:00</td>
                                <td><span class="badge-puntaje">4000 pts</span></td>
                                <td><span class="badge-grupo-no">NO</span></td>
                                <td class="nombre-grupo-tabla">-</td>
                                <td class="col-tiempo">1 m</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </body>
</html>