
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memory Equidad</title>

    <!-- CSS y favicon -->
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="icon" href="img/icono.png" type="image/png">
</head>

<body id="arriba">

    <!-- Cabecera y menú -->
    <header>
        <div id="Icono">
            <a href="index.php?controlador=C_Usuario&metodo=mostrarHome">
                <img src="img/Logotipo.png" alt="Logotipo Memory Equidad">
            </a>
        </div>

        <nav id="Botones">
            <div class="btn">
                <a href="index.php?controlador=C_Usuario&metodo=mostrarHome">Inicio</a>
            </div>
            <div class="btn">
                <a href="index.php?controlador=C_Usuario&metodo=mostrarEstadisticas">Estadísticas</a>
            </div>
            <div class="btn">
                <a href="index.php?controlador=C_Usuario&metodo=mostrarSobreNosotros">Sobre nosotros</a>
            </div>
        </nav>

        <!-- Acceso de usuarios -->
        <div class="acciones-auth">
            <a href="index.php?controlador=C_Usuario&metodo=mostrarInicioSesionJugador" class="btn-auth-login">Iniciar sesión</a>
            <a href="index.php?controlador=C_Usuario&metodo=mostrarRegistrarJugador" class="btn-auth-registro">Registrarse</a>
        </div>
    </header>

    <hr id="Linea-Separadora">

    <main class="contenedor">

        <!-- Presentación del juego -->
        <section class="seccion">
            <div class="info">
                <!-- Data texto sirve para guardar informacio extra de una etiqueta sin que suponga problemas en su funcionamiento -->
                <h1 class="titulo">
                    <span class="blanco" data-texto="MEMORY">MEMORY</span>
                    <span class="morado" data-texto="EQUIDAD">EQUIDAD</span>
                </h1>

                <p class="descripcion">
                    Pon a prueba tu memoria mientras aprendes sobre igualdad de género y descubres situaciones de desigualdad.
                </p>

                <!-- Botones principales -->
                <div class="botones">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarInicioSesionJugador" class="btn-jugar">
                        <span class="triangulo-play">▶</span> ¡Jugar ahora!
                    </a>
                    <a href="#como-se-juega" class="btn-como-jugar">¿Cómo se juega?</a>
                </div>

                <!-- Características del juego -->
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
                        <span>Ranking</span>
                    </div>
                </div>
            </div>

            <div class="ilustracion">
                <img src="img/portada.png" alt="Cartas Memory Equidad">
            </div>
        </section>

        <!-- Cómo se juega -->
        <section id="como-se-juega" class="seccion-como-jugar">

            <h2 class="titulo-como-jugar">
                <span class="blanco">¿CÓMO</span> <span class="morado">FUNCIONA?</span>
            </h2>

            <p class="subtitulo-como-jugar">
                Encuentra las parejas de cartas y aprende sobre igualdad de género mientras juegas.
            </p>

            <ul class="lista-como-jugar">

                <li class="item-como-jugar">
                    <div class="texto-como-jugar">
                        <h3>1. Entra con tu código PIN o juega en solitario</h3>
                        <p>Únete a una partida o juega por tu cuenta.</p>
                    </div>
                </li>

                <li class="item-como-jugar">
                    <div class="texto-como-jugar">
                        <h3>2. Levanta una carta</h3>
                        <p>Descubre una situación de desigualdad o una acción a favor de la equidad.</p>
                    </div>
                </li>

                <li class="item-como-jugar">
                    <div class="texto-como-jugar">
                        <h3>3. Encuentra su pareja</h3>
                        <p>Relaciona cada problema con su posible solución.</p>
                    </div>
                </li>

                <li class="item-como-jugar">
                    <div class="texto-como-jugar">
                        <h3>4. Consigue puntos</h3>
                        <p>Acertar las parejas te dará puntos y mensajes sobre igualdad.</p>
                    </div>
                </li>

                <li class="item-como-jugar">
                    <div class="texto-como-jugar">
                        <h3>5. Completa el tablero</h3>
                        <p>Encuentra todas las parejas antes de que termine el tiempo.</p>
                    </div>
                </li>

            </ul>

            <!-- Volver al principio -->
            <div class="contenedor-subir">
                <a href="#arriba" class="btn-subir">Volver arriba</a>
            </div>

        </section>
    </main>
</body>
</html>
