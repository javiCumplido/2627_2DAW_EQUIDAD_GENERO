<?php 
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if(($_SESSION['admin'] ?? false) !== true){
        $_SESSION["error"] = "No puedes acceder a esta página";
        $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario";
        require __DIR__ . '\v_error.php';
        exit;
    }
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Lobby de la Sala</title>
        <link rel="stylesheet" href="css/estilos.css">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <!-- Cabecera -->
        <header>

            <!-- Icono -->
            <div id="Icono">
                <a href="index.php?controlador=C_Usuario&metodo=mostrarHome"><img src="img/Logotipo.png" alt="Logotipo Memory Equidad"></a>
            </div>

            <!-- Botones -->
            <nav id="Botones">
                <!-- <div class="btn"> -->
                <!--     <a href="index.php?controlador=C_Usuario&metodo=mostrarHome">Inicio</a> -->
                <!-- </div> -->
                <div class="btn">
                    <a href="index.php?controlador=C_Sala&metodo=mostrarCrearSala">Salas</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=listarUsuarios" class="activo">Usuarios</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Cartas&metodo=inicio">Categorías</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Dificultad&metodo=listarDificultades">Dificultades</a>
                </div>
            </nav>

            <!-- Todo lo de usuario -->
            <div class="zona-usuario">
                <div id="Perfil">
                    <?php echo htmlspecialchars($_SESSION["nickname"] ?? "Invitado"); ?>
                </div>
            </div>
        </header>
        <main class="contenedor-formulario">
            <section class="tarjeta-formulario tarjeta-lobby">
                <h1>SALA DE ESPERA (PROFESOR)</h1>
                <p class="subtitulo-formulario">
                    Comparte este código PIN con tus alumnos para que se unan
                </p>

                <?php // Caja destacada con el código PIN de la sala ?>
                <div class="caja-pin">
                    <span class="etiqueta-pin">CÓDIGO DE SALA</span>
                    <div class="codigo-pin"><?php echo htmlspecialchars($datos['sala']['codigo']); ?></div>
                </div>

                <hr class="separador-lobby">

                <?php // Contador y listado dinámico de grupos conectados ?>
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
                                    <strong><?php echo htmlspecialchars($jugador['nombreGrupo']); ?></strong>
                                    <span class="nickname-jugador">(<?php echo htmlspecialchars($jugador['nickname']); ?>)</span>
                                </li>
                            <?php } ?>
                        <?php } ?>
                    </ul>
                </div>

                <?php // Formulario para arrancar la partida cuando haya grupos listos ?>
                <form action="index.php?controlador=C_Sala&metodo=iniciarPartida" method="POST">
                    <input type="hidden" name="idSala" value="<?php echo (int)$datos['sala']['idSala']; ?>">
                    <div class="botones-formulario">
                        <button type="submit" class="btn-guardar">Iniciar Partida</button>
                        <a href="index.php?controlador=C_Sala&metodo=mostrarCrearSala" class="btn-volver">Cancelar</a>
                    </div>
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
                                    lista.innerHTML = '<li class="item-jugador item-esperando">Esperando a que se unan los grupos...</li>';
                                } else {
                                    lista.innerHTML = data.jugadores.map(j =>
                                        `<li class="item-jugador"><strong>${j.nombreGrupo}</strong> <span class="nickname-jugador">(${j.nickname})</span></li>`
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
