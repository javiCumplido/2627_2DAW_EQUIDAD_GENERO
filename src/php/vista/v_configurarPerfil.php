<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $nicknameActual = htmlspecialchars($_SESSION['nickname'] ?? $datos['usuario']['nickname'] ?? 'Jugador');
    $correoActual   = htmlspecialchars($datos['usuario']['correo'] ?? '');
    $fotoActual     = $datos['usuario']['foto'] ?? '';
    $esAdmin        = !empty($datos['usuario']['Admin']);
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Configuración del Perfil - Memory Equidad</title>
        <link rel="stylesheet" href="css/estilos.css">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <header>
            <div id="Icono">
                <a href="index.php?controlador=C_Sala&metodo=mostrarPerfil2">
                    <img src="img/Logotipo.png" alt="Logotipo Memory Equidad">
                </a>
            </div>

            <nav id="Botones">
                <div class="btn">
                    <a href="index.php?controlador=C_Sala&metodo=mostrarPerfil2">Inicio</a>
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
                        <?php echo strtoupper(substr($nicknameActual, 0, 1)); ?>
                    </span>
                    <span><?php echo $nicknameActual; ?></span>
                </a>
                <a href="index.php?controlador=C_Usuario&metodo=cerrarSesion" class="btn-auth-login">Cerrar sesión</a>
            </div>
        </header>

        <hr id="Linea-Separadora">

        <main class="contenedor">
            <section class="cfg-wrapper">

                <div class="cfg-header">
                    <div>
                        <p class="migas">CUENTA / AJUSTES</p>
                        <h1>Configurar perfil</h1>
                    </div>
                    <a href="index.php?controlador=C_Sala&metodo=mostrarPerfil" class="btn-volver">← Volver al perfil</a>
                </div>

                <?php if (!empty($datos['mensaje'])): ?>
                    <div class="cfg-alerta <?php echo ($datos['tipoMensaje'] ?? 'exito') === 'error' ? 'error' : 'exito'; ?>">
                        <?php echo htmlspecialchars($datos['mensaje']); ?>
                    </div>
                <?php endif; ?>

                <div class="cfg-cuadrantes">

                    <?php // CUADRANTE 1: Foto de perfil ?>
                    <form action="index.php?controlador=C_Usuario&metodo=actualizarFotoPerfil" method="POST" enctype="multipart/form-data" class="cfg-cuadrante">
                        <div class="cfg-cuadrante-top">
                            <h2>1. Foto de perfil</h2>
                            <span>PNG, JPG o WEBP</span>
                        </div>

                        <div class="cfg-avatar-box">
                            <div class="perfil-avatar-cuadrado cfg-avatar">
                                <?php if (!empty($fotoActual)): ?>
                                    <img src="<?php echo htmlspecialchars($fotoActual); ?>" alt="Avatar">
                                <?php else: ?>
                                    <?php echo strtoupper(substr($nicknameActual, 0, 1)); ?>
                                <?php endif; ?>
                            </div>

                            <div class="cfg-avatar-acciones">
                                <label for="fotoPerfil" class="cfg-btn-archivo">Elegir imagen</label>
                                <input type="file" id="fotoPerfil" name="fotoPerfil" accept="image/png, image/jpeg, image/webp" hidden>
                                <small>Máximo 2 MB. Si no subes foto se usa tu inicial.</small>
                            </div>
                        </div>

                        <div class="cfg-cuadrante-footer">
                            <?php if (!empty($fotoActual)): ?>
                                <button type="submit" name="accionFoto" value="eliminar" class="btn-volver">Quitar foto</button>
                            <?php else: ?>
                                <span></span>
                            <?php endif; ?>
                            <button type="submit" name="accionFoto" value="guardar" class="btn-guardar">Guardar foto</button>
                        </div>
                    </form>

                    <?php // CUADRANTE 2: Datos básicos ?>
                    <form action="index.php?controlador=C_Usuario&metodo=actualizarDatosPerfil" method="POST" class="cfg-cuadrante">
                        <div class="cfg-cuadrante-top">
                            <h2>2. Datos de cuenta</h2>
                            <span><?php echo $esAdmin ? 'Docente' : 'Estudiante'; ?></span>
                        </div>

                        <div class="cfg-campos">
                            <div class="campo-formulario">
                                <label for="nickname">Nombre de usuario</label>
                                <input type="text" id="nickname" name="nickname" value="<?php echo $nicknameActual; ?>" maxlength="30" required>
                            </div>

                            <div class="campo-formulario">
                                <label for="correo">Correo electrónico</label>
                                <input type="email" id="correo" name="correo" value="<?php echo $correoActual; ?>" placeholder="correo@ejemplo.com">
                            </div>
                        </div>

                        <div class="cfg-cuadrante-footer">
                            <span></span>
                            <button type="submit" class="btn-guardar">Guardar datos</button>
                        </div>
                    </form>

                    <?php // CUADRANTE 3: Contraseña ?>
                    <form action="index.php?controlador=C_Usuario&metodo=cambiarContrasena" method="POST" class="cfg-cuadrante">
                        <div class="cfg-cuadrante-top">
                            <h2>3. Seguridad</h2>
                            <span>Cambiar clave</span>
                        </div>

                        <div class="cfg-campos">
                            <div class="campo-formulario">
                                <label for="passwordActual">Contraseña actual</label>
                                <input type="password" id="passwordActual" name="passwordActual" placeholder="••••••••" required>
                            </div>

                            <div class="campo-formulario">
                                <label for="passwordNueva">Nueva contraseña</label>
                                <input type="password" id="passwordNueva" name="passwordNueva" minlength="6" placeholder="Mínimo 6 caracteres" required>
                            </div>
                        </div>

                        <div class="cfg-cuadrante-footer">
                            <span></span>
                            <button type="submit" class="btn-guardar">Cambiar clave</button>
                        </div>
                    </form>

                    <?php // CUADRANTE 4: Preferencias y cuenta ?>
                    <form action="index.php?controlador=C_Usuario&metodo=actualizarPreferencias" method="POST" class="cfg-cuadrante">
                        <div class="cfg-cuadrante-top">
                            <h2>4. Preferencias</h2>
                            <span>Juego y privacidad</span>
                        </div>

                        <div class="cfg-opciones">
                            <label class="cfg-opcion">
                                <span>Efectos de sonido en partida</span>
                                <input type="checkbox" name="sonido" value="1" <?php echo !isset($datos['usuario']['sonido']) || !empty($datos['usuario']['sonido']) ? 'checked' : ''; ?>>
                            </label>

                            <label class="cfg-opcion">
                                <span>Mostrar mi perfil en el ranking</span>
                                <input type="checkbox" name="mostrarRanking" value="1" <?php echo !isset($datos['usuario']['mostrarRanking']) || !empty($datos['usuario']['mostrarRanking']) ? 'checked' : ''; ?>>
                            </label>
                        </div>

                        <div class="cfg-cuadrante-footer">
                            <a href="index.php?controlador=C_Usuario&metodo=confirmarEliminarCuenta" class="accion-btn borrar">Eliminar cuenta</a>
                            <button type="submit" class="btn-guardar">Guardar ajustes</button>
                        </div>
                    </form>

                </div>

            </section>
        </main>
    </body>
</html>