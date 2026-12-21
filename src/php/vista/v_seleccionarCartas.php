<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (($_SESSION['admin'] ?? false) !== true) {
        $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario";
        require __DIR__ . '/v_accesoDenegado.php';
        exit;
    }
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Seleccionar Cartas</title>
        <link rel="icon" href="img/icono.png" type="image/png">
        <link rel="stylesheet" href="css/base.css">
        <link rel="stylesheet" href="css/salas.css">
    </head>
    <body>
        <div class="contenedor-formulario">
            <div class="tarjeta-formulario">
                <h1>Seleccionar cartas para la partida</h1>
                <p class="subtitulo-formulario">
                    Debes seleccionar exactamente <strong><?php echo (int)$datos['maxCartas']; ?></strong> cartas
                    <span class="badge-contador">(<span id="contador">0</span>/<?php echo (int)$datos['maxCartas']; ?>)</span>
                </p>

                <?php if (empty($datos['cartas'])) { ?>
                    <div class="tarjeta-mensaje">
                        <p class="subtitulo-formulario">No hay cartas disponibles en esta categoría.</p>
                        <a href="index.php?controlador=C_Sala&metodo=mostrarCrearSala" class="btn-volver">Volver</a>
                    </div>
                <?php } else { ?>
                    <form id="formCartas" action="index.php?controlador=C_Sala&metodo=guardarSala" method="POST">
                        <input type="hidden" name="idDificultad" value="<?php echo (int)$datos['idDificultad']; ?>">
                        <input type="hidden" name="idCategoria" value="<?php echo (int)$datos['idCategoria']; ?>">

                        <div class="lista-cartas-scroll">
                            <?php foreach ($datos['cartas'] as $carta) { ?>
                                <div class="item-carta">
                                    <label>
                                        <input type="checkbox" class="check-carta" name="cartas[]" value="<?php echo (int)$carta['idCarta']; ?>">
                                        <div class="info-carta">
                                            <strong><?php echo htmlspecialchars($carta['Nombre'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                            <?php if (!empty($carta['Mensaje'])) { ?>
                                                <span><?php echo htmlspecialchars($carta['Mensaje'], ENT_QUOTES, 'UTF-8'); ?></span>
                                            <?php } ?>
                                        </div>
                                    </label>
                                </div>
                            <?php } ?>
                        </div>

                        <div class="botones-formulario">
                            <input type="submit" value="Crear Sala" id="btnCrear" class="btn-guardar">
                            <a href="index.php?controlador=C_Sala&metodo=mostrarCrearSala" class="btn-volver">Cancelar</a>
                        </div>
                    </form>

                    <script>
                        document.addEventListener('DOMContentLoaded', () => {
                            const maxCartas = <?php echo (int)$datos['maxCartas']; ?>;
                            const checkboxes = document.querySelectorAll('.check-carta');
                            const contadorSpan = document.getElementById('contador');
                            const btnCrear = document.getElementById('btnCrear');
                            const formCartas = document.getElementById('formCartas');

                            btnCrear.disabled = true;

                            function actualizarEstado() {
                                const seleccionadas = document.querySelectorAll('.check-carta:checked').length;
                                contadorSpan.textContent = seleccionadas;
                                btnCrear.disabled = (seleccionadas !== maxCartas);

                                checkboxes.forEach(checkbox => {
                                    if (!checkbox.checked) {
                                        checkbox.disabled = (seleccionadas >= maxCartas);
                                    }
                                });
                            }

                            checkboxes.forEach(checkbox => {
                                checkbox.addEventListener('change', actualizarEstado);
                            });

                            formCartas.addEventListener('submit', (e) => {
                                const seleccionadas = document.querySelectorAll('.check-carta:checked').length;
                                if (seleccionadas !== maxCartas) {
                                    e.preventDefault();
                                    alert(`Debes seleccionar exactamente ${maxCartas} cartas.`);
                                }
                            });
                        });
                    </script>
                <?php } ?>
            </div>
        </div>
    </body>
</html>