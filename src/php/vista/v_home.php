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
    <body>
        
        <header>
            <?php // Icono ?>
            <div id="Icono">
                <a href="index.php?controlador=C_Usuario&metodo=mostrarHome">
                    <img src="img/Logotipo.png" alt="Logotipo Memory Equidad">
                </a>
            </div>

            <?php // Botones de navegación ?>
            <nav id="Botones">
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarHome" class="activo">Inicio</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarEstadisticas">Estadisticas</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarSobreNosotros">Sobre nosotros</a>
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
                
                <?php // Columna izquierda con el título, descripción y botones principales ?>
                <div class="info">

                    <h1 class="titulo">
                        <span class="blanco">MEMORY</span>
                        <span class="morado">EQUIDAD</span>
                    </h1>

                    <p class="descripcion">
                        El juego de cartas para poner a prueba tu memoria, descubrir referentes históricos y aprender sobre igualdad de género.
                    </p>

                    <div class="botones">
                        <a href="index.php?controlador=C_Sala&metodo=mostrarUnirseSala" class="btn-jugar">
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

                <?php // Ilustración derecha de la portada ?>
                <div class="ilustracion">
                    <img src="img/portada.png" alt="Cartas Memory Equidad">
                </div>

            </section>

            <?php // Sección destino del enlace interno con la guía en formato lista ?>
            <section id="como-se-juega" class="seccion-como-jugar">
                <div class="cabecera-como-jugar">
                    <span class="etiqueta-reglas">🎮 GUÍA RÁPIDA DE PARTIDA</span>
                    <h2 class="titulo-como-jugar">
                        <span class="blanco">¿CÓMO SE</span>
                        <span class="morado">JUEGA?</span>
                    </h2>
                    <p class="subtitulo-como-jugar">
                        Aquí no buscas cartas iguales: tendrás que darle la vuelta a las desigualdades y emparejar cada situación con su solución justa antes de que se acabe el tiempo.
                    </p>
                </div>

                <ul class="lista-reglas">
                    <li class="item-regla">
                        <div class="icono-regla">🔑</div>
                        <div class="contenido-regla">
                            <div class="cabecera-item-regla">
                                <span class="paso-badge">PASO 01</span>
                                <h3>Únete a la sala con el código PIN</h3>
                            </div>
                            <p>
                                Tu profesor o profesora creará una sala eligiendo la categoría (<strong>Corresponsabilidad, Ámbito Laboral, Ciencia o Deporte</strong>) y la dificultad. Introduce el código de 6 caracteres, ponle un nombre épico a tu equipo y prepárate en el lobby.
                            </p>
                        </div>
                    </li>

                    <li class="item-regla">
                        <div class="icono-regla">🃏</div>
                        <div class="contenido-regla">
                            <div class="cabecera-item-regla">
                                <span class="paso-badge">PASO 02</span>
                                <h3>Levanta tu primera carta: ¿te toca reto o solución?</h3>
                            </div>
                            <p>
                                Al girar una carta del tablero te puede salir cualquiera de las dos caras de la moneda: una <strong>carta de desigualdad ⚠️</strong> (como la <em>brecha salarial</em>, la <em>carga mental</em> o el <em>efecto Matilda</em>) o una <strong>carta de equidad ✨</strong> (como <em>igualdad retributiva</em> o <em>currículum ciego</em>).
                            </p>
                        </div>
                    </li>

                    <li class="item-regla">
                        <div class="icono-regla">⚖️</div>
                        <div class="contenido-regla">
                            <div class="cabecera-item-regla">
                                <span class="paso-badge">PASO 03</span>
                                <h3>Encuentra su carta opuesta en el tablero</h3>
                            </div>
                            <p>
                                Dependiendo de cuál agarres primero, tu misión cambia: si levantaste un <strong>problema o sesgo</strong>, tendrás que memorizar dónde está su <strong>solución equitativa</strong>; si empezaste por una <strong>buena práctica</strong>, deberás localizar la desigualdad que combate para cerrar la pareja.
                            </p>
                        </div>
                    </li>

                    <li class="item-regla">
                        <div class="icono-regla">⚡</div>
                        <div class="contenido-regla">
                            <div class="cabecera-item-regla">
                                <span class="paso-badge">PASO 04</span>
                                <h3>Encadena aciertos y desbloquea el mensaje</h3>
                            </div>
                            <p>
                                Cuando emparejas los dos opuestos correctamente, ambas cartas quedan fijadas, sumas puntos para tu grupo y se muestra un <strong>mensaje clave</strong> explicando por qué esa medida transforma la realidad. ¡Si encadenas varios aciertos seguidos multiplicas tu racha!
                            </p>
                        </div>
                    </li>

                    <li class="item-regla">
                        <div class="icono-regla">🏆</div>
                        <div class="contenido-regla">
                            <div class="cabecera-item-regla">
                                <span class="paso-badge">PASO 05</span>
                                <h3>Vence al cronómetro y lidera el podio</h3>
                            </div>
                            <p>
                                Cada dificultad cambia el tamaño del tablero y los segundos disponibles (<strong>Fácil: 8 cartas, Medio: 12 cartas, Difícil: 16 cartas</strong>). Completa todas las parejas opuestas con el menor número de fallos posible para subir al primer puesto del ranking final.
                            </p>
                        </div>
                    </li>
                </ul>
            </section>
        </main>
    </body>
</html>