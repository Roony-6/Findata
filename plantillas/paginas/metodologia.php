<?php
/*
 * metodologia.php — Contenido de la página de Metodología.
 * Índice lateral fijo, ficha técnica, estructura de los CSV, buscador del
 * diccionario (GET), notas de tratamiento de nulos y glosario.
 */

// Etiquetas amables para el filtro de tabla del diccionario.
$nombreTabla = array(
    'historico_nacional'      => 'Serie nacional',
    'compartidas'             => 'Columnas compartidas',
    'infraestructura_estados' => 'Infraestructura',
    'captacion_estados'       => 'Captación',
    'credito_estados'         => 'Crédito',
);
?>
<h1 class="pagina__titulo">Metodología</h1>
<p class="pagina__intro">De dónde vienen los datos y qué significa cada campo.</p>

<div class="metodologia">
    <!-- Índice "Contenido" fijo con position: sticky -->
    <aside class="indice">
        <h2>Contenido</h2>
        <a href="#ficha">Ficha técnica</a>
        <a href="#csv">Estructura de los CSV</a>
        <a href="#diccionario">Diccionario</a>
        <a href="#nulos">Tratamiento de nulos</a>
        <a href="#glosario">Glosario</a>
    </aside>

    <div class="contenido-meto">
        <!-- Ficha técnica -->
        <section class="seccion" id="ficha">
            <h2 class="seccion__titulo">Ficha técnica</h2>
            <div class="tarjeta">
                <p><strong>Fuente:</strong> CNBV, Base de Datos de Inclusión Financiera.</p>
                <p><strong>Corte:</strong> marzo 2026 (202603).</p>
                <p><strong>Serie:</strong> trimestral de 20104T a 20261T (62 trimestres).</p>
                <p><strong>Archivos:</strong> 4 CSV en UTF-8.</p>
            </div>
        </section>

        <!-- Estructura de los CSV (filas leídas de la base con COUNT(*)) -->
        <section class="seccion" id="csv">
            <h2 class="seccion__titulo">Estructura de los CSV</h2>
            <table class="tabla tabla--chica">
                <thead><tr><th>Archivo</th><th>Filas</th><th>Columnas</th></tr></thead>
                <tbody>
                    <?php foreach ($estructura as $e): ?>
                        <tr>
                            <td><?= e($e['archivo']) ?></td>
                            <td><?= e(Formato::numero($e['filas'])) ?></td>
                            <td><?= e($e['columnas']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <!-- Diccionario: buscador GET -->
        <section class="seccion" id="diccionario">
            <h2 class="seccion__titulo">Diccionario de datos</h2>
            <form class="filtros" method="get" action="metodologia.php">
                <div class="filtros__fila">
                    <label class="campo">
                        <span class="campo__label">Buscar</span>
                        <input class="campo__select" type="text" name="q" value="<?= e($q) ?>" placeholder="ej. hipotecario">
                    </label>
                    <label class="campo">
                        <span class="campo__label">Tabla</span>
                        <select class="campo__select" name="tabla">
                            <option value="Todas" <?= $tablaSel === 'Todas' ? 'selected' : '' ?>>Todas</option>
                            <?php foreach ($tablas as $t): ?>
                                <option value="<?= e($t) ?>" <?= $tablaSel === $t ? 'selected' : '' ?>>
                                    <?= e(isset($nombreTabla[$t]) ? $nombreTabla[$t] : $t) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <button class="boton" type="submit">Buscar</button>
                    <a class="enlace-limpiar" href="metodologia.php">Limpiar</a>
                </div>
            </form>

            <p class="meto-conteo"><?= count($resultados) ?> resultado(s).</p>
            <div class="tabla-scroll">
                <table class="tabla">
                    <thead>
                        <tr><th>Tabla</th><th>Campo</th><th>Identificador</th><th>Tipo</th><th>Nulos</th><th>Descripción</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($resultados as $r): ?>
                            <tr>
                                <td><?= e(isset($nombreTabla[$r['tabla']]) ? $nombreTabla[$r['tabla']] : $r['tabla']) ?></td>
                                <td><?= e($r['campo']) ?></td>
                                <td><code><?= e($r['identificador']) ?></code></td>
                                <td><?= e($r['tipo']) ?></td>
                                <td><?= e($r['nulos']) ?></td>
                                <td><?= e($r['descripcion']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($resultados)): ?>
                            <tr><td colspan="6">Sin coincidencias. Prueba otra palabra.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Tratamiento de nulos (notas de la sección 6.2 del documento) -->
        <section class="seccion" id="nulos">
            <h2 class="seccion__titulo">Tratamiento de nulos</h2>
            <div class="tarjeta">
                <ul>
                    <li><strong>Formato decimal:</strong> algunas columnas se guardan con ".0" (p. ej. 498389.0) pero son enteras. En TPV, 20104T y 20111T traen residuos de punto flotante que se redondean al entero al cargar.</li>
                    <li><strong>Nulos:</strong> indican que la variable aún no se reportaba en ese trimestre. Se conservan como nulos y las gráficas inician cada serie en su primer trimestre con dato (no unen la línea sobre el hueco).</li>
                    <li><strong>Totales:</strong> "Captación Banca - Total" corresponde a la columna 'Total' del Excel, que incluye tipos de cuenta no seleccionados para el CSV; por eso no equivale a Ahorro + Plazo. "Crédito Banca - Total" conserva solo 3 de sus componentes.</li>
                    <li><strong>Corresponsales:</strong> la hoja original advierte ajustes metodológicos en diciembre 2020, marzo 2024 y de marzo a septiembre de 2025.</li>
                    <li><strong>Cobertura:</strong> los trimestres 1T y 4T tienen 16 registros; 2T y 3T, 15 (la serie inicia en 4T de 2010 y termina en 1T de 2026).</li>
                </ul>
            </div>
        </section>

        <!-- Glosario -->
        <section class="seccion" id="glosario">
            <h2 class="seccion__titulo">Glosario</h2>
            <table class="tabla">
                <thead><tr><th>Término</th><th>Definición</th></tr></thead>
                <tbody>
                    <?php foreach ($glosario as $g): ?>
                        <tr><td><?= e($g['termino']) ?></td><td><?= e($g['definicion']) ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </div>
</div>
