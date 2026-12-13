<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Sala</title>
</head>
<body>
    <form action="index.php?controlador=C_Sala&metodo=seleccionarCartas" method="POST">
        <h1>SELECCIONA DIFICULTAD Y CATEGORIA</h1>

        <select name="idDificultad" required>
            <option value="">Selecciona una Dificultad</option>
            <?php foreach($datos['dificultades'] as $dif){ ?>
                <option value="<?php echo $dif['idDificultad']; ?>">
                    <?php echo $dif['Nombre']; ?>
                </option>
            <?php } ?>
        </select>

        <select name="idCategoria" required>
            <option value="">Selecciona una Categoria</option>
            <?php foreach($datos['categorias'] as $cat){ ?>
                <option value="<?php echo $cat['idCategoria']; ?>">
                    <?php echo $cat['Nombre']; ?>
                </option>
            <?php } ?>
        </select>

        <button type="submit">Siguiente</button>
    </form>
</body>
</html>