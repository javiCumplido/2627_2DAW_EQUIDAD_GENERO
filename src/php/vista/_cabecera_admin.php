<?php
// Cabecera comun de las vistas de administracion. Requiere $tituloActivo ('Partidas'|'Usuarios'|'Categorias'|'Dificultades'|'Estadisticas') y $tituloPagina.
// Solo la usan vistas que ya comprobaron que la sesion es de administrador.
$nickAdmin = htmlspecialchars($_SESSION["nickname"] ?? "Admin");
$enlaces = [
    'Partidas'      => 'index.php?controlador=C_PartidasPersonalizadas&metodo=mostrarListarPartidasPersonalizadas',
    'Usuarios'      => 'index.php?controlador=C_Usuario&metodo=listarUsuarios',
    'Categorias'    => 'index.php?controlador=C_Cartas&metodo=inicio',
    'Dificultades'  => 'index.php?controlador=C_Dificultad&metodo=listarDificultades',
    'Estadisticas'  => 'index.php?controlador=C_Estadisticas&metodo=mostrarEstadisticasGrupos',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($tituloPagina); ?></title>
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="icon" href="img/icono.png" type="image/png">
</head>
<body>
    <header>
        <div id="Icono">
            <a href="index.php?controlador=C_Cartas&metodo=inicio">
                <img src="img/Logotipo.png" alt="Logotipo Memory Equidad">
            </a>
        </div>

        <nav id="Botones">
            <?php foreach ($enlaces as $texto => $url) : ?>
            <div class="btn">
                <a href="<?php echo $url; ?>"<?php echo $texto === $tituloActivo ? ' class="activo"' : ''; ?>><?php echo $texto; ?></a>
            </div>
            <?php endforeach; ?>
        </nav>

        <div class="acciones-auth">
            <div id="Perfil"><?php echo $nickAdmin; ?></div>
            <a href="index.php?controlador=C_Usuario&metodo=cerrarSesion" class="btn-auth-login">➜]</a>
        </div>
    </header>

    <hr id="Linea-Separadora">
