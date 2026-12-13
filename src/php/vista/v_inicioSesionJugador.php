<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Inicio sesión</title>
        <link rel="stylesheet" href="css/estilos.css"/>
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <main class="pantalla-login-dividida">
            
            <!-- Panel Izquierdo: Información del juego -->
            <section class="login-panel-info">
                <div class="login-info-contenido">
                    
                    <div class="etiqueta-superior">
                        💡 JUEGO EDUCATIVO • EQUIDAD DE GÉNERO
                    </div>

                    <div class="login-marca-cabecera">
                        <img src="img/icono.png" alt="Logotipo Memory Equidad">
                        <div class="login-marca-texto">
                            <span class="blanco">MEMORY</span>
                            <span class="morado">EQUIDAD</span>
                        </div>
                    </div>

                    <h2 class="login-lema">Aprende y juega por la igualdad</h2>
                    <p class="login-descripcion-lema">Descubre todo lo que te espera en cada partida:</p>

                    <div class="login-lista-pasos">
                        <div class="login-paso-item">
                            <img src="img/paso-1.png" alt="Entrena tu memoria">
                            <div class="login-paso-texto">
                                <h3>1. Entrena tu memoria</h3>
                                <p>Encuentra parejas de conceptos, derechos y símbolos de equidad.</p>
                            </div>
                        </div>

                        <div class="login-paso-item">
                            <img src="img/paso-2.png" alt="Descubre referentes">
                            <div class="login-paso-texto">
                                <h3>2. Descubre referentes</h3>
                                <p>Conoce a mujeres y colectivos que cambiaron la historia.</p>
                            </div>
                        </div>

                        <div class="login-paso-item">
                            <img src="img/paso-3.png" alt="Juega y compite">
                            <div class="login-paso-texto">
                                <h3>3. Juega y compite</h3>
                                <p>Suma puntos, desbloquea niveles y juega con amigos usando tu PIN.</p>
                            </div>
                        </div>
                    </div>

                    <div class="login-footer-ventajas">
                        <span>✓ 100% gratuito y educativo</span>
                        <span class="punto">•</span>
                        <span>✓ Modo individual y multijugador</span>
                        <span class="punto">•</span>
                        <span>✓ Más de 15 niveles</span>
                    </div>

                </div>
            </section>

            <!-- Panel Derecho: Formulario de inicio de sesión -->
            <section class="login-panel-formulario">
                <div class="contenedor-formulario contenedor-login">
                    <section class="tarjeta-formulario">
                        <h1>Iniciar sesión</h1>
                        <p class="subtitulo-formulario">
                            Hola de nuevo. Sigue donde lo dejaste.
                        </p>

                        <?php
                            echo '<form action="index.php?controlador=C_Usuario&metodo=iniciarSesion" method="POST">';
                                echo '<div class="campo-formulario">';
                                    echo '<label for="nickname">Nickname</label>';
                                    echo '<input type="text" id="nickname" name="nickname" placeholder="Introduce tu nickname" required/>';
                                echo '</div>';

                                echo '<div class="campo-formulario">';
                                    echo '<div class="fila-label">';
                                        echo '<label for="password">Contraseña</label>';
                                    echo '</div>';
                                    echo '<input type="password" id="password" name="password" placeholder="••••••••" required/>';
                                echo '</div>';

                                echo '<input type="submit" value="Iniciar sesión" class="btn-guardar btn-bloque"/>';
                            echo '</form>';
                        ?>

                        <p class="texto-registro">
                            ¿No tienes cuenta? <a href="index.php?controlador=C_Usuario&metodo=mostrarRegistrarJugador">Regístrate</a>
                        </p>
                    </section>

                    <!-- Botón Volver -->
                    <a href="index.php" class="btn-atras"><span>&larr;</span>Volver</a>
                </div>
            </section>

        </main>
    </body>
</html>