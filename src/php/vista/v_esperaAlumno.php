<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Esperando inicio de partida</title>
</head>
<body>
    <h2>¡Te has unido a la sala <strong><?php echo htmlspecialchars($sala['codigo']); ?></strong>!</h2>
    <p>Esperando a que el profesor inicie la partida...</p>

    <script>
        const idSala = <?php echo (int)$sala['idSala']; ?>;

        setInterval(() => {
            fetch(`index.php?controlador=C_Sala&metodo=obtenerEstadoLobby&idSala=${idSala}`)
                .then(response => response.json())
                .then(data => {
                    if (data.estado === 'JUGANDO') {
                        window.location.href = `index.php?controlador=C_Juego&metodo=mostrarTablero&idSala=${idSala}`;
                    }
                })
                .catch(error => console.error('Error comprobando estado:', error));
        }, 3000);
    </script>
</body>
</html>