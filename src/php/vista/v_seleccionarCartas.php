<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Seleccionar Cartas</title>
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <h2>Seleccionar cartas para la partida</h2>
        <p>Debes seleccionar exactamente <strong><?php echo $datos['maxCartas']; ?></strong> cartas (<span id="contador">0</span>/<?php echo $datos['maxCartas']; ?>).</p>

        <?php if (empty($datos['cartas'])) { ?>
            <p>No hay cartas disponibles en esta categoría.</p>
            <a href="index.php?controlador=C_Sala&metodo=mostrarCrearSala">Volver</a>
        <?php } else { ?>
            <form id="formCartas" action="index.php?controlador=C_Sala&metodo=guardarSala" method="POST">
                <input type="hidden" name="idDificultad" value="<?php echo $datos['idDificultad']; ?>">
                <input type="hidden" name="idCategoria" value="<?php echo $datos['idCategoria']; ?>">

                <?php foreach ($datos['cartas'] as $carta) { ?>
                    <div>
                        <label>
                            <input type="checkbox" class="check-carta" name="cartas[]" value="<?php echo $carta['idCarta']; ?>">
                            <strong><?php echo htmlspecialchars($carta['nombre']); ?></strong>
                            <?php if (!empty($carta['mensaje'])) { ?>
                                - <?php echo htmlspecialchars($carta['mensaje']); ?>
                            <?php } ?>
                        </label>
                    </div>
                <?php } ?>

                <br>
                <input type="submit" value = "Crear Sala" id="btnCrear" >
                <a href="index.php?controlador=C_Sala&metodo=mostrarCrearSala">Cancelar</a>
            </form>

            <script>
                // AQUI JAVI TIENE Q PONER UN SCRIPT PARA Q NO TE DEJE SELECCIONAR MAS DE LOS Q PERMITE LA DIFICULTAD, DEJE UNA VARIABLE CON ESOS DATOS EN EL CONTROLADOR
            </script>
        <?php } ?>
    </body>
</html>