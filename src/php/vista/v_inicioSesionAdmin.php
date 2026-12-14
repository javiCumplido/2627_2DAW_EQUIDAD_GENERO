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
        <main class="contenedor-formulario contenedor-login">
            <section class="tarjeta-formulario">
                <h1>Iniciar sesión</h1>
                <p class="subtitulo-formulario">
                    Hola de nuevo. Sigue donde lo dejaste.
                </p>

                <?php
                    echo '<form action="index.php?controlador=C_Usuario&metodo=iniciarSesionAdmin" method="POST">';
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

                <!-- Los admins no se registran, se registran como usuarios y un admin los habilita como admin desde gestión de usuarios -->
                <!-- <p class="texto-registro">
                    ¿No tienes cuenta? <a href="index.php?controlador=C_Usuario&metodo=mostrarRegistrar">Regístrate</a>
                </p> -->
                
            </section>
            <!-- Botón Volver -->
            <!-- Esto es simplemente un simbolo de atras no es nada raro -->
            <a href="index.php" class="btn-atras"><span>&larr;</span>Volver</a>
        </main>
    </body>
</html>