<?php 
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    //solo permite entrar a administradores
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
        <title>Partida en curso</title>
        <link rel="stylesheet" href="../css/base.css">
        <link rel="stylesheet" href="../css/salas.css">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <header>
            <div id="Icono">
                <a href="index.php?controlador=C_Cartas&metodo=inicio">
                    <img src="img/Logotipo.png" alt="Logotipo Memory Equidad">
                </a>
            </div>

            <nav id="Botones">
                <div class="btn">
                    <a href="index.php?controlador=C_Sala&metodo=listarSalas" class="activo">Salas</a>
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
                    <?php echo htmlspecialchars($_SESSION["nickname"] ?? "Invitado"); ?>
                </div>
                <a href="index.php?controlador=C_Usuario&metodo=cerrarSesion" class="btn-auth-login">➜]</a>
            </div>
        </header>

        <hr id="Linea-Separadora">

        <main class="contenedor-formulario">
            <section class="tarjeta-formulario tarjeta-lobby">
                <h1>PARTIDA EN CURSO</h1>
                <p class="subtitulo-formulario">
                    Sala <strong class="codigo-sala-texto"><?php echo htmlspecialchars($datos['sala']['codigo']); ?></strong>
                </p>

                <!-- muestra el estado actual de la sala -->
                <div class="caja-estado-partida">
                    <span class="etiqueta-pin">ESTADO ACTUAL</span>
                    <span class="badge-estado-jugando">
                        <span class="punto-vivo"></span>
                        <?php echo htmlspecialchars($datos['sala']['estado']); ?>
                    </span>
                </div>

                <hr class="separador-lobby">

                <!-- listado de grupos conectados en esta partida -->
                <div class="bloque-jugadores">
                    <h2 class="titulo-grupos">
                        Grupos participando
                        <span class="badge-contador">(<?php echo count($datos['jugadores']); ?>)</span>
                    </h2>

                    <ul class="lista-jugadores">
                        <?php if (empty($datos['jugadores'])) { ?>
                            <li class="item-jugador item-esperando">No hay grupos participando en esta sala.</li>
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

                <!-- boton para cerrar y finalizar la partida -->
                <form action="index.php?controlador=C_Sala&metodo=finalizarPartida" method="POST">
                    <input type="hidden" name="idSala" value="<?php echo (int)$datos['sala']['idSala']; ?>">
                    <div class="botones-formulario">
                        <button type="submit" class="btn-finalizar">Finalizar Partida</button>
                    </div>
                </form>

                <a href="index.php?controlador=C_Sala&metodo=listarSalas" class="btn-volver btn-bloque">← Volver a salas</a>
            </section>
        </main>
    </body>
</html>