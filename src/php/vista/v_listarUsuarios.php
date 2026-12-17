<!-- Aquí no hace falta session_start() porque ya está iniciada en el controlador de usuario -->
<?php 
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
        <title>Listado de Usuarios</title>
        <link rel="stylesheet" href="css/estilos.css">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        
        <!-- Cabecera -->
        <header>

            <!-- Icono -->
            <div id="Icono">
                <a href="index.php?controlador=C_Usuario&metodo=mostrarHome"><img src="img/Logotipo.png" alt="Logotipo Memory Equidad"></a>
            </div>

            <!-- Botones -->
            <nav id="Botones">
                <!-- <div class="btn"> -->
                <!--     <a href="index.php?controlador=C_Usuario&metodo=mostrarHome">Inicio</a> -->
                <!-- </div> -->
                <div class="btn">
                    <a href="index.php?controlador=C_Sala&metodo=mostrarCrearSala">Salas</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=listarUsuarios" class="activo">Usuarios</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Cartas&metodo=inicio">Categorías</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Dificultad&metodo=listarDificultades">Dificultades</a>
                </div>
            </nav>

            <!-- Todo lo de usuario -->
            <div class="zona-usuario">
                <div id="Perfil">
                    <?php echo htmlspecialchars($_SESSION["nickname"] ?? "Invitado"); ?>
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

                <a href="index.php?controlador=C_Usuario&metodo=mostrarAnadirAdmin" class="btn-nuevo">+ Añadir Admin</a>
            </div>

            <!-- Tarjeta principal de la tabla -->
            <div class="tarjeta-tabla">

                <table class="tabla-datos">
                    <thead>
                        <tr>
                            <th class="col-id">ID</th>
                            <th>Nickname</th>
                            <th>Admin</th>
                            <th class="col-acciones" colspan="1">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        foreach ($datos as $fila) {
                            echo "<tr>";
                                echo "<td class='col-id'>" . $fila['idUsuario'] . "</td>";
                                echo "<td>" . $fila['nickname'] . "</td>";
                                // echo "<td>".$fila['mensaje']."</td>";
                            if ($fila['Admin'] == 1) {
                                echo "<td>Sí</td>";
                            } else {
                                echo "<td>No</td>";
                            }
                                echo "<td class='col-acciones'>";
                                    echo "<div class='grupo-acciones'>";
                                        echo "<a href='index.php?controlador=C_Usuario&metodo=borrarUsuario&id=" . $fila['idUsuario'] . "' class='accion-btn borrar'>Borrar</a>";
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
