<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Memory Equidad</title>
        <link rel="stylesheet" href="css/estilos.css">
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
                    <a href="index.php?controlador=C_Sala&metodo=mostrarCrearSala">Salas</a>
                </div>
                <div class="btn">
                    <a href="">Usuarios</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Cartas&metodo=inicio" class="activo">Categorías</a>
                </div>
            </nav>

            <!-- Botones de inicio de sesión / registro -->
            <div class="acciones-auth">
                <a href="#" class="btn-auth-login">Iniciar sesión</a>
                <a href="#" class="btn-auth-registro">Registrarse</a>
            </div>
        </header>

        <hr id="Linea-Separadora">

        <main class="contenedor">
            <section class="hero-seccion">
                
                <!-- Columna Izquierda -->
                <div class="hero-info">
                    <div class="etiqueta-superior">
                        💡 JUEGO EDUCATIVO • EQUIDAD DE GÉNERO
                    </div>

                    <h1 class="hero-titulo">
                        <span class="blanco">MEMORY</span>
                        <span class="morado">EQUIDAD</span>
                    </h1>

                    <p class="hero-descripcion">
                        El juego de cartas para poner a prueba tu memoria, descubrir referentes históricos y aprender sobre igualdad de género.
                    </p>

                    <div class="hero-botones">
                        <a href="#" class="btn-jugar">
                            <span class="triangulo-play">▶</span> ¡Jugar ahora!
                        </a>
                        <a href="#" class="btn-como-jugar">
                            <span class="icono-libro">📖</span> ¿Cómo se juega?
                        </a>
                    </div>

                    <div class="hero-caracteristicas">
                        <div class="item-caracteristica">
                            <span>⏱️ Partidas rápidas (5 min)</span>
                        </div>
                        <span class="separador-caracteristica">•</span>
                        <div class="item-caracteristica">
                            <span>👥 1-4 Jugadores</span>
                        </div>
                        <span class="separador-caracteristica">•</span>
                        <div class="item-caracteristica">
                            <span>🏆 Logros y ranking</span>
                        </div>
                    </div>
                </div>

                <!-- Columna Derecha (Ilustración de las cartas) -->
                <div class="hero-ilustracion">
                    <img src="img/cartas-hero.png" alt="Cartas Memory Equidad">
                </div>

            </section>
        </main>
    </body>
</html>