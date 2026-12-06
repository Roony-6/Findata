<?php
/* tarjeta_kpi.php — Una tarjeta de indicador (G1).
   Espera la variable $kpi = ['etiqueta' => ..., 'valor' => ...]. */
?>
<div class="kpi">
    <span class="kpi__etiqueta"><?= e($kpi['etiqueta']) ?></span>
    <span class="kpi__valor"><?= e(Formato::numero($kpi['valor'])) ?></span>
</div>
