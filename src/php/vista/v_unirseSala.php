<?php 
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    //impide entrar a un administrador en la vista de union del alumno
    if(($_SESSION['admin'] ?? false) === true){
        $_SESSION["error"] = "No puedes acceder a esta página";
        $_SESSION["urlVolver"] = "index.php?controlador=C_Cartas&metodo=inicio";
        require __DIR__ . '\v_error.php';
        exit;
    }
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Unirse a una Sala</title>
        <link rel="stylesheet" href="css/estilos.css">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <main class="contenedor-formulario">
            <section class="tarjeta-formulario">
                <h1>UNIRSE A LA PARTIDA</h1>
                <p class="subtitulo-formulario">
                    Introduce el código PIN de la sala y el nombre de tu equipo
                </p>

                <!-- envia el codigo pin y el nombre del grupo al controlador -->
                <form action="index.php?controlador=C_Sala&metodo=unirseSala" method="POST">
                    <div class="campo-formulario">
                        <label for="codigo">Código de la Sala (PIN):</label>
                        <input type="text" id="codigo" name="codigo" maxlength="10" required placeholder="Ej: A4F9B2">
                    </div>

                    <div class="campo-formulario">
                        <label for="nombreGrupo">Nombre del Grupo o Equipo:</label>
                        <input type="text" id="nombreGrupo" name="nombreGrupo" maxlength="100" required placeholder="Ej: Los Igualitarios">
                    </div>

                    <div class="botones-formulario">
                        <button type="submit" class="btn-guardar btn-bloque">Entrar a la Sala</button>
                    </div>
                </form>

                <a href="index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario" class="btn-atras">
                    <span>←</span> Volver
                </a>
            </section>
        </main>
    </body>
</html>