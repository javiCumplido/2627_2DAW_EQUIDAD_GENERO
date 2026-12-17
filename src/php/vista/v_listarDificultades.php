<?php 
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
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
        <title>Listado de Dificultades</title>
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
                <div class="btn">
                    <a href="index.php?controlador=C_Sala&metodo=mostrarCrearSala">Salas</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=listarUsuarios">Usuarios</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Cartas&metodo=inicio"">Categorías</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Dificultad&metodo=listarDificultades" class="activo">Dificultades</a>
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
                    <p class="migas">DASHBOARD / DIFICULTADES / GESTIÓN DE DIFICULTADES</p>
                    <h1>Dificultades</h1>
                </div>
            </div>

            <!-- Tarjeta principal de la tabla -->
            <div class="tarjeta-tabla">

                <table class="tabla-datos">
                    <thead>
                        <tr>
                            <th class="col-id">ID</th>
                            <th>Dificultad</th>
                            <th>Cuadrícula</th>
                            <th>Tiempo</th>
                            <th class="col-acciones" colspan="1">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        foreach ($datos as $fila) {
                            echo "<tr>";
                                echo "<td class='col-id'>" . $fila['idDificultad'] . "</td>";
                                echo "<td>" . $fila['nombre'] . "</td>";
                                echo "<td>".$fila['cuadricula']."</td>";
                                echo "<td>".$fila['tiempo']."</td>";
                                echo "<td class='col-acciones'>";
                                    echo "<div class='grupo-acciones'>";
                                        echo "<a href='index.php?controlador=C_Dificultad&metodo=v_modificarDificultad&id=" . $fila['idDificultad'] . "' class='accion-btn editar'>Editar</a>";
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
