<?php
    //solo permite entrar a administradores
if (($_SESSION['admin'] ?? false) !== true) {
    $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionAdmin";
    require __DIR__ . '/v-acceso-denegado.php';
    exit;
}
$tituloActivo = 'Partidas';
$tituloPagina = (int) ($datos['idPartida'] ?? 0) > 0 ? 'Editar partida' : 'Seleccionar cartas';
require __DIR__ . '/cabecera-admin.php';
?>
    <main class="contenedor">
        <div class="cabecera-seccion">
            <div>
                <p class="migas">DASHBOARD / PARTIDAS / <?php echo (int) ($datos['idPartida'] ?? 0) > 0 ? 'EDITAR PARTIDA' : 'NUEVA PARTIDA'; ?> / CARTAS</p>
                <h1>Selecciona <?php echo (int) $datos['parejas']; ?> cartas</h1>
            </div>
            <div>
                Partida: <strong><?php echo htmlspecialchars($datos['nombre']); ?></strong>
                &nbsp;|&nbsp; Seleccionadas: <span id="contadorCartas"><?php echo count($datos['cartasElegidas'] ?? []); ?></span> / <?php echo (int) $datos['parejas']; ?>
            </div>
        </div>

        <form action="index.php?controlador=C_PartidasPersonalizadas&metodo=guardarPartida" method="POST" id="formCartas">
            <input type="hidden" name="nombre" value="<?php echo htmlspecialchars($datos['nombre']); ?>">
            <input type="hidden" name="descripcion" value="<?php echo htmlspecialchars($datos['descripcion']); ?>">
            <input type="hidden" name="idCategoria" value="<?php echo (int) $datos['idCategoria']; ?>">
            <input type="hidden" name="idDificultad" value="<?php echo (int) $datos['idDificultad']; ?>">
            <input type="hidden" name="idPartida" value="<?php echo (int) ($datos['idPartida'] ?? 0); ?>">
            <input type="hidden" name="idAdmin" value="<?php echo (int) ($datos['idAdminNuevo'] ?? 0); ?>">

            <div class="tarjeta-tabla">
                <table class="tabla-datos">
                    <thead>
                        <tr>
                            <th class="col-id">ID</th>
                            <th>Carta</th>
                            <th>Mensaje</th>
                            <th class="col-acciones">Elegir</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($datos['cartas'] as $carta) : ?>
                        <tr>
                            <td class="col-id"><?php echo (int) $carta['id_carta']; ?></td>
                            <td><?php echo htmlspecialchars($carta['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($carta['mensaje']); ?></td>
                            <td class="col-acciones">
                                <input type="checkbox" name="cartas[]" value="<?php echo (int) $carta['id_carta']; ?>" class="carta-elegida"<?php echo in_array((int) $carta['id_carta'], $datos['cartasElegidas'] ?? [], true) ? ' checked' : ''; ?>>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="botones-formulario">
                <input type="submit" value="Guardar partida" class="btn-guardar" id="btnGuardar">
                <a href="index.php?controlador=C_PartidasPersonalizadas&metodo=<?php echo (int) ($datos['idPartida'] ?? 0) > 0 ? 'mostrarEditarPartida&idPartida=' . (int) $datos['idPartida'] : 'mostrarCrearPartida'; ?>" class="btn-volver">Volver</a>
            </div>
        </form>
    </main>

    <script>
        (function () {
            const max = <?php echo (int) $datos['parejas']; ?>;
            const cajas = Array.from(document.querySelectorAll(".carta-elegida"));
            const contador = document.getElementById("contadorCartas");
            const boton = document.getElementById("btnGuardar");

            function actualizar() {
                const marcadas = cajas.filter((c) => c.checked);
                contador.textContent = marcadas.length;
                boton.disabled = marcadas.length !== max;
                cajas.forEach((c) => { c.disabled = !c.checked && marcadas.length >= max; });
            }

            cajas.forEach((c) => c.addEventListener("change", actualizar));
            actualizar();
        })();
    </script>
</body>
</html>
