<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Editar Categoria</title>
    </head>
    <body>

        <h1>EDITAR CATEGORIA</h1>
        <form action="index.php?controlador=C_Cartas&metodo=editarCategoria" method="POST">

            <input type="hidden" name="idCategoria" value="<?php echo $datos['idCategoria']; ?>">

            <label for="categoria">Nombre: </label>
            <input type="text" name="categoria" id="categoria" value="<?php echo $datos['nombre']; ?>">
            </br></br>

            <input type="submit" value="Guardar">
            </br></br>
            <a href='index.php?controlador=C_Cartas&metodo=inicio'>Volver</a>

        </form>
        
    </body>
</html>