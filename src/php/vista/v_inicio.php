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
        <title>DASHBOARD - Categorías</title>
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
                <!-- <div class="btn"> -->
                <!--     <a href="index.php?controlador=C_Usuario&metodo=mostrarHome">Inicio</a> -->
                <!-- </div> -->
                <div class="btn">
                    <a href="index.php?controlador=C_Sala&metodo=listarSalas">Salas</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=listarUsuarios">Usuarios</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Cartas&metodo=inicio" class="activo">Categorías</a>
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
                <div class="acciones-auth">
                    <a href="index.php?controlador=C_Usuario&metodo=cerrarSesion" class="btn-auth-login">Cerrar sesión</a>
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
                    <p class="migas">DASHBOARD / INICIO / GESTIÓN DE CATEGORÍAS</p>
                    <h1>Categorías de Juego</h1>
                </div>

                <a href="index.php?controlador=C_Cartas&metodo=v_guardarCategoria" class="btn-nuevo">+ Añadir Categoría / Carta</a>
            </div>

            <!-- Tarjeta principal de la tabla -->
            <div class="tarjeta-tabla">

                <!-- Tabla -->
                <table class="tabla-datos">
                    <thead>
                        <tr>
                            <th class="col-id">ID</th>
                            <th>Categoría</th>
                            <th class="col-acciones">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($datos as $fila) {
                            echo "<tr>";
                                echo "<td class='col-id'>" . $fila['idCategoria'] . "</td>";
                                echo "<td>" . $fila['nombre'] . "</td>";
                                echo "<td class='col-acciones'>";
                                    echo "<div class='grupo-acciones'>";
                                        echo "<a href='index.php?controlador=C_Cartas&metodo=verCartasCategoria&id=" . $fila['idCategoria'] . "' class='accion-btn ver'>Ver Cartas</a>";
                                        echo "<a href='index.php?controlador=C_Cartas&metodo=v_editarCategoria&id=" . $fila['idCategoria'] . "' class='accion-btn editar'>Editar</a>";
                                        echo "<a href='index.php?controlador=C_Cartas&metodo=borrarCategoria&id=" . $fila['idCategoria'] . "' class='accion-btn borrar'>Borrar</a>";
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
