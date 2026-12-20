<?php
    $sala = $datos['sala'] ?? null;
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    //impide entrar a un administrador en la vista de espera del alumno
    if (($_SESSION['admin'] ?? true) === true) {
        $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
        require __DIR__ . '/v_accesoDenegado.php';
        exit;
    }
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Memory Equidad - Sala de Espera</title>
        <link rel="stylesheet" href="../css/base.css">
        <link rel="stylesheet" href="../css/salas.css">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <main class="contenedor-formulario">
            <div class="tarjeta-formulario tarjeta-lobby">
                <div class="caja-pin">
                    <span class="etiqueta-pin">SALA</span>
                    <span class="codigo-pin"><?php echo htmlspecialchars($sala['codigo'] ?? ''); ?></span>
                </div>

                <h1>¡Te has unido a la sala!</h1>
                <p class="subtitulo-formulario">Esperando a que el profesor inicie la partida...</p>

                <div class="caja-estado-partida">
                    <span class="badge-estado-jugando">
                        <span class="punto-vivo"></span>
                        EN ESPERA
                    </span>
                </div>

                <a href="index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario" class="btn-volver btn-bloque">← Salir de la sala</a>
            </div>
        </main>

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