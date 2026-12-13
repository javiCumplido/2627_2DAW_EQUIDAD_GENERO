<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Registrarse</title>
        <link rel="stylesheet" href="css/estilos.css"/>
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <main class="contenedor-formulario contenedor-login">
            <section class="tarjeta-formulario">
                <h1>Crear cuenta</h1>
                <p class="subtitulo-formulario">
                    Únete ahora y empieza a jugar.
                </p>

                <?php
                    echo '<form action="index.php?controlador=C_Usuario&metodo=registrar" method="POST">';
                        echo '<div class="campo-formulario">';
                            echo '<label for="nickname">Nombre de usuario</label>';
                            echo '<input type="text" id="nickname" name="nickname" placeholder="Introduce tu nickname" required/>';
                        echo '</div>';

                        echo '<div class="campo-formulario">';
                            echo '<label for="password">Contraseña</label>';
                            echo '<input type="password" id="password" name="password" placeholder="••••••••" required/>';
                        echo '</div>';

                        echo '<div class="campo-formulario">';
                            echo '<label for="repetir">Confirmar contraseña</label>';
                            echo '<input type="password" id="repetir" name="repetir" placeholder="••••••••" required/>';
                        echo '</div>';

                        echo '<input type="submit" value="Registrarse" class="btn-guardar btn-bloque"/>';
                    echo '</form>';
                ?>

                <p class="texto-registro">
                    ¿Ya tienes cuenta? <a href="index.php?controlador=C_Usuario&metodo=mostrarIniciarSesion">Inicia sesión</a>
                </p>
            </section>
            <!-- Botón Volver -->
            <!-- Esto es simplemente un simbolo de atras no es nada raro -->
            <a href="index.php" class="btn-atras"><span>&larr;</span>Volver</a>

        </main>
    </body>
</html>