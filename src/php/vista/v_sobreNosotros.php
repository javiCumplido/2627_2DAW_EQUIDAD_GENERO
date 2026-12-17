<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $logueado = !empty($_SESSION['nickname']);
    //impide entrar a un administrador en esta vista publica de jugadores
    if (($_SESSION['admin'] ?? false) === true) {
        $_SESSION["error"] = "No puedes acceder a esta página";
        $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
        require __DIR__ . '/v_error.php';
        exit;
    }
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Memory Equidad - Sobre Nosotros</title>
        <link rel="stylesheet" href="css/estilos.css">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <header>
            <div id="Icono">
                <a href="index.php?controlador=C_Usuario&metodo=<?php echo $logueado ? 'mostrarHomeUsuario' : 'mostrarHome'; ?>">
                    <img src="img/Logotipo.png" alt="Logotipo Memory Equidad">
                </a>
            </div>

            <nav id="Botones">
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=<?php echo $logueado ? 'mostrarHomeUsuario' : 'mostrarHome'; ?>">Inicio</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarEstadisticas">Estadísticas</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarSobreNosotros" class="activo">Sobre nosotros</a>
                </div>
            </nav>

            <?php if ($logueado): ?>
                <div class="acciones-auth">
                    <a href="index.php?controlador=C_Usuario&metodo=configurarPerfil" id="Perfil" class="enlace-perfil-header">
                        <span class="avatar-mini">
                            <?php if (!empty($_SESSION["fotoActual"])): ?>
                                <img src="<?php echo htmlspecialchars($_SESSION["fotoActual"]); ?>" alt="Avatar">
                            <?php else: ?>
                                <?php echo strtoupper(substr($_SESSION['nickname'], 0, 1)); ?>
                            <?php endif; ?>
                        </span>
                        <span><?php echo htmlspecialchars($_SESSION['nickname']); ?></span>
                    </a>
                    <a href="index.php?controlador=C_Usuario&metodo=cerrarSesion" class="btn-auth-login">➜]</a>
                </div>
            <?php else: ?>
                <div class="acciones-auth">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarInicioSesionJugador" class="btn-auth-login">Iniciar sesión</a>
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarRegistrarJugador" class="btn-auth-registro">Registrarse</a>
                </div>
            <?php endif; ?>
        </header>

        <hr id="Linea-Separadora">

        <main class="contenedor contenedor-sobre">
            <div class="cabecera-seccion">
                <div>
                    <p class="migas">2º DAW · PROYECTO EDUCATIVO</p>
                    <h1>Sobre nosotros</h1>
                </div>
                <a href="index.php?controlador=C_Usuario&metodo=<?php echo $logueado ? 'mostrarHomeUsuario' : 'mostrarHomeUsuario'; ?>" class="btn-volver">← Volver al inicio</a>
            </div>

            <div class="sobre-caja-intro">
                <p>
                    Somos cuatro compañeros de <strong>Desarrollo de Aplicaciones Web</strong>. Creamos <strong>Memory Equidad</strong> para aprender sobre igualdad jugando en tiempo real con salas, rankings y referentes reales.
                </p>
            </div>

            <div class="sobre-grid-equipo">
                <div class="tarjeta-miembro">
                    <h3>Angelo</h3>
                    <span>Perseverante · Empático · Emprendedor</span>
                    <p>Siempre trae una idea nueva y no suelta el teclado hasta verla funcionando.</p>
                </div>

                <div class="tarjeta-miembro">
                    <h3>Iván</h3>
                    <span>Impulsivo · Egocéntrico · Empático</span>
                    <p>Primero lanza el código y luego pregunta qué ha pasado, pero siempre ayuda al instante.</p>
                </div>

                <div class="tarjeta-miembro">
                    <h3>Javier</h3>
                    <span>Soñador · Perfeccionista · A su bola</span>
                    <p>No da una pantalla por buena hasta que el último detalle esté cuadrado al milímetro.</p>
                </div>

                <div class="tarjeta-miembro">
                    <h3>Manuel</h3>
                    <span>Tranquilo · Constante · Resolutivo</span>
                    <p>El cable a tierra del grupo: va paso a paso poniendo orden y revisando cada entrega.</p>
                </div>
            </div>
        </main>
    </body>
</html>