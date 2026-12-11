<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Registrarse</title>
    </head>
    <body>
        <?php
            echo '<form action="index.php?controlador=C_Usuario&metodo=registrar" method="POST">';
                echo '<input type="email" name="email" placeholder="Correo"/>';
                echo '<input type="text" name="nombre" placeholder="Nombre"/>';
                echo '<input type="password" name="password" placeholder="Contraseña"/>';
                echo '<input type="password" name="repetir" placeholder="Confirmar contraseña"/>';
                echo '<input type="submit" value="Iniciar sesión"/>';
            echo '</form>';
        ?>
    </body>
</html>