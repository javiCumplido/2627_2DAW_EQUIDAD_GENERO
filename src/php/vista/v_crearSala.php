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
        <title>Crear Sala</title>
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
                    <a href="index.php?controlador=C_Usuario&metodo=listarUsuarios">Usuarios</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Cartas&metodo=inicio" class="activo">Categorías</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Dificultad&metodo=listarDificultades" class="activo">Dificultades</a>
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
            <section class="tarjeta-formulario">
                <h1>SELECCIONA DIFICULTAD Y CATEGORÍA</h1>
                <p class="subtitulo-formulario">
                    Configura los parámetros de la sala antes de continuar
                </p>

                <form action="index.php?controlador=C_Sala&metodo=seleccionarCartas" method="POST">
                    
                    <div class="campo-formulario">
                        <label for="idDificultad">Dificultad:</label>
                        <select id="idDificultad" name="idDificultad" required>
                            <option value="">Selecciona una Dificultad</option>
                            <?php foreach ($datos['dificultades'] as $dif) { ?>
                                <option value="<?php echo $dif['idDificultad']; ?>">
                                    <?php echo $dif['nombre']; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="campo-formulario">
                        <label for="idCategoria">Categoría:</label>
                        <select id="idCategoria" name="idCategoria" required>
                            <option value="">Selecciona una Categoria</option>
                            <?php foreach ($datos['categorias'] as $cat) { ?>
                                <option value="<?php echo $cat['idCategoria']; ?>">
                                    <?php echo $cat['nombre']; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="botones-formulario">
                        <input type="submit" value="Siguiente" class="btn-guardar">
                        <a href="index.php?controlador=C_Sala&metodo=listarSalas" class="btn-volver">Volver</a>
                    </div>

                </form>
            </section>
        </main>
    </body>
</html>
