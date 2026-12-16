<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Memory Equidad - Inicio</title>

        <!-- CSS y favicon -->
        <link rel="stylesheet" href="css/estilos.css">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>

    <body id="arriba">

        <!-- Cabecera y menú -->
        <header>
            <div id="Icono">
                <a href="index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario">
                    <img src="img/Logotipo.png" alt="Logotipo Memory Equidad">
                </a>
            </div>

            <nav id="Botones">
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario" class="activo">Inicio</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarEstadisticas">Estadísticas</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarSobreNosotros">Sobre nosotros</a>
                </div>
            </nav>

            <!-- Perfil del usuario autenticado -->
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
                <a href="index.php?controlador=C_Usuario&metodo=configurarPerfil" class="btn-ajustes-header" title="Ajustes y perfil">⚙</a>
            </div>
        </header>

        <hr id="Linea-Separadora">

        <main class="contenedor">

            <!-- Presentación del juego -->
            <section class="seccion">
                <div class="info">
                    <h1 class="titulo">
                        <span class="blanco">¡HOLA,</span>
                        <span class="morado">
                            <?php echo strtoupper(htmlspecialchars($_SESSION['nickname'] ?? $datos['usuario']['nickname'] ?? 'JUGADOR')); ?>!
                        </span>
                    </h1>

                    <p class="descripcion">
                        Te damos la bienvenida a tu panel de juego. Pon a prueba tu memoria, descubre referentes históricos de la igualdad de género y compite por liderar el ranking.
                    </p>

                    <!-- Botones principales de modos de juego -->
                    <div class="botones">
                        <a href="index.php?controlador=C_Juego&metodo=inicio" class="btn-jugar">
                            <span class="triangulo-play">▶</span> Solitario
                        </a>
                        <a href="index.php?controlador=C_Sala&metodo=mostrarUnirseSala" class="btn-como-jugar">
                            Multijugador
                        </a>
                    </div>

                    <!-- Características del juego + enlace de ayuda -->
                    <div class="caracteristicas">
                        <div class="item-caracteristica">
                            <span>Partidas rápidas</span>
                        </div>
                        <p>-</p>
                        <div class="item-caracteristica">
                            <span>1-4 Jugadores en Equipos</span>
                        </div>
                        <p>-</p>
                        <div class="item-caracteristica">
                            <a href="#como-se-juega" style="color: inherit; text-decoration: underline;">¿Cómo se juega?</a>
                        </div>
                    </div>
                </div>

                <div class="ilustracion">
                    <img src="img/gif.gif" alt="Cartas Memory Equidad">
                </div>
            </section>
        </main>
    </body>
</html>