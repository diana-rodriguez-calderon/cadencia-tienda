<?php
$imagenBase = $producto['imagen'] ?? '';
$opcionesColor = coloresDeProducto($imagenBase);
?>
<?php if ($opcionesColor): ?>
    <label class="variante-color">
        <span><?= tr('Color', 'Colour') ?></span>
        <select name="color" data-selector-color aria-label="<?= tr('Color', 'Colour') ?>">
            <?php foreach ($opcionesColor as $indice => $etiqueta):
                $fotoColor = $indice ? recursoDeGiro($imagenBase, '-color-' . $indice . '.webp') : $imagenBase;
                if (!$fotoColor) {
                    continue;
                }
                $hojaColor = recursoDeGiro($fotoColor, '-vistas.webp');
            ?>
                <option value="<?= $indice ?>" data-foto="<?= escapar($fotoColor) ?>"
                        data-hoja="<?= escapar($hojaColor) ?>" <?= $colorInicial === $indice ? 'selected' : '' ?>>
                    <?= escapar(etiquetaColor($etiqueta)) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
<?php endif; ?>
