<?php
    $sala = $datos['sala'] ?? null;
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    //impide entrar a un administrador en la vista de espera del alumno
    if(($_SESSION['admin'] ?? false) === true){
        $_SESSION["error"] = "No puedes acceder a esta página";
        $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
        require __DIR__ . '\v_error.php';
        exit;
    }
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

            //consulta cada 2 segundos si el profesor ha cambiado la sala a estado JUGANDO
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