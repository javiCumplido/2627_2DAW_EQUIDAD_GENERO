<?php
$sala = $datos['sala'] ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sala de Espera</title>
</head>
<body>
    <h2>¡Te has unido a la sala <?php echo htmlspecialchars($sala['codigo'] ?? ''); ?>!</h2>
    <p>Esperando a que el profesor inicie la partida...</p>

    <script>
        const idSala = <?php echo (int)($sala['idSala'] ?? 0); ?>;

        setInterval(() => {
            if (!idSala) return;

            fetch(`index.php?controlador=C_Sala&metodo=obtenerEstadoLobby&idSala=${idSala}`)
                .then(res => res.json())
                .then(data => {
                    if (data.estado === 'JUGANDO') {
                        window.location.href = `index.php?controlador=C_Juego&metodo=mostrarTablero&idSala=${idSala}`;
                    }
                })
                .catch(err => console.error('Error comprobando estado:', err));
        }, 2000);
    </script>
</body>
</html>