<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $logueado = !empty($_SESSION['nickname']);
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
                    <a href="index.php?controlador=C_Sala&metodo=mostrarPerfil" id="Perfil" class="enlace-perfil-header">
                        <span class="avatar-mini">
                            <?php echo strtoupper(substr(htmlspecialchars($_SESSION['nickname']), 0, 1)); ?>
                        </span>
                        <span><?php echo htmlspecialchars($_SESSION['nickname']); ?></span>
                    </a>
                    <a href="index.php?controlador=C_Sala&metodo=mostrarPerfil" class="btn-ajustes-header" title="Ajustes y perfil">⚙</a>
                </div>
            <?php else: ?>
                <div class="acciones-auth">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarInicioSesionJugador" class="btn-auth-login">Iniciar sesión</a>
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarRegistrarJugador" class="btn-auth-registro">Registrarse</a>
                </div>
            <?php endif; ?>
        </header>

        <hr id="Linea-Separadora">

        <main class="about-wrap">
            <?php // BLOQUE SUPERIOR: Manifiesto + Historia ?>
            <section class="about-hero">
                <div class="about-hero-izq">
                    <span class="about-kicker">1º DAW · PROYECTO EDUCATIVO</span>
                    <h1>Hacemos que aprender sobre <span class="about-highlight">igualdad</span> enganche.</h1>
                    <p class="about-desc">
                        Somos cuatro compañeros de <strong>1º de Desarrollo de Aplicaciones Web</strong>. Cambiamos las presentaciones interminables de clase por un memory competitivo con salas en tiempo real, rankings y referentes reales que hicieron historia.
                    </p>
                    <div class="about-botones">
                        <a href="index.php?controlador=C_Sala&metodo=<?php echo $logueado ? 'mostrarUnirseSala' : 'mostrarRegistrarJugador'; ?>" class="btn-jugar">
                            <span class="triangulo-play">▶</span> Probar el juego
                        </a>
                        <a href="#equipo" class="about-btn-sec">Conocer al equipo ↓</a>
                    </div>
                </div>

                <aside class="about-hero-der">
                    <div class="about-quote-card">
                        <div class="about-quote-top">
                            <span class="about-dot verde"></span>
                            <span class="about-dot morado"></span>
                            <span class="about-dot tenue"></span>
                            <span class="about-file-name">proyecto_daw.php</span>
                        </div>
                        <p class="about-quote-texto">
                            "Queríamos construir algo de lo que sentirnos orgullosos al enseñarlo en clase: una web rápida, oscura, sin plantillas copiadas y con el toque de cada uno."
                        </p>
                        <div class="about-stats-mini">
                            <div>
                                <strong>4</strong>
                                <span>Creadores</span>
                            </div>
                            <div>
                                <strong>PHP + SQL</strong>
                                <span>Arquitectura MVC</span>
                            </div>
                            <div>
                                <strong>100%</strong>
                                <span>Hecho en clase</span>
                            </div>
                        </div>
                    </div>
                </aside>
            </section>

            <?php // BLOQUE INFERIOR: 4 Fichas de creador con banner superior y avatar flotante ?>
            <section id="equipo" class="about-equipo">
                <div class="about-equipo-titulo">
                    <span class="about-kicker">EL EQUIPO</span>
                    <h2>Cuatro formas de ser, un mismo código</h2>
                </div>

                <div class="about-cards-grid">
                    <?php // ANGELO ?>
                    <article class="creator-card">
                        <div class="creator-banner banner-morado">
                            <span class="creator-badge">DEV #01</span>
                        </div>
                        <div class="creator-avatar avatar-morado">A</div>
                        <div class="creator-body">
                            <h3>Angelo</h3>
                            <span class="creator-role">Perseverante · Empático · Emprendedor</span>
                            <p>
                                El que siempre trae una idea nueva bajo el brazo y no suelta el teclado hasta verla funcionando. Si algo falla a última hora, ahí sigue insistiendo línea por línea sin rendirse, pero pendiente siempre de que todo el grupo vaya a una.
                            </p>
                            <div class="creator-footer">
                                <span>💬 "Si se puede imaginar, se puede programar."</span>
                            </div>
                        </div>
                    </article>

                    <?php // IVÁN ?>
                    <article class="creator-card">
                        <div class="creator-banner banner-verde">
                            <span class="creator-badge">DEV #02</span>
                        </div>
                        <div class="creator-avatar avatar-verde">I</div>
                        <div class="creator-body">
                            <h3>Iván</h3>
                            <span class="creator-role">Impulsivo · Egocéntrico · Empático</span>
                        <p>
                            Primero lanza el código y luego pregunta qué ha pasado. Se viene arriba cuando le sale algo a la primera (y le encanta recordarlo), pero tiene un corazón enorme: en cuanto ve a un compañero atascado, deja lo suyo al instante para ayudar.
                        </p>
                            <div class="creator-footer">
                                <span>💬 "Tranquilo, que esto te lo arreglo yo en dos minutos."</span>
                            </div>
                        </div>
                    </article>

                    <?php // JAVIER ?>
                    <article class="creator-card">
                        <div class="creator-banner banner-morado">
                            <span class="creator-badge">DEV #03</span>
                        </div>
                        <div class="creator-avatar avatar-morado">J</div>
                        <div class="creator-body">
                            <h3>Javier</h3>
                            <span class="creator-role">Soñador · Perfeccionista · A su bola</span>
                            <p>
                                Tiene la cabeza llena de ideas gigantes y no da una pantalla por buena hasta que el último detalle esté cuadrado al milímetro. A veces se pierde en su propio mundo, y cuando vuelve trae justo el toque visual que le faltaba a la página.
                            </p>
                            <div class="creator-footer">
                                <span>💬 "Espera, que ese borde está dos píxeles movido."</span>
                            </div>
                        </div>
                    </article>

                    <?php // MANUEL ?>
                    <article class="creator-card">
                        <div class="creator-banner banner-verde">
                            <span class="creator-badge">DEV #04</span>
                        </div>
                        <div class="creator-avatar avatar-verde">M</div>
                        <div class="creator-body">
                            <h3>Manuel</h3>
                            <span class="creator-role">Tranquilo · Constante · Resolutivo</span>
                            <p>
                                El cable a tierra cuando el resto nos aceleramos. Va paso a paso poniendo orden en el caos, revisando cada pantalla con paciencia y asegurándose de que todo encaje fino antes de dar la entrega por cerrada.
                            </p>
                            <div class="creator-footer">
                                <span>💬 "Paso a paso, que así no rompe nada."</span>
                            </div>
                        </div>
                    </article>
                </div>
            </section>
        </main>
    </body>
</html>