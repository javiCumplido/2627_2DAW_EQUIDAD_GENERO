<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
    //solo permite entrar a administradores
if (($_SESSION['admin'] ?? false) !== true) {
    $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario";
    require __DIR__ . '/v_accesoDenegado.php';
    exit;
}
$tituloActivo = 'Categorias';
$tituloPagina = 'Listado de Cartas Opuestas';
require __DIR__ . '/_cabecera_admin.php';
?>

        <main class="contenedor">
            <div class="cabecera-seccion">
                <div>
                    <p class="migas">DASHBOARD / CATEGORÍAS / CARTAS / GESTIÓN DE OPUESTAS</p>
                    <h1>Cartas Opuestas</h1>
                </div>
                <div>
                    Total: <?php echo count($datos) ?>
                </div>
                <a href="index.php?controlador=C_Cartas&metodo=listarCartas" class="btn-nuevo">+ Añadir Carta Opuesta</a>
            </div>

            <!-- tabla con las cartas opuestas y enlaces para editar o borrar -->
            <div class="tarjeta-tabla">
                <table class="tabla-datos">
                    <thead>
                        <tr>
                            <th class="col-id">ID</th>
                            <th>Nombre</th>
                            <th>Mensaje</th>
                            <th>Foto</th>
                            <th class="col-acciones" colspan="2">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($datos as $fila) {
                            echo "<tr>";
                                echo "<td class='col-id'>" . $fila['id_carta_opuesta'] . "</td>";
                                echo "<td>" . $fila['nombre'] . "</td>";
                                echo "<td>" . $fila['mensaje'] . "</td>";
                                echo "<td>" . $fila['foto'] . "</td>";
                                echo "<td class='col-acciones'>";
                                    echo "<div class='grupo-acciones'>";
                                        echo "<a href='index.php?controlador=C_Cartas&metodo=v_editarCartaOpuesta&id=" . $fila['id_carta_opuesta'] . "' class='accion-btn editar'>Editar</a>";
                                        echo "<a href='index.php?controlador=C_Cartas&metodo=borrarCartaOpuesta&id=" . $fila['id_carta_opuesta'] . "' class='accion-btn borrar'>Borrar</a>";
                                    echo "</div>";
                                echo "</td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <div class="botones-formulario">
                <a href="index.php?controlador=C_Cartas&metodo=inicio" class="btn-volver">
                    Volver a Categorías
                </a>
            </div>
        </main>
    </body>
</html>
