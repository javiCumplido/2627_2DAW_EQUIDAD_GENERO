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
                        <a href="index.php?controlador=C_Sala&metodo=mostrarUnirseSala" class="btn-jugar">
                            <span class="triangulo-play">▶</span> ¡Jugar ahora!
                        </a>
                        <?php // Enlace interno hacia la sección de reglas ?>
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

            <?php // Sección destino del enlace interno con la explicación del juego ?>
            <section id="como-se-juega" class="seccion-como-jugar">
                <h2 class="titulo-como-jugar">
                    <span class="blanco">¿CÓMO SE</span>
                    <span class="morado">JUEGA?</span>
                </h2>
                <p class="subtitulo-como-jugar">
                    Un reto de memoria con propósito: cada carta tiene su otra mitad en el tablero.
                </p>

                <div class="pasos-juego">
                    <article class="tarjeta-paso">
                        <span class="numero-paso">01</span>
                        <h3>Voltea tu primera carta</h3>
                        <p>
                            Al levantar una carta del tablero te encontrarás con una situación cotidiana de <strong>desigualdad o sesgo de género</strong> (como la brecha salarial o el techo de cristal) o bien con una <strong>acción positiva de equidad</strong>.
                        </p>
                    </article>

                    <article class="tarjeta-paso">
                        <span class="numero-paso">02</span>
                        <h3>Encuentra su opuesto</h3>
                        <p>
                            A diferencia del memory clásico, aquí no buscas dos cartas idénticas: si te sale una situación injusta, tendrás que localizar su <strong>solución equitativa</strong> (y viceversa) para transformar el problema en igualdad real.
                        </p>
                    </article>

                    <article class="tarjeta-paso">
                        <span class="numero-paso">03</span>
                        <h3>Suma puntos antes que nadie</h3>
                        <p>
                            Cada pareja opuesta que emparejes correctamente suma puntos para tu grupo y desbloquea mensajes clave. ¡Completa el tablero antes de que se agote el tiempo para liderar el ranking!
                        </p>
                    </article>
                </div>
            </section>
        </main>
    </body>
</html>