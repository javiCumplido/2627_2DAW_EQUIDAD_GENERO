<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Guardado de Cartas</title>
    </head>
    <body>
        <form action="index.php?controlador=C_Cartas&metodo=guardarCartas" method="POST">
            
            <!-- Titulo -->
            <h1>GUARDADO DE CARTAS</h1>

            <!-- Categoria a seleccionar -->
            <label for="categoria">Categorias: </label>
            <select name="categoria" id="categoria">
                <?php
                    //Bucle para mostrar todas las filas de la tabla categorias en el select
                    foreach($datos as $fila){
                        echo "<option value='".$fila['idCategoria']."'>".$fila['nombre']."</option>";
                    }
                ?>
            </select>
            </br></br>

            <!-- Nombre de la categoria -->
            <label for="nombre">Nombre: </label>
            <input type="text" name="nombre"/>
            </br></br>

            <!-- Mensaje -->
            <label for="mensaje">Mensaje: </label>
            <input type="text" name="mensaje"/>
            </br></br>

            <!-- Foto (URL) -->
            <label for="foto">Foto(URL): </label>
            <input type="text" name="foto"/>
            </br></br>

            <!-- Boton enviar -->
            <input type="submit" value="Guardar">
            </br></br>
            <a href='index.php?controlador=C_Cartas&metodo=vista_guardarCategoria'>Volver</a>
                    
        </form>
    </body>
</html>