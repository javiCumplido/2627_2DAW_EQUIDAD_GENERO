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

        <main class="contenedor">
            <section class="nosotros-minimal-hero">
                <span class="etiqueta-minimal">PROYECTO DE CLASE · 1º DAW</span>
                <h1>Cuatro mentes, mucho código y una idea clara: <span class="texto-morado">aprender jugando.</span></h1>
                <p class="nosotros-minimal-lead">
                    Memory Equidad nació entre apuntes de bases de datos, café y líneas de PHP. Queríamos convertir el clásico juego de parejas en una herramienta rápida, visual y competitiva para descubrir referentes reales de la igualdad de género.
                </p>

                <div class="nosotros-pildoras">
                    <span>⚡ Partidas rápidas con PIN</span>
                    <span>🧠 Memoria + Cultura</span>
                    <span>💻 Hecho desde cero en 1º DAW</span>
                </div>
            </section>

            <section class="nosotros-minimal-equipo">
                <div class="nosotros-equipo-header">
                    <h2>El equipo detrás de la pantalla</h2>
                    <span class="badge-curso">Promoción 1º DAW</span>
                </div>

                <div class="grid-equipo-minimal">
                    <article class="card-dev">
                        <div class="dev-top">
                            <span class="dev-inicial">A</span>
                            <span class="dev-num">01</span>
                        </div>
                        <h3>Angelo</h3>
                        <p class="dev-tag">Backend &amp; Arquitectura</p>
                        <p class="dev-frase">"Si compila a la primera, desconfía."</p>
                    </article>

                    <article class="card-dev">
                        <div class="dev-top">
                            <span class="dev-inicial">M</span>
                            <span class="dev-num">02</span>
                        </div>
                        <h3>Manuel</h3>
                        <p class="dev-tag">Lógica &amp; Flujos</p>
                        <p class="dev-frase">"Un `var_dump` a tiempo salva una entrega."</p>
                    </article>

                    <article class="card-dev">
                        <div class="dev-top">
                            <span class="dev-inicial">I</span>
                            <span class="dev-num">03</span>
                        </div>
                        <h3>Iván</h3>
                        <p class="dev-tag">Base de Datos &amp; Juego</p>
                        <p class="dev-frase">"Sin `WHERE` en el `DELETE` no hay paraíso."</p>
                    </article>

                    <article class="card-dev">
                        <div class="dev-top">
                            <span class="dev-inicial">J</span>
                            <span class="dev-num">04</span>
                        </div>
                        <h3>Javier</h3>
                        <p class="dev-tag">Interfaz &amp; Detalle</p>
                        <p class="dev-frase">"Un píxel movido y ya no duermo tranquilo."</p>
                    </article>
                </div>
            </section>

            <div class="nosotros-minimal-footer">
                <a href="index.php?controlador=C_Usuario&metodo=<?php echo $logueado ? 'mostrarHomeUsuario' : 'mostrarHome'; ?>" class="btn-volver">← Volver al inicio</a>
                <a href="index.php?controlador=C_Sala&metodo=<?php echo $logueado ? 'mostrarUnirseSala' : 'mostrarRegistrarJugador'; ?>" class="btn-jugar">Probar el juego</a>
            </div>
        </main>
    </body>
</html>