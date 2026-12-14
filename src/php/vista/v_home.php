<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Memory Equidad</title>
        <link rel="stylesheet" href="css/estilos.css">
        <link rel="icon" href="img/icono.png" type="image/png">
        <!-- Esta vista sera activada al iniciar el index.php -->
    </head>
    <body>
        
        <header>
            <!-- Icono -->
            <div id="Icono">
                <a href="index.php?controlador=C_Usuario&metodo=mostrarHome">
                    <img src="img/Logotipo.png" alt="Logotipo Memory Equidad">
                </a>
            </div>

            <!-- Botones -->
            <nav id="Botones">
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarHome">Inicio</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarEstadisticas">Estadisticas</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarSobreNosotros" class="activo">Sobre nosotros</a>
                </div>
            </nav>

            <!-- Botones de inicio de sesión / registro -->
            <div class="acciones-auth">
                <a href="index.php?controlador=C_Usuario&metodo=mostrarInicioSesionJugador" class="btn-auth-login">Iniciar sesión</a>
                <a href="index.php?controlador=C_Usuario&metodo=mostrarRegistrarJugador" class="btn-auth-registro">Registrarse</a>
            </div>
        </header>

        <hr id="Linea-Separadora">

        <main class="contenedor">
            <section class="seccion">
                
                <!-- Columna Izquierda con toda la informacion titulo y demas -->
                <div class="info">

                    <h1 class="titulo">
                        <span class="blanco">MEMORY</span>
                        <span class="morado">EQUIDAD</span>
                    </h1>

                    <p class="descripcion">
                        El juego de cartas para poner a prueba tu memoria, descubrir referentes históricos y aprender sobre igualdad de género.
                    </p>

                    <div class="botones">
                        <a href="#" class="btn-jugar">
                            <span class="triangulo-play">▶</span> ¡Jugar ahora!
                        </a>
                        <a href="#" class="btn-como-jugar">¿Cómo se juega?</a>
                    </div>

                    <div class="caracteristicas">
                        <div class="item-caracteristica">
                            <span>Partidas rápidas (5 min)</span>
                        </div>
                        <p>-</p>
                        <div class="item-caracteristica">
                            <span>1-4 Jugadores</span>
                        </div>
                        <p>-</p>
                        <div class="item-caracteristica">
                            <span>Logros y ranking</span>
                        </div>
                    </div>
                </div>

                <!-- Foto de la derecha de la portada -->
                <div class="ilustracion">
                    <img src="img/portada.png" alt="Cartas Memory Equidad">
                </div>

            </section>
        </main>
    </body>
</html>