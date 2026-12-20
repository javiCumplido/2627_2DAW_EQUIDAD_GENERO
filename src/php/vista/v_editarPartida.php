<?php
    //solo permite entrar a administradores
if (($_SESSION['admin'] ?? false) !== true) {
    $_SESSION["urlVolver"] = "index.php?controlador=C_Usuario&metodo=mostrarInicioSesionAdmin";
    require __DIR__ . '/v_accesoDenegado.php';
    exit;
}
$tituloActivo = 'Partidas';
$tituloPagina = 'Editar partida personalizada';
require __DIR__ . '/_cabecera_admin.php';
$partida = $datos['partida'];
$idPartida = (int) $partida['id_partida_personalizada'];
?>
    <main class="contenedor-formulario">
        <div class="tarjeta-formulario">
            <h1>EDITAR PARTIDA</h1>
            <p class="subtitulo-formulario">Después de guardar los datos elegirás de nuevo las cartas de la partida.</p>

            <form action="index.php?controlador=C_PartidasPersonalizadas&metodo=seleccionarCartas" method="POST">
                <input type="hidden" name="idPartida" value="<?php echo $idPartida; ?>">

                <?php if ($datos['esSuperAdmin']) : ?>
                <div class="campo-formulario">
                    <label for="idAdmin">Administrador dueño:</label>
                    <select name="idAdmin" id="idAdmin">
                        <option value="0">Mantener a <?php echo htmlspecialchars($partida['nombreAdmin'] ?? 'este administrador'); ?></option>
                        <?php foreach ($datos['admins'] as $admin) : ?>
                        <option value="<?php echo (int) $admin['id_admin']; ?>">
                            <?php echo htmlspecialchars($admin['nickname']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>

                <div class="campo-formulario">
                    <label for="nombre">Nombre de la partida:</label>
                    <input type="text" name="nombre" id="nombre" maxlength="150" required
                           value="<?php echo htmlspecialchars($partida['nombre']); ?>">
                </div>

                <div class="campo-formulario">
                    <label for="descripcion">Descripción (opcional):</label>
                    <input type="text" name="descripcion" id="descripcion" maxlength="255"
                           value="<?php echo htmlspecialchars($partida['descripcion'] === 'sin descripcion' ? '' : $partida['descripcion']); ?>">
                </div>

                <div class="campo-formulario">
                    <label for="idCategoria">Categoría:</label>
                    <select name="idCategoria" id="idCategoria" required>
                        <option value="">-- Elige una categoría --</option>
                        <?php foreach ($datos['categorias'] as $categoria) : ?>
                        <option value="<?php echo (int) $categoria['id_categoria']; ?>"<?php echo (int) $categoria['id_categoria'] === (int) $partida['id_categoria'] ? ' selected' : ''; ?>>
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
                        <option value="<?php echo (int) $dificultad['id_dificultad']; ?>"<?php echo (int) $dificultad['id_dificultad'] === (int) $partida['id_dificultad'] ? ' selected' : ''; ?>>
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
