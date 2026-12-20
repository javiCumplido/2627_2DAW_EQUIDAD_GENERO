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
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Lobby de la Sala</title>
        <link rel="stylesheet" href="css/base.css">
        <link rel="stylesheet" href="css/salas.css">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <header>
            <div id="Icono">
                <a href="index.php?controlador=C_Usuario&metodo=mostrarHome"><img src="img/Logotipo.png" alt="Logotipo Memory Equidad"></a>
            </div>

            <nav id="Botones">
                <div class="btn">
                    <a href="index.php?controlador=C_Sala&metodo=listarSalas">Salas</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=listarUsuarios">Usuarios</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Cartas&metodo=inicio">Categorías</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Dificultad&metodo=listarDificultades">Dificultades</a>
                </div>
            </nav>

            <div class="acciones-auth">
                <div id="Perfil">
                    <?php echo htmlspecialchars($_SESSION["nickname"] ?? "Invitado", ENT_QUOTES, 'UTF-8'); ?>
                </div>
            </div>
        </header>

        <main class="contenedor-formulario">
            <section class="tarjeta-formulario tarjeta-lobby">
                <h1>SALA DE ESPERA (PROFESOR)</h1>
                <p class="subtitulo-formulario">
                    Comparte este código PIN con tus alumnos para que se unan
                </p>

                <div class="caja-pin">
                    <span class="etiqueta-pin">CÓDIGO DE SALA</span>
                    <div class="codigo-pin"><?php echo htmlspecialchars($datos['sala']['codigo'], ENT_QUOTES, 'UTF-8'); ?></div>
                </div>

                <hr class="separador-lobby">

                <div class="bloque-jugadores">
                    <h2 class="titulo-grupos">
                        Grupos conectados
                        <span class="badge-contador">(<span id="contador-jugadores"><?php echo count($datos['jugadores']); ?></span>)</span>
                    </h2>

                    <ul id="lista-jugadores" class="lista-jugadores">
                        <?php if (empty($datos['jugadores'])) { ?>
                            <li class="item-jugador item-esperando">Esperando a que se unan los grupos...</li>
                        <?php } else { ?>
                            <?php foreach ($datos['jugadores'] as $jugador) { ?>
                                <li class="item-jugador">
                                    <strong><?php echo htmlspecialchars($jugador['nombreGrupo'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                    <span class="nickname-jugador">(<?php echo htmlspecialchars($jugador['nickname'], ENT_QUOTES, 'UTF-8'); ?>)</span>
                                </li>
                            <?php } ?>
                        <?php } ?>
                    </ul>
                </div>

                <form action="index.php?controlador=C_Sala&metodo=iniciarPartida" method="POST">
                    <input type="hidden" name="idSala" value="<?php echo (int)$datos['sala']['idSala']; ?>">
                    <div class="botones-formulario">
                        <button type="submit" class="btn-guardar">Iniciar Partida</button>
                        <a href="index.php?controlador=C_Sala&metodo=listarSalas" class="btn-volver">Cancelar</a>
                    </div>
                </form>

                <script>
                    const idSala = <?php echo (int)$datos['sala']['idSala']; ?>;

                    function escapeHtml(str) {
                        return String(str ?? '')
                            .replace(/&/g, '&amp;')
                            .replace(/</g, '&lt;')
                            .replace(/>/g, '&gt;')
                            .replace(/"/g, '&quot;')
                            .replace(/'/g, '&#039;');
                    }

                    setInterval(() => {
                        fetch(`index.php?controlador=C_Sala&metodo=obtenerEstadoLobby&idSala=${idSala}`)
                            .then(response => response.json())
                            .then(data => {
                                const lista = document.getElementById('lista-jugadores');
                                const contador = document.getElementById('contador-jugadores');

                                contador.textContent = data.jugadores.length;

                                if (data.jugadores.length === 0) {
                                    lista.innerHTML = '<li class="item-jugador item-esperando">Esperando a que se unan los grupos...</li>';
                                } else {
                                    lista.innerHTML = data.jugadores.map(j =>
                                        `<li class="item-jugador"><strong>${escapeHtml(j.nombreGrupo)}</strong> <span class="nickname-jugador">(${escapeHtml(j.nickname)})</span></li>`
                                    ).join('');
                                }
                            })
                            .catch(error => console.error('Error al actualizar lobby:', error));
                    }, 3000);
                </script>
            </section>
        </main>
    </body>
</html>