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
        <title>Listado de Cartas</title>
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
                    <a href="index.php?controlador=C_Sala&metodo=mostrarCrearSala">Salas</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=listarUsuarios">Usuarios</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Cartas&metodo=inicio" class="activo">Categorías</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Dificultad&metodo=listarDificultades" class="activo">Dificultades</a>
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
                    <p class="migas">DASHBOARD / CATEGORÍAS / GESTIÓN DE CARTAS</p>
                    <h1>Cartas de la Categoría</h1>
                </div>
            </div>

            <!-- Tarjeta principal de la tabla -->
            <div class="tarjeta-tabla">

                <table class="tabla-datos">
                    <thead>
                        <tr>
                            <th class="col-id">ID</th>
                            <th>Nombre</th>
                            <th>Mensaje</th>
                            <th>Foto</th>
                            <th class="col-acciones" colspan="3">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php 
                            foreach ($datos as $fila){
                                echo "<tr>";
                                    echo "<td class='col-id'>".$fila['idCarta']."</td>";
                                    echo "<td>".$fila['nombre']."</td>";
                                    echo "<td>".$fila['mensaje']."</td>";
                                    echo "<td>".$fila['foto']."</td>";
                                    echo "<td class='col-acciones'>";
                                        echo "<div class='grupo-acciones'>";
                                            echo "<a href='index.php?controlador=C_Cartas&metodo=v_editarCarta&id=".$fila['idCarta']."' class='accion-btn editar'>Editar</a>";
                                            echo "<a href='index.php?controlador=C_Cartas&metodo=borrarCarta&id=".$fila['idCarta']."' class='accion-btn borrar'>Borrar</a>";
                                            echo "<a href='index.php?controlador=C_Cartas&metodo=verCartasOpuestas&id=".$fila['idCarta']."' class='accion-btn ver'>Ver Opuestas</a>";
                                        echo "</div>";
                                    echo "</td>";
                                echo "</tr>";
                            } 
                        ?>
                    </tbody>
                </table>

            </div>

            <!-- Volver a categorias -->
            <div class="botones-formulario">
                <a href="index.php?controlador=C_Cartas&metodo=inicio" class="btn-volver">Volver a Categorías</a>
            </div>

        </main>

    </body>
</html>
