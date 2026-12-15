<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de sesión - Administración</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="icon" href="img/icono.png" type="image/png">
</head>
<body>
    <main class="contenedor-formulario contenedor-login">
        <section class="tarjeta-formulario">
            <h1>Iniciar sesión</h1>
            <p class="subtitulo-formulario">
                Hola de nuevo. Sigue donde lo dejaste.
            </p>

            <!-- Bloque opcional por si envías mensajes de error desde el controlador -->
            <?php if (isset($mensajeError)): ?>
                <div class="alerta-error">
                    <?= htmlspecialchars($mensajeError) ?>
                </div>
            <?php endif; ?>

            <form action="index.php?controlador=C_Usuario&metodo=iniciarSesionAdmin" method="POST">
                <div class="campo-formulario">
                    <label for="nickname">Nickname</label>
                    <input 
                        type="text" 
                        id="nickname" 
                        name="nickname" 
                        placeholder="Introduce tu nickname" 
                        autocomplete="username"
                        required
                    >
                </div>

                <div class="campo-formulario">
                    <div class="fila-label">
                        <label for="password">Contraseña</label>
                    </div>
                    <input type="password" id="password" name="password" placeholder="••••••••" autocomplete="current-password" required>
                </div>

                <input type="submit" class="btn-guardar btn-bloque" value="Iniciar sesión"/>
            </form>

            <?php 
            /* * Nota: Los administradores no se registran directamente aquí. 
             * Deben registrarse como usuarios normales y ser ascendidos desde el panel de gestión.
             */
            ?>
        </section>

        <!-- Botón para regresar al inicio -->
        <a href="index.php" class="btn-atras">
            <span>&larr;</span> Volver
        </a>
    </main>
</body>
</html>