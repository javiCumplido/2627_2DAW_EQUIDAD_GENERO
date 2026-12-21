<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $logueado = !empty($_SESSION['nickname']);
    if (($_SESSION['admin'] ?? false) === true) {
        $_SESSION["error"] = "No puedes acceder a esta página";
        $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
        require __DIR__ . '/v_error.php';
        exit;
    }

    $nicknameRaw = $_SESSION['nickname'] ?? 'Jugador';
    $inicial     = strtoupper(function_exists('mb_substr') ? mb_substr($nicknameRaw, 0, 1, 'UTF-8') : substr($nicknameRaw, 0, 1));
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Memory Equidad - Sobre Nosotros</title>
        <link rel="stylesheet" href="css/base.css">
        <link rel="stylesheet" href="css/portada.css">
        <link rel="stylesheet" href="css/salas.css"><link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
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
                    <a href="index.php?controlador=C_Estadisticas&amp;metodo=mostrarEstadisticasGrupos">Grupos</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarSobreNosotros" class="activo">Sobre nosotros</a>
                </div>
            </nav>

            <?php if ($logueado): ?>
                <div class="acciones-auth">
                    <a href="index.php?controlador=C_Usuario&metodo=configurarPerfil" id="Perfil" class="enlace-perfil-header">
                        <span class="avatar-mini">
                            <?php if (!empty($_SESSION["fotoActual"])): ?>
                                <img src="<?php echo htmlspecialchars($_SESSION["fotoActual"], ENT_QUOTES, 'UTF-8'); ?>" alt="Avatar">
                            <?php else: ?>
                                <?php echo htmlspecialchars($inicial, ENT_QUOTES, 'UTF-8'); ?>
                            <?php endif; ?>
                        </span>
                        <span><?php echo htmlspecialchars($nicknameRaw, ENT_QUOTES, 'UTF-8'); ?></span>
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

        <main class="contenedor contenedor-sobre">
            <div class="cabecera-seccion">
                <div>
                    <p class="migas">2º DAW · PROYECTO EDUCATIVO</p>
                    <h1>Sobre nosotros</h1>
                </div>
            </div>

            <div class="sobre-caja-intro">
                <p>
                    Somos cuatro compañeros de <strong>Desarrollo de Aplicaciones Web</strong>. Creamos <strong>Memory Equidad</strong> para aprender sobre igualdad jugando en tiempo real con salas, rankings y referentes reales.
                </p>
            </div>

            <div class="sobre-lista-equipo">
                <div class="fila-equipo">
                    <article class="tarjeta-miembro">
                        <div class="miembro-cabecera">
                            <div class="miembro-avatar avatar-angelo">A</div>
                            <div class="miembro-titulos">
                                <h3>Angelo</h3>
                                <div class="miembro-tags">
                                    <span>Perseverante</span>
                                    <span>Empático</span>
                                    <span>Emprendedor</span>
                                </div>
                            </div>
                        </div>
                        <p>Siempre trae una idea nueva y no suelta el teclado hasta verla funcionando.</p>
                    </article>

                    <article class="tarjeta-miembro">
                        <div class="miembro-cabecera">
                            <div class="miembro-avatar avatar-ivan">I</div>
                            <div class="miembro-titulos">
                                <h3>Iván</h3>
                                <div class="miembro-tags">
                                    <span>Disciplinado</span>
                                    <span>Solitario</span>
                                    <span>Tranquilo</span>
                                </div>
                            </div>
                        </div>
                        <p>Primero lanza el código y luego pregunta qué ha pasado, pero siempre ayuda al instante.</p>
                    </article>
                </div>

                <div class="fila-equipo">
                    <article class="tarjeta-miembro">
                        <div class="miembro-cabecera">
                            <div class="miembro-avatar avatar-javier">J</div>
                            <div class="miembro-titulos">
                                <h3>Javier</h3>
                                <div class="miembro-tags">
                                    <span>Soñador</span>
                                    <span>Perfeccionista</span>
                                    <span>A su bola</span>
                                </div>
                            </div>
                        </div>
                        <p>No da una pantalla por buena hasta que el último detalle esté cuadrado al milímetro.</p>
                    </article>

                    <article class="tarjeta-miembro">
                        <div class="miembro-cabecera">
                            <div class="miembro-avatar avatar-manuel">M</div>
                            <div class="miembro-titulos">
                                <h3>Manuel</h3>
                                <div class="miembro-tags">
                                    <span>Tranquilo</span>
                                    <span>Constante</span>
                                    <span>Resolutivo</span>
                                </div>
                            </div>
                        </div>
                        <p>El cable a tierra del grupo: va paso a paso poniendo orden y revisando cada entrega.</p>
                    </article>
                </div>
            </div>
        </main>
    </body>
</html>