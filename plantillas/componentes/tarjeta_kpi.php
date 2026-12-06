<?php
/* tarjeta_kpi.php — Una tarjeta de indicador (G1) o de resumen (Explorador).
   Espera $kpi = ['etiqueta'=>, 'valor'=>, 'decimales'=>?, 'sufijo'=>?]. */
$dec = isset($kpi['decimales']) ? $kpi['decimales'] : 0;
$suf = isset($kpi['sufijo']) ? $kpi['sufijo'] : '';
?>
<div class="kpi">
    <span class="kpi__etiqueta"><?= e($kpi['etiqueta']) ?></span>
    <span class="kpi__valor"><?= e(Formato::numero($kpi['valor'], $dec)) . e($suf) ?></span>
</div>
