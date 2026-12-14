<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Memory Equidad</title>
        <link rel="stylesheet" href="css/estilos.css">
        <link rel="icon" href="img/icono.png" type="image/png">
        <?php // Esta vista sera activada al iniciar el index.php ?>
    </head>
    <body id="arriba">
        
        <header>
            <?php // Icono ?>
            <div id="Icono">
                <a href="index.php?controlador=C_Usuario&metodo=mostrarHome">
                    <img src="img/Logotipo.png" alt="Logotipo Memory Equidad">
                </a>
            </div>

            <?php // Botones ?>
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

            <?php // Botones de inicio de sesión / registro ?>
            <div class="acciones-auth">
                <a href="index.php?controlador=C_Usuario&metodo=mostrarInicioSesionJugador" class="btn-auth-login">Iniciar sesión</a>
                <a href="index.php?controlador=C_Usuario&metodo=mostrarRegistrarJugador" class="btn-auth-registro">Registrarse</a>
            </div>
        </header>

        <hr id="Linea-Separadora">

        <main class="contenedor">
            <section class="seccion">
                
                <?php // Columna Izquierda con toda la informacion titulo y demas ?>
                <div class="info">

                    <h1 class="titulo">
                        <span class="blanco">MEMORY</span>
                        <span class="morado">EQUIDAD</span>
                    </h1>

                    <p class="descripcion">
                        El juego de cartas para poner a prueba tu memoria, descubrir referentes históricos y aprender sobre igualdad de género.
                    </p>

                    <div class="botones">
                        <a href="index.php?controlador=C_Usuario&metodo=mostrarInicioSesionJugador" class="btn-jugar">
                            <span class="triangulo-play">▶</span> ¡Jugar ahora!
                        </a>
                        <a href="#como-se-juega" class="btn-como-jugar">¿Cómo se juega?</a>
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

                <?php // Foto de la derecha de la portada ?>
                <div class="ilustracion">
                    <img src="img/portada.png" alt="Cartas Memory Equidad">
                </div>

            </section>

            <section id="como-se-juega" class="seccion-como-jugar">
                <h2 class="titulo-como-jugar">
                    <span class="blanco">¿CÓMO</span> <span class="morado">FUNCIONA?</span>
                </h2>
                <p class="subtitulo-como-jugar">
                    Un reto de memoria sobre igualdad de género donde cada carta oculta una situación real y su opuesto en el tablero.
                </p>

                <ul class="lista-como-jugar">
                    <li class="item-como-jugar">
                        <span class="icono-como-jugar">🔑</span>
                        <div class="texto-como-jugar">
                            <h3>1. Entra a la sala con tu código PIN</h3>
                            <p>Introduce el código de partida que te dé el profesor, elige un nombre para tu grupo y espera en el lobby a que comience el reto.</p>
                        </div>
                    </li>

                    <li class="item-como-jugar">
                        <span class="icono-como-jugar">🃏</span>
                        <div class="texto-como-jugar">
                            <h3>2. Levanta tu primera carta: ¿reto o solución?</h3>
                            <p>Al voltear una carta puede tocarte una <strong>situación de desigualdad</strong> (como la brecha salarial o el techo de cristal) o una <strong>acción positiva de equidad</strong>.</p>
                        </div>
                    </li>

                    <li class="item-como-jugar">
                        <span class="icono-como-jugar">⚖️</span>
                        <div class="texto-como-jugar">
                            <h3>3. Encuentra su carta opuesta</h3>
                            <p>Según cuál agarres primero, tendrás que buscar su contrario: si levantaste un problema, localiza la solución justa; si levantaste una buena práctica, encuentra la desigualdad que combate.</p>
                        </div>
                    </li>

                    <li class="item-como-jugar">
                        <span class="icono-como-jugar">⚡</span>
                        <div class="texto-como-jugar">
                            <h3>4. Suma puntos y desbloquea el mensaje</h3>
                            <p>Cada pareja opuesta que aciertes deja las cartas descubiertas, suma puntos para tu equipo y muestra una reflexión clave sobre igualdad de género.</p>
                        </div>
                    </li>

                    <li class="item-como-jugar">
                        <span class="icono-como-jugar">🏆</span>
                        <div class="texto-como-jugar">
                            <h3>5. Completa el tablero antes de que acabe el tiempo</h3>
                            <p>Memoriza la posición de cada carta, evita fallos y resuelve todas las parejas opuestas antes que los demás grupos para liderar el ranking.</p>
                        </div>
                    </li>
                </ul>

                <div class="contenedor-subir">
                    <a href="#arriba" class="btn-subir">↑ Volver arriba</a>
                </div>
            </section>
        </main>
    </body>
</html>