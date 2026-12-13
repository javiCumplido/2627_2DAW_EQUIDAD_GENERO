<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Unirse a una Sala</title>
    <link rel="icon" href="img/icono.png" type="image/png">
</head>
<body>
    <h2>Unirse a la partida</h2>

    <form action="index.php?controlador=C_Sala&metodo=unirseASala" method="POST">
        <div>
            <label for="codigo">Código de la Sala (PIN):</label><br>
            <input type="text" id="codigo" name="codigo" maxlength="10" required placeholder="Ej: A4F9B2">
        </div>
        <br>
        <div>
            <label for="nombreGrupo">Nombre del Grupo o Equipo:</label><br>
            <input type="text" id="nombreGrupo" name="nombreGrupo" maxlength="100" required placeholder="Ej: Los Igualitarios">
        </div>
        <br>
        <input type="submit" value="Entrar a la Sala">
    </form>
</body>
</html>