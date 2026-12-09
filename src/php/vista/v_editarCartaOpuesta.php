<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Editar Carta Opuesta</title>
    </head>
    <body>

        <!-- Titulo -->
        <h1>EDITAR CARTA OPUESTA</h1>
        <form action="index.php?controlador=C_Cartas&metodo=editarCartaOpuesta" method="POST">

            <!-- Ids que necesita para mostrar el listado  -->
            <input type="hidden" name="idCartaOpuesta" value="<?php echo $datos['idCartaOpuesta']; ?>">
            <input type="hidden" name="idCarta" value="<?php echo $datos['idCarta']; ?>">

            <!-- Nombre  -->
            <label for="nombre">Nombre: </label>
            <input type="text" name="nombre" id="nombre" value="<?php echo $datos['nombre']; ?>">
            </br></br>

            <!-- Mensaje -->
            <label for="mensaje">Mensaje: </label>
            <input type="text" name="mensaje" id="mensaje" value="<?php echo $datos['mensaje']; ?>">
            </br></br>

            <!-- Foto, luego veremos como metemos esta informacion en la base de datos por el tema de los archivos por url y demas -->
            <label for="foto">Foto (URL): </label>
            <input type="text" name="foto" id="foto" value="<?php echo $datos['foto']; ?>">
            </br></br>

            <input type="submit" value="Guardar">
            </br></br>
            <a href="index.php?controlador=C_Cartas&metodo=verCartasOpuestas&id=<?php echo $datos['idCarta']; ?>">Volver</a>

        </form>
        
    </body>
</html>