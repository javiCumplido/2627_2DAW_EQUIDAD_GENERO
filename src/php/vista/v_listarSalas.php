<?php 
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    //solo permite entrar a administradores
    if (($_SESSION['admin'] ?? false) !== true) {
        $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarHomeUsuario";
        require __DIR__ . '/v_accesoDenegado.php';
        exit;
    }
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Mis Salas</title>
        <link rel="stylesheet" href="css/estilos.css">
        <link rel="icon" href="img/icono.png" type="image/png">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    </head>
    <body>
        <header>
            <div id="Icono">
                <a href="index.php?controlador=C_Cartas&metodo=inicio">
                    <img src="img/Logotipo.png" alt="Logotipo Memory Equidad">
                </a>
            </div>

            <nav id="Botones">
                <div class="btn">
                    <a href="index.php?controlador=C_Sala&metodo=listarSalas" class="activo">Salas</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Usuario&metodo=listarUsuarios">Usuarios</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Cartas&metodo=inicio">Categorías</a>
                </div>
                <div class="btn">
                    <a href="index.php?controlador=C_Dificultad&metodo=listarDificultades">Dificultades</a>
                </div>
            </nav>

            <div class="acciones-auth">
                <div id="Perfil">
                    <?php echo htmlspecialchars($_SESSION["nickname"] ?? "Invitado"); ?>
                </div>
                <a href="index.php?controlador=C_Usuario&metodo=cerrarSesion" class="btn-auth-login">➜]</a>
            </div>
        </header>

        <hr id="Linea-Separadora">

        <main class="contenedor-salas">
            <div class="cabecera-salas">
                <div>
                    <a href="index.php?controlador=C_Cartas&metodo=inicio" class="btn-atras">
                        <span class="material-symbols-outlined">arrow_back</span>
                        <span>Volver</span>
                    </a>
                    <h1>Mis Salas</h1>
                    <p class="subtitulo-salas">Gestiona las salas que has creado o crea una nueva partida para tus grupos.</p>
                </div>

                <a href="index.php?controlador=C_Sala&metodo=mostrarCrearSala" class="btn-jugar">
                    <span class="material-symbols-outlined">add_circle</span>
                    <span>Crear sala</span>
                </a>
            </div>

            <!-- si no hay salas muestra una tarjeta vacia con enlace para crear la primera -->
            <?php if (empty($datos['salas'])) : ?>
                <div class="tarjeta-vacia">
                    <span class="material-symbols-outlined icono-vacio">meeting_room</span>
                    <h2>Todavía no has creado ninguna sala</h2>
                    <p>Pulsa en «Crear sala» para configurar la dificultad, categoría y cartas de tu primera partida.</p>
                    <a href="index.php?controlador=C_Sala&metodo=mostrarCrearSala" class="btn-jugar">
                        <span class="material-symbols-outlined">add</span>
                        <span>Crear mi primera sala</span>
                    </a>
                </div>
            <?php else : ?>
                <!-- recorre las salas creadas y asigna la clase css segun su estado -->
                <div class="grid-salas">
                    <?php foreach ($datos['salas'] as $sala) : ?>
                        <?php
                            $estado = strtoupper($sala['estado'] ?? 'ESPERANDO');
                            $claseEstado = 'estado-esperando';
                        if ($estado === 'JUGANDO') {
                            $claseEstado = 'estado-jugando';
                        } elseif ($estado === 'FINALIZADA') {
                            $claseEstado = 'estado-finalizada';
                        }
                        ?>
                        <article class="tarjeta-sala">
                            <div class="tarjeta-sala-top">
                                <span class="codigo-sala">#<?= htmlspecialchars($sala['codigo']) ?></span>
                                <span class="badge-estado <?= $claseEstado ?>"><?= htmlspecialchars($estado) ?></span>
                            </div>

                            <div class="tarjeta-sala-info">
                                <div class="dato-sala">
                                    <span class="material-symbols-outlined">category</span>
                                    <span><?= htmlspecialchars($sala['categoria'] ?? 'Sin categoría') ?></span>
                                </div>
                                <div class="dato-sala">
                                    <span class="material-symbols-outlined">speed</span>
                                    <span><?= htmlspecialchars($sala['dificultad'] ?? 'Normal') ?></span>
                                </div>
                                <div class="dato-sala">
                                    <span class="material-symbols-outlined">groups</span>
                                    <span><?= (int)($sala['totalJugadores'] ?? 0) ?> grupos conectados</span>
                                </div>
                            </div>

                            <div class="tarjeta-sala-acciones">
                                <?php if ($estado === 'JUGANDO') : ?>
                                    <a href="index.php?controlador=C_Sala&metodo=mostrarSeguimiento&idSala=<?= (int)$sala['idSala'] ?>" class="btn-accion-sala btn-entrar">
                                        <span class="material-symbols-outlined">visibility</span>
                                        <span>Seguimiento</span>
                                    </a>
                                <?php elseif ($estado === 'ESPERANDO') : ?>
                                    <a href="index.php?controlador=C_Sala&metodo=mostrarLobby&idSala=<?= (int)$sala['idSala'] ?>" class="btn-accion-sala btn-entrar">
                                        <span class="material-symbols-outlined">login</span>
                                        <span>Entrar</span>
                                    </a>
                                <?php endif; ?>

                                <a href="index.php?controlador=C_Sala&metodo=mostrarEditarSala&idSala=<?= (int)$sala['idSala'] ?>" class="btn-accion-sala btn-editar" title="Modificar sala">
                                    <span class="material-symbols-outlined">edit</span>
                                    <span>Modificar</span>
                                </a>

                                <form action="index.php?controlador=C_Sala&metodo=borrarSala" method="POST" class="form-borrar-sala" onsubmit="return confirm('¿Seguro que quieres borrar la sala #<?= htmlspecialchars($sala['codigo']) ?>? Se eliminarán también sus datos asociados.');">
                                    <input type="hidden" name="idSala" value="<?= (int)$sala['idSala'] ?>">
                                    <input type="submit" value="Borrar" class="btn-accion-sala btn-borrar" title="Borrar sala">
                                </form>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>
    </body>
</html>