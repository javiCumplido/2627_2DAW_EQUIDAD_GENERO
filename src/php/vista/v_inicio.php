<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>DASHBOARD</title>
    </head>
    <body>

        <h1>INICIO</h1>
        
        <table border="1" cellspacing="0">
            <tr>
                <?php
                    foreach($datos as $fila){
                       echo "<td value='".$fila['idCategoria']."'>".$fila['nombre']."</td>";
                    }
                ?>
            </tr>
        </table>
            
    
    </body>
</html>