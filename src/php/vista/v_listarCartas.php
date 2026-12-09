<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Listado de Cartas</title>
    </head>
    <body>

        <h1>CARTAS DE LA CATEGORIA</h1>
        <p>
            <a href="index.php?controlador=C_Cartas&metodo=inicio">Volver a Categorias</a>
        </p>

        <table border="1" cellspacing="0" cellpadding="8">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Mensaje</th>
                    <th>Foto</th>
                    <th colspan="3">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    foreach ($datos as $fila){
                        echo "<tr>";
                            echo "<td align='center'>".$fila['idCarta']."</td>";
                            echo "<td>".$fila['nombre']."</td>";
                            echo "<td>".$fila['mensaje']."</td>";
                            echo "<td>".$fila['foto']."</td>";
                            echo "<td align='center'>";
                                echo "<a href='index.php?controlador=C_Cartas&metodo=v_editarCarta&id=".$fila['idCarta']."'>Editar</a>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<a href='index.php?controlador=C_Cartas&metodo=borrarCarta&id=".$fila['idCarta']."'>Borrar</a>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<a href='index.php?controlador=C_Cartas&metodo=verCartasOpuestas&id=".$fila['idCarta']."'>Ver Opuestas</a>";
                            echo "</td>";
                        echo "</tr>";
                    } 
                ?>
            </tbody>
        </table>

    </body>
</html>