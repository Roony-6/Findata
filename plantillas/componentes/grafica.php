<?php
/* grafica.php — Dibuja una gráfica (con JS) y su tabla de datos (sin JS).
   Espera: $grafica = ['id'=>, 'titulo'=>, 'eje'=>, 'datos'=>[tipo,etiquetas,series,unidad,decimales]].
   El <canvas data-grafica='JSON'> lo lee assets/js/graficas.js; el <details>
   muestra los mismos datos en tabla para que funcione sin JavaScript. */
$datos = $grafica['datos'];
$eje   = isset($grafica['eje']) ? $grafica['eje'] : 'Periodo';
$dec   = isset($datos['decimales']) ? $datos['decimales'] : 0;
$json  = json_encode($datos, JSON_UNESCAPED_UNICODE);
?>
<figure class="grafica" id="fig-<?= e($grafica['id']) ?>">
    <figcaption class="grafica__titulo"><?= e($grafica['titulo']) ?></figcaption>
    <div class="grafica__lienzo">
        <canvas data-grafica='<?= e($json) ?>' aria-label="<?= e($grafica['titulo']) ?>"></canvas>
    </div>
    <details class="grafica__tabla">
        <summary>Ver los datos</summary>
        <table class="tabla">
            <thead>
                <tr>
                    <th><?= e($eje) ?></th>
                    <?php foreach ($datos['series'] as $s): ?>
                        <th><?= e($s['nombre']) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($datos['etiquetas'] as $i => $et): ?>
                    <tr>
                        <td><?= e($et) ?></td>
                        <?php foreach ($datos['series'] as $s): ?>
                            <td><?= e(Formato::numero($s['valores'][$i], $dec)) ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </details>
</figure>
