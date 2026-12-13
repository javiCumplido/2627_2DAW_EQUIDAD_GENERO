<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Memory Equidad - Seleccionar Partida</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="../css/estilos.css" />
</head>
<body>
    <header>
        <figure>
            <a href="index.html">
                <img src="img/logo-memory-equidad.png" alt="Logotipo de Memory Equidad" />
            </a>
        </figure>
        <nav>
            <ul>
                <li><a href="index.html">Inicio</a></li>
                <li><a href="estadisticas.html">Estadísticas</a></li>
                <li><a href="sobre-nosotros.html">Sobre nosotros</a></li>
            </ul>
        </nav>
        <div>
            <a href="iniciar-sesion.html">Iniciar sesión</a>
            <a href="registrar.html" class="boton-morado">Registrarse</a>
        </div>
    </header>

    <main class="formulario-seleccion">
        <section class="contenedor-formulario">
            <h1>🎮 Selecciona tu partida</h1>
            
            <p>Elige la dificultad y la categoría antes de empezar a jugar:</p>

            <form action="?controlador=C_Juego&metodo=inicio" method="post">
                <div class="opciones-dificultad">
                    <h2>Dificultad</h2>
                    <label class="opcion-dificultad">
                        <input type="radio" name="dificultad" value="1" <?php echo ($_SESSION['datos_juego']['dificultad'] ?? 1) == 1 ? 'checked' : ''; ?> />
                        <span>Fácil</span>
                        <span class="descripcion">12 cartas • 90 segundos</span>
                    </label>
                    <label class="opcion-dificultad">
                        <input type="radio" name="dificultad" value="2" <?php echo ($_SESSION['datos_juego']['dificultad'] ?? 1) == 2 ? 'checked' : ''; ?> />
                        <span>Medio</span>
                        <span class="descripcion">16 cartas • 60 segundos</span>
                    </label>
                    <label class="opcion-dificultad">
                        <input type="radio" name="dificultad" value="3" <?php echo ($_SESSION['datos_juego']['dificultad'] ?? 1) == 3 ? 'checked' : ''; ?> />
                        <span>Difícil</span>
                        <span class="descripcion">20 cartas • 45 segundos</span>
                    </label>
                </div>

                <div class="opciones-categoria">
                    <h2>Categoría</h2>
                    <select name="categoria">
                        <option value="64" <?php echo ($_SESSION['datos_juego']['categoria'] ?? 66) == 64 ? 'selected' : ''; ?>>Igualdad de género</option>
                        <option value="65" <?php echo ($_SESSION['datos_juego']['categoria'] ?? 66) == 65 ? 'selected' : ''; ?>>Estereotipos de género</option>
                        <option value="66" <?php echo ($_SESSION['datos_juego']['categoria'] ?? 66) == 66 ? 'selected' : ''; ?>>Roles de género</option>
                        <option value="67" <?php echo ($_SESSION['datos_juego']['categoria'] ?? 66) == 67 ? 'selected' : ''; ?>>Igualdad salarial</option>
                        <option value="68" <?php echo ($_SESSION['datos_juego']['categoria'] ?? 66) == 68 ? 'selected' : ''; ?>>Brecha salarial</option>
                        <option value="69" <?php echo ($_SESSION['datos_juego']['categoria'] ?? 66) == 69 ? 'selected' : ''; ?>>Violencia de género</option>
                        <option value="70" <?php echo ($_SESSION['datos_juego']['categoria'] ?? 66) == 70 ? 'selected' : ''; ?>>Acoso sexual</option>
                        <option value="71" <?php echo ($_SESSION['datos_juego']['categoria'] ?? 66) == 71 ? 'selected' : ''; ?>>Acoso laboral</option>
                        <option value="72" <?php echo ($_SESSION['datos_juego']['categoria'] ?? 66) == 72 ? 'selected' : ''; ?>>Discriminación</option>
                        <option value="73" <?php echo ($_SESSION['datos_juego']['categoria'] ?? 66) == 73 ? 'selected' : ''; ?>>Machismo</option>
                    </select>
                </div>

                <div class="botones-enviar">
                    <button type="submit" class="boton-morado">
                        <span class="material-symbols-outlined">play_arrow</span>
                        <span>Empezar Partida</span>
                    </button>
                    <button type="reset" class="boton-gris">
                        <span class="material-symbols-outlined">refresh</span>
                        <span>Restablecer</span>
                    </button>
                </div>
            </form>

            <div class="informacion-adicional">
                <h3>¿Cómo se juega?</h3>
                <ol>
                    <li>Voltea dos cartas a la vez buscando que sean iguales (pareja)</li>
                    <li>Si aciertas, la pareja se queda vuelta</li>
                    <li>Si te equivocas, pierdes 2 segundos del tiempo</li>
                    <li>Gana encontrando todas las parejas antes de que acabe el tiempo</li>
                </ol>
            </div>
        </section>
    </main>

    <footer>
        <p>Memory Equidad - Proyecto curso 2627</p>
    </footer>
</body>
</html>