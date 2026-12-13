<?php
/*
 * tarjeta_kpi.php — Tarjeta de un indicador (KPI de Inicio o resumen del Explorador).
 *
 * Variable esperada:
 *   $kpi = ['etiqueta' => string, 'valor' => number, 'decimales' => int?, 'sufijo' => string?]
 */
$dec = isset($kpi['decimales']) ? $kpi['decimales'] : 0;
$suf = isset($kpi['sufijo']) ? $kpi['sufijo'] : '';
?>
<div class="kpi">
    <span class="kpi__etiqueta"><?= e($kpi['etiqueta']) ?></span>
    <span class="kpi__valor"><?= e(Formato::numero($kpi['valor'], $dec)) . e($suf) ?></span>
</div>
