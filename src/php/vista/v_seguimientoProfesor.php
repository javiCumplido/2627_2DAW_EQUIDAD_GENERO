<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Partida en curso</title>
</head>
<body>
    <h2>Partida en curso — Sala <?php echo htmlspecialchars($datos['sala']['codigo']); ?></h2>
    <p>Estado actual: <strong><?php echo htmlspecialchars($datos['sala']['estado']); ?></strong></p>

    <hr>

    <h3>Grupos participando (<?php echo count($datos['jugadores']); ?>):</h3>
    <ul>
        <?php foreach ($datos['jugadores'] as $jugador): ?>
            <li>
                <strong><?php echo htmlspecialchars($jugador['nombreGrupo']); ?></strong>
                (<?php echo htmlspecialchars($jugador['nickname']); ?>)
            </li>
        <?php endforeach; ?>
    </ul>

    <br>

    <form action="index.php?controlador=C_Sala&metodo=finalizarPartida" method="POST">
        <input type="hidden" name="idSala" value="<?php echo (int)$datos['sala']['idSala']; ?>">
        <button type="submit">Finalizar Partida</button>
    </form>
</body>
</html>