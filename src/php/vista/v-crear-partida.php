<?php
    //solo permite entrar a administradores
if (($_SESSION['admin'] ?? false) !== true) {
    $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionAdmin";
    require __DIR__ . '/v-acceso-denegado.php';
    exit;
}
$tituloActivo = 'Partidas';
$tituloPagina = 'Nueva partida personalizada';
require __DIR__ . '/cabecera-admin.php';
?>
    <main class="contenedor-formulario">
        <div class="tarjeta-formulario">
            <h1>NUEVA PARTIDA</h1>
            <p class="subtitulo-formulario">Elige la categoría y la dificultad; después seleccionarás las cartas.</p>

            <form action="index.php?controlador=C_PartidasPersonalizadas&metodo=seleccionarCartas" method="POST">
                <div class="campo-formulario">
                    <label for="nombre">Nombre de la partida:</label>
                    <input type="text" name="nombre" id="nombre" maxlength="150" required>
                </div>

                <div class="campo-formulario">
                    <label for="descripcion">Descripción (opcional):</label>
                    <input type="text" name="descripcion" id="descripcion" maxlength="255">
                </div>

                <div class="campo-formulario">
                    <label for="idCategoria">Categoría:</label>
                    <select name="idCategoria" id="idCategoria" required>
                        <option value="">-- Elige una categoría --</option>
                        <?php foreach ($datos['categorias'] as $categoria) : ?>
                        <option value="<?php echo (int) $categoria['id_categoria']; ?>">
                            <?php echo htmlspecialchars($categoria['nombre']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="campo-formulario">
                    <label for="idDificultad">Dificultad:</label>
                    <select name="idDificultad" id="idDificultad" required>
                        <option value="">-- Elige una dificultad --</option>
                        <?php foreach ($datos['dificultades'] as $dificultad) : ?>
                        <option value="<?php echo (int) $dificultad['id_dificultad']; ?>" data-parejas="<?php echo (int) floor(((int) $dificultad['cuadricula']) / 2); ?>">
                            <?php echo htmlspecialchars($dificultad['nombre']); ?> (<?php echo (int) floor(((int) $dificultad['cuadricula']) / 2); ?> parejas, <?php echo (int) $dificultad['tiempo']; ?> s)
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="botones-formulario">
                    <input type="submit" value="Elegir cartas" class="btn-guardar">
                    <a href="index.php?controlador=C_PartidasPersonalizadas&metodo=mostrarListarPartidasPersonalizadas" class="btn-volver">Volver</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
