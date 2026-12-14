<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Registrarse</title>
        <link rel="stylesheet" href="css/estilos.css"/>
        <link rel="icon" href="img/icono.png" type="image/png">
    </head>
    <body>
        <main class="contenedor-formulario contenedor-login">
            <section class="tarjeta-formulario">
                <h1>Crear cuenta</h1>
                <p class="subtitulo-formulario">
                    Únete ahora y empieza a jugar.
                </p>

                <form action="index.php?controlador=C_Usuario&metodo=registrar" method="POST">
                    <div class="campo-formulario">
                        <label for="nickname">Nombre de usuario</label>
                        <input type="text" id="nickname" name="nickname" placeholder="Introduce tu nickname" required/>
                    </div>

                    <div class="campo-formulario">
                        <label for="password">Contraseña</label>
                        <input type="password" id="password" name="password" placeholder="••••••••" required/>
                    </div>

                    <div class="campo-formulario">
                        <label for="repetir">Confirmar contraseña</label>
                        <input type="password" id="repetir" name="repetir" placeholder="••••••••" required/>
                    </div>

                    <input type="submit" value="Registrarse" class="btn-guardar btn-bloque"/>
                </form>

                <p class="texto-registro">
                    ¿Ya tienes cuenta? <a href="index.php?controlador=C_Usuario&metodo=mostrarInicioSesionAdmin">Inicia sesión</a>
                </p>
            </section>
            <!-- Botón Volver -->
            <a href="index.php" class="btn-atras"><span>&larr;</span>Volver</a>
        </main>
    </body>
</html>