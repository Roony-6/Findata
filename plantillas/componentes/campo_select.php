<?php
/* campo_select.php — Un <select> con etiqueta, para los formularios GET.
   Espera: $campo = ['name'=>, 'label'=>, 'opciones'=>[valor=>texto], 'valor'=>]. */
?>
<label class="campo">
    <span class="campo__label"><?= e($campo['label']) ?></span>
    <select class="campo__select" name="<?= e($campo['name']) ?>">
        <?php foreach ($campo['opciones'] as $valor => $texto): ?>
            <option value="<?= e($valor) ?>" <?= ((string) $campo['valor'] === (string) $valor) ? 'selected' : '' ?>>
                <?= e($texto) ?>
            </option>
        <?php endforeach; ?>
    </select>
</label>
