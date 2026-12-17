<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $logueado = !empty($_SESSION['nickname']);
    //impide entrar a un administrador en esta vista publica de jugadores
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
        <title>Memory Equidad - Sobre Nosotros</title>
        <link rel="stylesheet" href="css/estilos.css">
        <link rel="icon" href="img/icono.png" type="image/png">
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
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarSobreNosotros" class="activo">Sobre nosotros</a>
                </div>
            </nav>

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

        <main class="sobre-simple">
            <section class="sobre-intro">
                <span class="sobre-etiqueta">2º DAW · PROYECTO EDUCATIVO</span>
                <h1>Aprender sobre <span class="sobre-morado">igualdad</span> jugando.</h1>
                <p>
                    Somos cuatro compañeros de <strong>1º de Desarrollo de Aplicaciones Web</strong>. Creamos Memory Equidad como una alternativa rápida y visual a las presentaciones de clase: un juego en tiempo real con salas, rankings y referentes reales que hicieron historia.
                </p>
                <div class="sobre-acciones">
                    <a href="index.php?controlador=C_Sala&metodo=<?php echo $logueado ? 'mostrarUnirseSala' : 'mostrarRegistrarJugador'; ?>" class="btn-jugar">
                        <span class="triangulo-play">▶</span> Probar el juego
                    </a>
                </div>
            </section>

            <!-- presentacion de los miembros del equipo -->
            <section class="sobre-equipo">
                <h2>El equipo</h2>

                <div class="equipo-lista">
                    <article class="equipo-fila">
                        <div class="equipo-letra morado">A</div>
                        <div class="equipo-info">
                            <div class="equipo-cabecera">
                                <h3>Angelo</h3>
                                <span>Perseverante · Empático · Emprendedor</span>
                            </div>
                            <p>Siempre trae una idea nueva y no suelta el teclado hasta verla funcionando, pendiente de que todo el grupo vaya a una.</p>
                            <small>"Si se puede imaginar, se puede programar."</small>
                        </div>
                    </article>

                    <article class="equipo-fila">
                        <div class="equipo-letra verde">I</div>
                        <div class="equipo-info">
                            <div class="equipo-cabecera">
                                <h3>Iván</h3>
                                <span>Impulsivo · Egocéntrico · Empático</span>
                            </div>
                            <p>Primero lanza el código y luego pregunta qué ha pasado. Se viene arriba cuando sale a la primera, pero deja lo suyo al instante para ayudar.</p>
                            <small>"Tranquilo, que esto te lo arreglo yo en dos minutos."</small>
                        </div>
                    </article>

                    <article class="equipo-fila">
                        <div class="equipo-letra morado">J</div>
                        <div class="equipo-info">
                            <div class="equipo-cabecera">
                                <h3>Javier</h3>
                                <span>Soñador · Perfeccionista · A su bola</span>
                            </div>
                            <p>Tiene la cabeza llena de ideas y no da una pantalla por buena hasta que el último detalle esté cuadrado al milímetro.</p>
                            <small>"Espera, que ese borde está dos píxeles movido."</small>
                        </div>
                    </article>

                    <article class="equipo-fila">
                        <div class="equipo-letra verde">M</div>
                        <div class="equipo-info">
                            <div class="equipo-cabecera">
                                <h3>Manuel</h3>
                                <span>Tranquilo · Constante · Resolutivo</span>
                            </div>
                            <p>El cable a tierra del grupo. Va paso a paso poniendo orden y revisando cada pantalla con paciencia antes de cerrar la entrega.</p>
                            <small>"Paso a paso, que así no rompe nada."</small>
                        </div>
                    </article>
                </div>
            </section>
        </main>
    </body>
</html>