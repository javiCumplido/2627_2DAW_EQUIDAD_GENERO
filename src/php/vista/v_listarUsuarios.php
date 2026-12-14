<!-- Aquí no hace falta session_start() porque ya está iniciada en el controlador de usuario -->

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Listado de Usuarios</title>
        <link rel="stylesheet" href="css/estilos.css">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <!-- Cabecera -->
        <header>

            <!-- Icono -->
            <div id="Icono">
                <a href=""><img src="img/Logotipo.png" alt="Logotipo Memory Equidad"></a>
            </div>

            <!-- Botones -->
            <nav id="Botones">
                <div class="btn">
                    <a href="">Inicio</a>
                </div>
                <div class="btn">
                    <a href="">Estadísticas</a>
                </div>
                <div class="btn">
                    <a href="">Historial</a>
                </div>
                <div class="btn">
                    <a href="" class="activo">Categorías</a>
                </div>
            </nav>

            <!-- Todo lo de usuario, tenemos que meter el avatar tambien que no lo he metido -->
            <div class="zona-usuario">
                <div id="Perfil">
                    <?php echo $_SESSION["nickname"]; ?>
                </div>
            </div>
        </header>

        <!-- Linea del medio -->
        <hr id="Linea-Separadora">

        <!-- Main -->
        <main class="contenedor">

            <!-- Cabecera del contenido -->
            <div class="cabecera-seccion">
                <div>
                    <p class="migas">DASHBOARD / USUARIOS / GESTIÓN DE USUARIOS</p>
                    <h1>Usuarios</h1>
                </div>
            </div>

            <!-- Tarjeta principal de la tabla -->
            <div class="tarjeta-tabla">

                <table class="tabla-datos">
                    <thead>
                        <tr>
                            <th class="col-id">ID</th>
                            <th>Nickname</th>
                            <th>Admin</th>
                            <th class="col-acciones" colspan="2">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php 
                            foreach ($datos as $fila){
                                echo "<tr>";
                                    echo "<td class='col-id'>".$fila['idUsuario']."</td>";
                                    echo "<td>".$fila['nickname']."</td>";
                                    // echo "<td>".$fila['mensaje']."</td>";
                                    if($fila['Admin']==1){
                                        echo "<td>Sí</td>";
                                    }else{
                                        echo "<td>No</td>";
                                    }
                                    echo "<td class='col-acciones'>";
                                        echo "<div class='grupo-acciones'>";
                                            echo "<a href='index.php?controlador=C_Usuario&metodo=hacerAdmin&id=".$fila['idUsuario']."' class='accion-btn editar'>Hacer admin</a>";
                                            echo "<a href='index.php?controlador=C_Usuario&metodo=borrarUsuario&id=".$fila['idUsuario']."' class='accion-btn borrar'>Borrar</a>";  
                                        echo "</div>";
                                    echo "</td>";
                                echo "</tr>";
                            } 
                        ?>
                    </tbody>
                </table>

            </div>

        </main>

    </body>
</html>
