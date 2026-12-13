<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Sala</title>
    <link rel="icon" href="img/icono.png" type="image/png">
</head>
<body>
    <form action="index.php?controlador=C_Sala&metodo=seleccionarCartas" method="POST">
        <h1>SELECCIONA DIFICULTAD Y CATEGORIA</h1>

        <select name="idDificultad" required>
            <option value="">Selecciona una Dificultad</option>
            <?php foreach($datos['dificultades'] as $dif){ ?>
                <option value="<?php echo $dif['idDificultad']; ?>">
                    <?php echo $dif['nombre']; ?>
                </option>
            <?php } ?>
        </select>

        <select name="idCategoria" required>
            <option value="">Selecciona una Categoria</option>
            <?php foreach($datos['categorias'] as $cat){ ?>
                <option value="<?php echo $cat['idCategoria']; ?>">
                    <?php echo $cat['nombre']; ?>
                </option>
            <?php } ?>
        </select>

        <input type="submit" value="Siguiente">
    </form>
</body>
</html>