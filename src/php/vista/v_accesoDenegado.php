<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Acceso restringido</title>
        <link rel="stylesheet" href="css/estilos.css"/>
    </head>
    <body>
        <main class="contenedor-formulario contenedor-login">
            <section class="tarjeta-formulario tarjeta-mensaje">
                <div class="icono-estado error">&#9940;</div>

                <h1>Acceso restringido</h1>
                <p class="subtitulo-formulario">
                    <?php
                        if(!empty($_SESSION["error"])){
                            echo $_SESSION["error"];
                            unset($_SESSION["error"]);
                        }else{
                            echo "No tienes permisos para acceder a esta página.";
                        }
                    ?>
                </p>

                <?php
                    $urlVolver = $_SESSION["urlVolver"] ?? "index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario";
                    unset($_SESSION["urlVolver"]);
                ?>
                <a href="<?php echo $urlVolver; ?>" class="btn-guardar btn-bloque enlace-boton">
                    Volver al inicio
                </a>
            </section>
        </main> 
    </body>
</html>