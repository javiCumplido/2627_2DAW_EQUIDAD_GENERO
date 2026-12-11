<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Editar Carta</title>
        <link rel="stylesheet" href="css/estilos.css">
        <link rel="icon" type="image/png" href="img/icono.png">
    </head>
    <body>

        <!-- Main -->
        <main class="contenedor-formulario">
            <div class="tarjeta-formulario">

                <!-- Titulo y subtitulo -->
                <h1>EDITAR CARTA</h1>
                <p class="subtitulo-formulario">Modifica los datos de esta carta</p>
                
                <!-- Formulario -->
                <form action="index.php?controlador=C_Cartas&metodo=editarCarta" method="POST">

                    <input type="hidden" name="idCarta" value="<?php echo $datos['idCarta']; ?>">
                    <input type="hidden" name="idCategoria" value="<?php echo $datos['idCategoria']; ?>">

                    <div class="campo-formulario">
                        <label for="nombre">Nombre:</label>
                        <input type="text" name="nombre" id="nombre" value="<?php echo $datos['nombre']; ?>">
                    </div>

                    <div class="campo-formulario">
                        <label for="mensaje">Mensaje:</label>
                        <input type="text" name="mensaje" id="mensaje" value="<?php echo $datos['mensaje']; ?>">
                    </div>

                    <div class="campo-formulario">
                        <label for="foto">Foto (URL):</label>
                        <input type="text" name="foto" id="foto" value="<?php echo $datos['foto']; ?>">
                    </div>

                    <div class="botones-formulario">
                        <input type="submit" value="Guardar" class="btn-guardar">
                        <a href="index.php?controlador=C_Cartas&metodo=verCartasCategoria&id=<?php echo $datos['idCategoria']; ?>" class="btn-volver">Volver</a>
                    </div>
                    
                </form>
            </div>
        </main>
    </body>
</html>