<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Memory Equidad - Sobre Nosotros</title>
        <link rel="stylesheet" href="css/estilos.css">
        <link rel="icon" href="img/icono.png" type="image/png">
        <!-- Esta vista sera activada al iniciar el index.php -->
    </head>
    <body>
        
        <header>
            <!-- Icono -->
            <div id="Icono">
                <a href="index.php?controlador=C_Sala&metodo=mostrarPerfil2">
                    <img src="img/Logotipo.png" alt="Logotipo Memory Equidad">
                </a>
            </div>

            <!-- Botones -->
            <nav id="Botones">
                <div class="btn">
                    <a href="index.php?controlador=C_Sala&metodo=mostrarPerfil2">Inicio</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarEstadisticas">Estadisticas</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarSobreNosotros" class="activo">Sobre nosotros</a>
                </div>
            </nav>

            <!-- Botones de inicio de sesión / registro -->
            <div class="acciones-auth">
                <a href="index.php?controlador=C_Usuario&metodo=mostrarInicioSesionJugador" class="btn-auth-login">Iniciar sesión</a>
                <a href="index.php?controlador=C_Usuario&metodo=mostrarRegistrarJugador" class="btn-auth-registro">Registrarse</a>
            </div>
        </header>

        <hr id="Linea-Separadora">

    </body>
</html>