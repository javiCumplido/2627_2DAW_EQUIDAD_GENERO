<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lobby de la Sala</title>
</head>
<body>
    <h2>Sala de Espera (Profesor)</h2>

    <div>
        <p>Comparte este código PIN con tus alumnos para que se unan:</p>
        <h1><?php echo htmlspecialchars($datos['sala']['codigo']); ?></h1>
    </div>

    <hr>

    <h3>Grupos conectados (<span id="contador-jugadores"><?php echo count($datos['jugadores']); ?></span>):</h3>
    <ul id="lista-jugadores">
        <?php if (empty($datos['jugadores'])): ?>
            <li>Esperando a que se unan los grupos...</li>
        <?php else: ?>
            <?php foreach ($datos['jugadores'] as $jugador): ?>
                <li>
                    <strong><?php echo htmlspecialchars($jugador['nombreGrupo']); ?></strong>
                    (<?php echo htmlspecialchars($jugador['nickname']); ?>)
                </li>
            <?php endforeach; ?>
        <?php endif; ?>
    </ul>

    <br>

    <form action="index.php?controlador=C_Sala&metodo=iniciarPartida" method="POST">
        <input type="hidden" name="idSala" value="<?php echo (int)$datos['sala']['idSala']; ?>">
        <button type="submit">Iniciar Partida</button>
    </form>

    <script>
        const idSala = <?php echo (int)$datos['sala']['idSala']; ?>;

        setInterval(() => {
            fetch(`index.php?controlador=C_Sala&metodo=obtenerEstadoLobby&idSala=${idSala}`)
                .then(response => response.json())
                .then(data => {
                    const lista = document.getElementById('lista-jugadores');
                    const contador = document.getElementById('contador-jugadores');

                    contador.textContent = data.jugadores.length;

                    if (data.jugadores.length === 0) {
                        lista.innerHTML = '<li>Esperando a que se unan los grupos...</li>';
                    } else {
                        lista.innerHTML = data.jugadores.map(j =>
                            `<li><strong>${j.nombreGrupo}</strong> (${j.nickname})</li>`
                        ).join('');
                    }
                })
                .catch(error => console.error('Error al actualizar lobby:', error));
        }, 3000);
    </script>
</body>
</html>