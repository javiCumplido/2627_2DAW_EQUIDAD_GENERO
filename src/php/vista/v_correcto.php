<?php 
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if(($_SESSION['admin'] ?? false) === true){
        $_SESSION["error"] = "No puedes acceder a esta página";
        $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario";
        require __DIR__ . '\v_error.php';
        exit;
    }
?>

<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $nicknameActual = htmlspecialchars($_SESSION['nickname'] ?? $datos['usuario']['nickname'] ?? 'Jugador');
    $correoActual   = htmlspecialchars($datos['usuario']['correo'] ?? '');
    $fotoActual     = $datos['usuario']['foto'] ?? '';
    $esAdmin        = !empty($datos['usuario']['Admin']);
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Operación completada</title>
        <link rel="stylesheet" href="css/estilos.css"/>
        <!-- He añadido un tiempo de espera, si el usuario no le da al boton de siguiente despues de 3 segundos se ira a esa url -->
        <meta http-equiv="refresh" content="3;url=<?php echo htmlspecialchars($urlDestino); ?>">
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <main class="contenedor-formulario contenedor-login">
            <section class="tarjeta-formulario tarjeta-mensaje">
                <div class="icono-estado exito">&#10003;</div>

                <h1>¡Todo listo!</h1>
                <p class="subtitulo-formulario">
                    <?php
                        if(!empty($_SESSION["mensaje"])){
                            echo $_SESSION["mensaje"];
                            unset($_SESSION["mensaje"]);
                        }else{
                            echo "Operación realizada correctamente. Redirigiendo...";
                        }
                    ?>
                </p>

                <a href="<?php echo htmlspecialchars($urlDestino); ?>" class="btn-guardar btn-bloque enlace-boton">
                    Continuar ahora
                </a>
            </section>
        </main>

        <script>
            setTimeout(() => {
                const btn = document.getElementById("btn-continuar");
                if (btn) btn.click();
            }, 3000);
        </script>
    </body>
</html>