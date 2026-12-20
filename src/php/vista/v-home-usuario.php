<?php 
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    //impide entrar a un administrador en la pantalla de inicio del jugador
    if(($_SESSION['admin'] ?? true) === true){
        $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
        require __DIR__ . '/v-acceso-denegado.php';
        exit;
    }
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Memory Equidad - Inicio</title>
        <link rel="stylesheet" href="css/estilos.css">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>

    <body id="arriba">
        <header>
            <div id="Icono">
                <a href="index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario">
                    <img src="img/Logotipo.png" alt="Logotipo Memory Equidad">
                </a>
            </div>

            <nav id="Botones">
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario" class="activo">Inicio</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarEstadisticas">Estadísticas</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Estadisticas&metodo=mostrarEstadisticasGrupos">Grupos</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=mostrarSobreNosotros">Sobre nosotros</a>
                </div>
            </nav>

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
        </header>

        <hr id="Linea-Separadora">

        <main class="contenedor">
            <section class="seccion">
                <div class="info">
                    <h1 class="titulo">
                        <span class="blanco">¡HOLA,</span>
                        <span class="morado"><?php echo strtoupper(htmlspecialchars($_SESSION['nickname'] ?? $datos['usuario']['nickname'] ?? 'JUGADOR')); ?></span>!
                    </h1>

                    <p class="descripcion">
                        Te damos la bienvenida a tu panel de juego. Pon a prueba tu memoria, descubre referentes históricos de la igualdad de género y compite por liderar el ranking.
                    </p>

                    <div class="botones">
                        <a href="index.php?controlador=C_Juego&metodo=inicio" id="btnAbrirDialogSolitario" class="btn-jugar">
                            <span class="triangulo-play">▶</span> Solitario
                        </a>
                        <a href="index.php?controlador=C_Sala&metodo=mostrarUnirseSala" class="btn-como-jugar">
                            Multijugador
                        </a>
                    </div>
                </div>

                <div class="ilustracion">
                    <img src="img/gif.gif" alt="Cartas Memory Equidad">
                </div>
            </section>
        </main>

        <!-- ventana emergente para elegir dificultad y categoria antes de jugar en solitario -->
        <dialog id="dialogConfigurarPartida" class="popup-caja">
            <form id="formConfigurarPartida" method="dialog">
                <h2>Configurar partida</h2>
                <p class="popup-mensaje">Elige la dificultad y la categoría antes de empezar.</p>

                <div class="campo-formulario">
                    <label for="selectDificultadInicio">Dificultad</label>
                    <select id="selectDificultadInicio" name="dificultad" required>
                        <option value="1">Fácil (4 parejas · 90s)</option>
                        <option value="2" selected>Medio (6 parejas · 120s)</option>
                        <option value="3">Difícil (8 parejas · 150s)</option>
                    </select>
                </div>

                <div class="campo-formulario">
                    <label for="selectCategoriaInicio">Categoría</label>
                    <select id="selectCategoriaInicio" name="categoria" required>
                        <option value="76">Corresponsabilidad</option>
                        <option value="77">Ámbito Laboral</option>
                        <option value="78">Educación y Ciencia</option>
                        <option value="79">Deporte y Cultura</option>
                        <option value="200">Todos podemos (peques)</option>
                    </select>
                </div>

                <div class="popup-botones">
                    <button type="button" id="btnCancelarDialog" class="btn-como-jugar">
                        Cancelar
                    </button>
                    <button type="submit" class="btn-jugar">
                        <span class="triangulo-play">▶</span> Empezar partida
                    </button>
                </div>
            </form>
        </dialog>

        <script type="module" src="js/controladores/c-inicio.js"></script>
    </body>
</html>