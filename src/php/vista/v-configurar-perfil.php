<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $nicknameActual = htmlspecialchars($_SESSION['nickname'] ?? $datos['usuario']['nickname'] ?? 'Jugador');
    $correoActual   = htmlspecialchars($datos['usuario']['correo'] ?? '');
    $fotoActual     = $datos['usuario']['foto'] ?? '';
    $esAdmin        = !empty($datos['usuario']['Admin']);

    if (($_SESSION['admin'] ?? true) === true) {
        $_SESSION["error"] = "No puedes acceder a esta página";
        $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario";
        require __DIR__ . '/v-error.php';
        exit;
    }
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
        <!-- cabecera con navegacion y acceso al perfil -->
        <header>
            <div id="Icono">
                <a href="index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario">
                    <img src="img/Logotipo.png" alt="Logotipo Memory Equidad">
                </a>
            </div>

            <nav id="Botones">
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario">Inicio</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarEstadisticas">Estadísticas</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Estadisticas&metodo=mostrarEstadisticasGrupos">Grupos</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarSobreNosotros">Sobre nosotros</a>
                </div>
            </nav>

            <div class="acciones-auth">
                <!-- muestra la foto subida o la inicial del nombre -->
                <a href="index.php?controlador=C_Usuario&metodo=configurarPerfil" id="Perfil" class="enlace-perfil-header">
                    <span class="avatar-mini">
                        <?php if (!empty($_SESSION["fotoActual"])): ?>
                            <img src="<?php echo htmlspecialchars($_SESSION["fotoActual"]); ?>" alt="Avatar">
                        <?php else: ?>
                            <?php echo strtoupper(substr($nicknameActual, 0, 1)); ?>
                        <?php endif; ?>
                    </span>
                    <span><?php echo htmlspecialchars($_SESSION['nickname'] ?? 'Jugador'); ?></span>
                </a>
                <a href="index.php?controlador=C_Usuario&metodo=cerrarSesion" class="btn-auth-login">➜]</a>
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
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario" class="btn-volver">← Volver al inicio</a>
                </div>

                <!-- muestra aviso de exito o error si viene del controlador -->
                <?php if (!empty($datos['mensaje'])): ?>
                    <div class="cfg-alerta <?php echo ($datos['tipoMensaje'] ?? 'exito') === 'error' ? 'error' : 'exito'; ?>">
                        <?php echo htmlspecialchars($datos['mensaje']); ?>
                    </div>
                <?php endif; ?>

                <div class="cfg-cuadrantes">
                    <!-- cuadrante 1: foto de perfil a ancho completo -->
                    <form action="index.php?controlador=C_Usuario&metodo=actualizarFotoPerfil" method="POST" enctype="multipart/form-data" class="cfg-cuadrante cfg-cuadrante-ancho">
                        <div class="cfg-cuadrante-top">
                            <h2>Foto de perfil</h2>
                            <span>PNG, JPG o WEBP</span>
                        </div>

                        <div class="cfg-avatar-box">
                            <div class="perfil-avatar-cuadrado cfg-avatar cfg-avatar-grande">
                                <?php if (!empty($_SESSION["fotoActual"])): ?>
                                    <img src="<?php echo htmlspecialchars($_SESSION["fotoActual"]); ?>" alt="Avatar">
                                <?php else: ?>
                                    <?php echo strtoupper(substr($nicknameActual, 0, 1)); ?>
                                <?php endif; ?>
                            </div>

                            <div class="cfg-avatar-acciones">
                                <h3 class="cfg-avatar-nombre"><?php echo htmlspecialchars($nicknameActual); ?></h3>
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

                    <!-- cuadrante 2: nickname -->
                    <form action="index.php?controlador=C_Usuario&metodo=cambiarNombre" method="POST" class="cfg-cuadrante">
                        <div class="cfg-cuadrante-top">
                            <h2>Cambiar nombre de Usuario</h2>
                            <span><?php echo $esAdmin ? 'Docente' : 'Estudiante'; ?></span>
                        </div>

                        <div class="cfg-campos">
                            <div class="campo-formulario">
                                <label for="nickname">Nombre de usuario</label>
                                <input type="text" id="nickname" name="nickname" value="<?php echo htmlspecialchars($nicknameActual); ?>" maxlength="30" required>
                            </div>
                        </div>

                        <div class="cfg-cuadrante-footer">
                            <span></span>
                            <button type="submit" class="btn-guardar">Guardar nickname</button>
                        </div>
                    </form>

                    <!-- cuadrante 3: cambiar contraseña -->
                    <form action="index.php?controlador=C_Usuario&metodo=cambiarContrasena" method="POST" class="cfg-cuadrante">
                        <div class="cfg-cuadrante-top">
                            <h2>Seguridad</h2>
                            <span>Cambiar clave</span>
                        </div>

                        <div class="cfg-campos">
                            <div class="campo-formulario">
                                <label for="passwordActual">Contraseña actual</label>
                                <input type="password" id="passwordActual" name="passwordActual" placeholder="••••••••" required>
                            </div>

                            <div class="campo-formulario">
                                <label for="passwordNueva">Nueva contraseña</label>
                                <input type="password" id="passwordNueva" name="passwordNueva" placeholder="••••••••" required>
                            </div>
                        </div>

                        <div class="cfg-cuadrante-footer">
                            <span></span>
                            <button type="submit" class="btn-guardar">Cambiar clave</button>
                        </div>
                    </form>
                </div>
            </section>
        </main>
    </body>
</html>