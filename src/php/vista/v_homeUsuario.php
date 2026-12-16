<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Memory Equidad - Inicio</title>
        <link rel="stylesheet" href="css/estilos.css">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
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
            <section class="seccion">
                <?php // Columna izquierda: saludo y tarjetas de modos de juego ?>
                <div class="info">
                    <h1 class="saludo-usuario">
                        ¡Hola, <span id="letra-morada"><?php echo htmlspecialchars($_SESSION['nickname'] ?? $datos['usuario']['nickname'] ?? 'Jugador'); ?></span>!
                    </h1>

                    <p class="descripcion">
                        Te damos la bienvenida a tu panel de juego. Pon a prueba tu memoria, descubre referentes históricos de la igualdad de género y compite por liderar el ranking.
                    </p>

                    <span class="etiqueta-modos">MODOS DE JUEGO</span>

                    <div class="grid-modos">
                        <?php // Tarjeta 1: Un Jugador ?>
                        <div class="tarjeta-modo">
                            <div class="icono-modo">👤</div>
                            <h3>Un Jugador</h3>
                            <p>Supera niveles y aprende a tu propio ritmo.</p>
                            <a href="index.php?controlador=C_Juego&metodo=inicio" class="btn-modo-verde">Jugar</a>
                        </div>

                        <?php // Tarjeta 2: Multijugador ?>
                        <div class="tarjeta-modo">
                            <div class="icono-modo">👥</div>
                            <h3>Multijugador</h3>
                            <p>Desafía a tus amigos o entra con un PIN de grupo.</p>
                            <a href="index.php?controlador=C_Sala&metodo=mostrarUnirseSala" class="btn-modo-morado">Unirse / Crear</a>
                        </div>
                    </div>
                </div>

                <?php // Columna derecha: ilustración y tarjeta flotante de ranking ?>
                <div class="ilustracion ilustracion-usuario">
                    <img src="img/portada.png" alt="Cartas Memory Equidad">
                </div>
            </section>
        </main>
    </body>
</html>
