<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Editar Carta</title>
    </head>
    <body>

        <h1>EDITAR CARTA</h1>
        <form action="index.php?controlador=C_Cartas&metodo=editarCarta" method="POST">

            <input type="hidden" name="idCarta" value="<?php echo $datos['idCarta']; ?>">
            <input type="hidden" name="idCategoria" value="<?php echo $datos['idCategoria']; ?>">

            <label for="nombre">Nombre: </label>
            <input type="text" name="nombre" id="nombre" value="<?php echo $datos['nombre']; ?>">
            </br></br>

            <label for="mensaje">Mensaje: </label>
            <input type="text" name="mensaje" id="mensaje" value="<?php echo $datos['mensaje']; ?>">
            </br></br>

            <label for="foto">Foto (URL): </label>
            <input type="text" name="foto" id="foto" value="<?php echo $datos['foto']; ?>">
            </br></br>

            <input type="submit" value="Guardar">
            </br></br>
            <a href="index.php?controlador=C_Cartas&metodo=verCartasCategoria&id=<?php echo $datos['idCategoria']; ?>">Volver</a>

        </form>
        
    </body>
</html>