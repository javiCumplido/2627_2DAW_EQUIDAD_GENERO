<?php
    //solo jugadores: los admins no se unen a salas
if (($_SESSION['admin'] ?? false) === true || !isset($_SESSION['id'])) {
    $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionJugador";
    require __DIR__ . '/v-acceso-denegado.php';
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Unirse a una sala</title>
        <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/salas.css">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <header>
            <div id="Icono">
                <a href="index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario">
                    <img src="img/Logotipo.png" alt="Logotipo Memory Equidad">
                </a>
            </div>
            <div class="acciones-auth">
                <div id="Perfil"><?php echo htmlspecialchars($_SESSION["nickname"] ?? ""); ?></div>
                <a href="index.php?controlador=C_Usuario&metodo=cerrarSesion" class="btn-auth-login">➜]</a>
            </div>
        </header>
        <hr id="Linea-Separadora">

        <main class="contenedor-formulario">
            <div class="tarjeta-formulario">
                <h1>UNIRSE A UNA SALA</h1>
                <p class="subtitulo-formulario">Escribe el código que te ha dado el profesor para jugar la partida de la sala.</p>

                <form action="index.php?controlador=C_Sala&metodo=unirseSala" method="POST">
                    <div class="campo-formulario">
                        <label for="codigo">Código de la sala:</label>
                        <input type="text" name="codigo" id="codigo" maxlength="6" autocomplete="off" class="texto-mayusculas" required>
                    </div>

                    <div class="botones-formulario">
                        <input type="submit" value="Jugar" class="btn-guardar">
                        <a href="index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario" class="btn-volver">Volver</a>
                    </div>
                </form>
            </div>
        </main>
    </body>
</html>
