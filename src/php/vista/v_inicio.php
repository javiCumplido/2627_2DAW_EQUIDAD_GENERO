<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>DASHBOARD - Inicio</title>
    </head>
    <body>

        <h1>INICIO</h1>
        <p>
            <a href="index.php?controlador=C_Cartas&metodo=v_guardarCategoria">+ Añadir Categoria / Carta / Carta Opuesta</a>
        </p>
        <table border="1" cellspacing="0" cellpadding="8">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Categoría</th>
                    <th colspan="3">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    foreach ($datos as $fila){
                        echo "<tr>";
                            echo "<td align='center'>".$fila['idCategoria']."</td>";
                            echo "<td>".$fila['nombre']."</td>";
                            echo "<td align='center'>";
                                echo "<a href='index.php?controlador=C_Cartas&metodo=v_editarCategoria&id=".$fila['idCategoria']."'>Editar</a>";                          
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<a href='index.php?controlador=C_Cartas&metodo=borrarCategoria&id=".$fila['idCategoria']."'>Borrar</a>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<a href='index.php?controlador=C_Cartas&metodo=verCartasCategoria&id=".$fila['idCategoria']."'>Ver Cartas</a>";                            
                            echo "</td>";
                        echo "</tr>";
                    } 
                ?>
            </tbody>
        </table>
    </body>
</html>