<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Mi Perfil - Memory Equidad</title>
        <link rel="stylesheet" href="css/estilos.css">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <header>
            <div id="Icono">
                <a href="index.php?controlador=C_Usuario&metodo=mostrarHome">
                    <img src="img/Logotipo.png" alt="Logotipo Memory Equidad">
                </a>
            </div>

            <nav id="Botones">
                <div class="btn">
                    <a href="https://localhost/2%C2%BAdaw/PROYECTO/2627_2DAW_EQUIDAD_GENERO/src/index.php?controlador=C_Sala&metodo=mostrarPerfil2">Inicio</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarEstadisticas">Estadísticas</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarSobreNosotros">Sobre nosotros</a>
                </div>
            </nav>

            <div class="acciones-auth">
                <a href="index.php?controlador=C_Usuario&metodo=cerrarSesion" class="btn-auth-login">Cerrar sesión</a>
            </div>
        </header>

        <hr id="Linea-Separadora">

        <main class="contenedor">
            <section class="perfil-tarjeta-principal">

                <?php // Cabecera superior del perfil ?>
                <div class="perfil-top">
                    <div class="perfil-identidad">
                        <div class="perfil-avatar-cuadrado">
                            <?php echo strtoupper(substr(htmlspecialchars($_SESSION['nickname'] ?? $datos['usuario']['nickname'] ?? 'U'), 0, 1)); ?>
                        </div>
                        <div class="perfil-textos">
                            <h1><?php echo htmlspecialchars($_SESSION['nickname'] ?? $datos['usuario']['nickname'] ?? 'Jugador'); ?></h1>
                            <p class="perfil-rol-texto">
                                <?php echo !empty($datos['usuario']['Admin']) ? 'Profesor / Administrador' : 'Jugador de Memory Equidad'; ?>
                            </p>
                            <span class="perfil-estado-badge">● En línea</span>
                        </div>
                    </div>

                    <div class="perfil-puntos-box">
                        <span class="etiqueta-puntos">PUNTUACIÓN TOTAL</span>
                        <strong class="valor-puntos"><?php echo (int)($datos['usuario']['puntuacionTotal'] ?? 0); ?> pts</strong>
                    </div>
                </div>

                <?php // Tres tarjetas de estadísticas rápidas ?>
                <div class="perfil-metricas">
                    <div class="metrica-item">
                        <span class="metrica-titulo">Partidas jugadas</span>
                        <strong class="metrica-dato"><?php echo (int)($datos['partidasJugadas'] ?? 0); ?></strong>
                    </div>
                    <div class="metrica-item">
                        <span class="metrica-titulo">Parejas acertadas</span>
                        <strong class="metrica-dato"><?php echo (int)($datos['parejasAcertadas'] ?? 0); ?></strong>
                    </div>
                    <div class="metrica-item">
                        <span class="metrica-titulo">Posición Ranking</span>
                        <strong class="metrica-dato destacado-verde">#<?php echo (int)($datos['posicionRanking'] ?? 1); ?></strong>
                    </div>
                </div>

                <?php // Datos de la cuenta ?>
                <div class="perfil-bloque-datos">
                    <h2>Información de la cuenta</h2>
                    <div class="lista-info-cuenta">
                        <div class="fila-info-cuenta">
                            <span>Nombre de usuario</span>
                            <strong><?php echo htmlspecialchars($_SESSION['nickname'] ?? $datos['usuario']['nickname'] ?? '-'); ?></strong>
                        </div>
                        <div class="fila-info-cuenta">
                            <span>ID de jugador</span>
                            <strong>#<?php echo (int)($_SESSION['idUsuario'] ?? $datos['usuario']['idUsuario'] ?? 0); ?></strong>
                        </div>
                        <div class="fila-info-cuenta">
                            <span>Tipo de cuenta</span>
                            <strong><?php echo !empty($datos['usuario']['Admin']) ? 'Docente' : 'Estudiante'; ?></strong>
                        </div>
                    </div>
                </div>

                <?php // Botones inferiores ?>
                <div class="perfil-footer-acciones">
                    <a href="index.php?controlador=C_Sala&metodo=mostrarPerfil2" class="btn-volver">← Volver al inicio</a>
                    <a href="index.php?controlador=C_Sala&metodo=mostrarUnirseSala" class="btn-jugar">Jugar partida</a>
                </div>

            </section>
        </main>
    </body>
</html>