<?php 
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    //solo permite entrar a administradores
    if(($_SESSION['admin'] ?? false) !== true){
        $_SESSION["error"] = "No puedes acceder a esta página";
        $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario";
        require __DIR__ . '\v_error.php';
        exit;
    }
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Guardado de Cartas Opuestas</title>
        <link rel="stylesheet" href="css/estilos.css">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <main class="contenedor-formulario">
            <div class="tarjeta-formulario">
                <h1>GUARDADO DE CARTAS OPUESTAS</h1>
                <p class="subtitulo-formulario">Introduce los datos de la carta opuesta</p>

                <!-- formulario para añadir la carta opuesta vinculada a una normal -->
                <form action="index.php?controlador=C_Cartas&metodo=guardarCartasOpuestas" method="POST">

                    <div class="campo-formulario">
                        <label for="carta">Carta:</label>
                        <select name="carta" id="carta">
                            <?php
                                //muestra todas las cartas normales en el desplegable
                                foreach($datos as $fila){
                                    echo "<option value='".$fila['idCarta']."'>".$fila['nombre']."</option>";
                                }
                            ?>
                        </select>
                    </div>

                    <div class="campo-formulario">
                        <label for="nombre">Nombre:</label>
                        <input type="text" name="nombre" id="nombre">
                    </div>

                    <div class="campo-formulario">
                        <label for="mensaje">Mensaje:</label>
                        <input type="text" name="mensaje" id="mensaje">
                    </div>

                    <div class="campo-formulario">
                        <label for="foto">Foto (URL):</label>
                        <input type="text" name="foto" id="foto">
                    </div>

                    <div class="botones-formulario">
                        <input type="submit" value="Guardar" class="btn-guardar">
                        <a href="index.php?controlador=C_Cartas&metodo=inicio" class="btn-volver">Volver</a>
                    </div>
                </form>
            </div>
        </main>
    </body>
</html>