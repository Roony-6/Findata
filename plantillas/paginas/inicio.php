<?php /* inicio.php — Contenido de Inicio (dashboard): KPIs (G1), filtro de periodo (F1) y gráficas G2–G4. */ ?>
<h1 class="pagina__titulo">Inclusión financiera en México</h1>
<p class="pagina__intro">Datos públicos de la CNBV · corte marzo 2026 (202603).</p>

<!-- G1: tarjetas de indicadores nacionales -->
<section class="kpis" aria-label="Indicadores nacionales (G1)">
    <?php foreach ($tarjetas as $kpi): ?>
        <?php require RUTA_BASE . '/plantillas/componentes/tarjeta_kpi.php'; ?>
    <?php endforeach; ?>
</section>

<!-- F1: formulario de periodo e indicadores (GET, se procesa en PHP) -->
<form class="filtros" method="get" action="index.php">
    <div class="filtros__fila">
        <?php
        $campo = array('name' => 'desde', 'label' => 'Año desde', 'opciones' => $anios, 'valor' => $f1['desde']);
        require RUTA_BASE . '/plantillas/componentes/campo_select.php';

        $campo = array('name' => 'hasta', 'label' => 'Año hasta', 'opciones' => $anios, 'valor' => $f1['hasta']);
        require RUTA_BASE . '/plantillas/componentes/campo_select.php';

        $campo = array('name' => 'trimestre', 'label' => 'Trimestre', 'opciones' => $trimestres, 'valor' => $f1['trimestre']);
        require RUTA_BASE . '/plantillas/componentes/campo_select.php';

        $campo = array('name' => 'g2', 'label' => 'Indicador de infraestructura (G2)', 'opciones' => $infra, 'valor' => $f1['g2']);
        require RUTA_BASE . '/plantillas/componentes/campo_select.php';

        $campo = array('name' => 'g3', 'label' => 'Indicador de captación o crédito (G3)', 'opciones' => $captcred, 'valor' => $f1['g3']);
        require RUTA_BASE . '/plantillas/componentes/campo_select.php';
        ?>
        <button class="boton" type="submit">Aplicar</button>
    </div>
</form>

<!-- G2, G3 y G4 -->
<section class="tablero">
    <div class="tablero__g2"><?php $grafica = $graficaG2; require RUTA_BASE . '/plantillas/componentes/grafica.php'; ?></div>
    <div class="tablero__g4"><?php $grafica = $graficaG4; require RUTA_BASE . '/plantillas/componentes/grafica.php'; ?></div>
    <div class="tablero__g3"><?php $grafica = $graficaG3; require RUTA_BASE . '/plantillas/componentes/grafica.php'; ?></div>
</section>

<p><a class="boton" href="explorador.php">Abrir explorador</a></p>

<!-- Chart.js local y el JS propio (la única parte con JavaScript) -->
<script src="assets/js/vendor/chart.umd.min.js"></script>
<script src="assets/js/graficas.js"></script>
