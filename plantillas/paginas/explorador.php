<?php
/*
 * explorador.php — Contenido de la página de Explorador.
 * Pestañas de tema (F4), panel de filtros (F2, F3 y métrica), tarjetas de resumen,
 * gráficas G5 y G6, tabla T1 ordenable y descarga CSV. Todo funciona sin JavaScript,
 * salvo el dibujo de las gráficas.
 */

// Agrupar las entidades por región para las casillas de F3.
$porReg = array();
foreach ($entidades as $en) { $porReg[$en['region']][] = $en; }
?>
<h1 class="pagina__titulo">Explorador de datos</h1>
<p class="pagina__intro">Compara entidades y regiones · corte 202603.</p>

<!-- F4: pestañas de dimensión temática -->
<nav class="pestanas" aria-label="Tema">
    <?php foreach ($temas as $clave => $etiqueta): ?>
        <a class="pestana <?= $f['tema'] === $clave ? 'pestana--activa' : '' ?>"
           href="explorador.php?tema=<?= e($clave) ?>"><?= e($etiqueta) ?></a>
    <?php endforeach; ?>
</nav>

<!-- Panel de filtros (F2, F3, métrica). <details open> para plegarse sin JS -->
<form class="filtros" method="get" action="explorador.php">
    <input type="hidden" name="tema" value="<?= e($f['tema']) ?>">
    <details open>
        <summary>Filtros</summary>

        <div class="filtros__fila">
            <?php
            // F2: región.
            $campo = array('name' => 'region', 'label' => 'Región (F2)', 'valor' => $f['region'],
                'opciones' => array_merge(array('Todas' => 'Todas'), array_combine(Filtros::regiones(), Filtros::regiones())));
            require RUTA_BASE . '/plantillas/componentes/campo_select.php';
            ?>

            <!-- Métrica: lista con optgroup por sector (sustituye al selector de sector) -->
            <label class="campo">
                <span class="campo__label">Métrica</span>
                <select class="campo__select" name="metrica">
                    <?php foreach ($metricasOpc as $grupo => $opciones): ?>
                        <optgroup label="<?= e($grupo) ?>">
                            <?php foreach ($opciones as $id => $et): ?>
                                <option value="<?= e($id) ?>" <?= $f['metrica'] === $id ? 'selected' : '' ?>><?= e($et) ?></option>
                            <?php endforeach; ?>
                        </optgroup>
                    <?php endforeach; ?>
                </select>
            </label>

            <!-- F5: corte (deshabilitado; único corte) -->
            <label class="campo">
                <span class="campo__label">Corte (F5)</span>
                <select class="campo__select" disabled>
                    <option>202603 (único corte)</option>
                </select>
            </label>
        </div>

        <!-- F3: entidades por región (si hay región elegida, solo esa) -->
        <div class="entidades">
            <?php foreach ($porReg as $reg => $lista): ?>
                <?php if ($f['region'] === 'Todas' || $f['region'] === $reg): ?>
                    <fieldset class="entidades__grupo">
                        <legend><?= e($reg) ?></legend>
                        <?php foreach ($lista as $en): ?>
                            <?php $marcada = empty($f['claves']) || in_array((int) $en['clave_estado'], $f['claves'], true); ?>
                            <label class="entidades__item">
                                <input type="checkbox" name="entidades[]" value="<?= e($en['clave_estado']) ?>" <?= $marcada ? 'checked' : '' ?>>
                                <?= e($en['estado']) ?>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <div class="filtros__acciones">
            <button class="boton" type="submit">Aplicar</button>
            <a class="enlace-limpiar" href="explorador.php">Limpiar filtros</a>
        </div>
    </details>
</form>

<!-- Tarjetas de resumen -->
<section class="kpis" aria-label="Resumen">
    <?php
    $kpi = array('etiqueta' => 'Total filtrado', 'valor' => $resumen['total']);
    require RUTA_BASE . '/plantillas/componentes/tarjeta_kpi.php';
    $kpi = array('etiqueta' => 'Promedio por entidad (' . $resumen['n'] . ')', 'valor' => $resumen['promedio'], 'decimales' => 0);
    require RUTA_BASE . '/plantillas/componentes/tarjeta_kpi.php';
    $kpi = array('etiqueta' => 'Tasa del grupo (por 10,000)', 'valor' => $resumen['tasaGrupo'], 'decimales' => 1);
    require RUTA_BASE . '/plantillas/componentes/tarjeta_kpi.php';
    ?>
</section>

<!-- Totales por región (solo cuando no hay una sola región elegida) -->
<?php if (!empty($porRegion)): ?>
    <h2 class="seccion__titulo">Totales por región</h2>
    <table class="tabla tabla--chica">
        <thead><tr><th>Región</th><th><?= e($info['etiqueta']) ?></th></tr></thead>
        <tbody>
            <?php foreach ($porRegion as $reg => $suma): ?>
                <tr><td><?= e($reg) ?></td><td><?= e(Formato::numero($suma)) ?></td></tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<!-- G5 y G6 -->
<section class="tablero-dos">
    <div><?php $grafica = $graficaG5; require RUTA_BASE . '/plantillas/componentes/grafica.php'; ?></div>
    <div>
        <?php if (isset($graficaG6['aviso'])): ?>
            <figure class="grafica">
                <figcaption class="grafica__titulo">G6 · Distribución por sector</figcaption>
                <p class="aviso"><?= e($graficaG6['aviso']) ?></p>
            </figure>
        <?php else: ?>
            <?php $grafica = $graficaG6; require RUTA_BASE . '/plantillas/componentes/grafica.php'; ?>
        <?php endif; ?>
    </div>
</section>

<!-- T1: tabla concentradora ordenable -->
<h2 class="seccion__titulo">Detalle por entidad (T1)</h2>
<p><a class="boton" href="<?= e($urlExport) ?>">Descargar CSV</a></p>
<div class="tabla-scroll">
    <table class="tabla">
        <thead>
            <tr>
                <th><a href="<?= e($urlOrden('clave_estado')) ?>">Clave</a></th>
                <th><a href="<?= e($urlOrden('estado')) ?>">Estado</a></th>
                <th><a href="<?= e($urlOrden('region')) ?>">Región</a></th>
                <th><a href="<?= e($urlOrden('poblacion_adulta')) ?>">Población adulta</a></th>
                <th><a href="<?= e($urlOrden('valor')) ?>"><?= e($info['etiqueta']) ?></a></th>
                <th><a href="<?= e($urlOrden('tasa')) ?>">Tasa /10,000</a></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($t1 as $r): ?>
                <tr>
                    <td><?= e($r['clave_estado']) ?></td>
                    <td><?= e($r['estado']) ?></td>
                    <td><?= e($r['region']) ?></td>
                    <td><?= e(Formato::numero($r['poblacion_adulta'])) ?></td>
                    <td><?= e(Formato::numero($r['valor'])) ?></td>
                    <td><?= e(Formato::tasa($r['tasa'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Chart.js local y el JS propio -->
<script src="assets/js/vendor/chart.umd.min.js"></script>
<script src="assets/js/graficas.js"></script>
