<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
    //solo permite entrar a administradores
if (($_SESSION['admin'] ?? false) !== true) {
    $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario";
    require __DIR__ . '\v_accesoDenegado.php';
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
        <header>
            <div id="Icono">
                <a><img src="img/Logotipo.png" alt="Logotipo Memory Equidad"></a>
            </div>

            <nav id="Botones">
                <div class="btn">
                    <a href="index.php?controlador=C_PartidasPersonalizadas&metodo=mostrarListarPartidasPersonalizadas" class="activo">Partidas</a>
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

            <div class="acciones-auth">
                <div id="Perfil">
                    <?php echo htmlspecialchars($_SESSION["nickname"] ?? "Invitado"); ?>
                </div>
                <a href="index.php?controlador=C_Usuario&metodo=cerrarSesion" class="btn-auth-login">➜]</a>
            </div>
        </header>

        <hr id="Linea-Separadora">

        <main class="contenedor">
            <div class="cabecera-seccion">
                <div>
                    <p class="migas">DASHBOARD / CATEGORÍAS / GESTIÓN DE CARTAS</p>
                    <h1>Cartas de la Categoría</h1>
                </div>
                <div>
                    Total: <?php echo count($datos) ?>
                </div>
                <a href="index.php?controlador=C_Cartas&metodo=listarCategorias" class="btn-nuevo">+ Añadir Carta</a>
            </div>

            <!-- tabla con las cartas normales y sus acciones -->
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
                        foreach ($datos as $fila) {
                            echo "<tr>";
                                echo "<td class='col-id'>" . $fila['idCarta'] . "</td>";
                                echo "<td>" . $fila['Nombre'] . "</td>";
                                echo "<td>" . $fila['Mensaje'] . "</td>";
                                echo "<td>" . $fila['Foto'] . "</td>";
                                echo "<td class='col-acciones'>";
                                    echo "<div class='grupo-acciones'>";
                                        echo "<a href='index.php?controlador=C_Cartas&metodo=v_editarCarta&id=" . $fila['idCarta'] . "' class='accion-btn editar'>Editar</a>";
                                        echo "<a href='index.php?controlador=C_Cartas&metodo=borrarCarta&id=" . $fila['idCarta'] . "' class='accion-btn borrar'>Borrar</a>";
                                        echo "<a href='index.php?controlador=C_Cartas&metodo=verCartasOpuestas&id=" . $fila['idCarta'] . "' class='accion-btn ver'>Ver Opuestas</a>";
                                    echo "</div>";
                                echo "</td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <div class="botones-formulario">
                <a href="index.php?controlador=C_Cartas&metodo=inicio" class="btn-volver">Volver a Categorías</a>
            </div>
        </main>
    </body>
</html>
