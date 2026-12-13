<?php
/**
 * pruebas_funcionalidad.php — 12 pruebas automáticas (P1 a P12).
 *
 * Verifica, contra la base de datos, los conteos de registros, los KPI de
 * control, las sumas estatales, la validación de filtros, la tasa del grupo, la
 * búsqueda del diccionario y la exportación CSV. Imprime una tabla PASA/FALLA y
 * escribe pruebas/resultados.txt.
 *
 * Uso: php pruebas/pruebas_funcionalidad.php (por terminal; el .htaccess bloquea
 * el acceso web a la carpeta pruebas/).
 */
require __DIR__ . '/../app/nucleo/arranque.php';

$esCli = (php_sapi_name() === 'cli');
if (!$esCli && configuracion('modo') !== 'desarrollo') {
    http_response_code(403);
    exit('Solo disponible en modo desarrollo.');
}

$resultados = array();
function prueba(&$res, $id, $desc, $ok, $detalle = '') {
    $res[] = array('id' => $id, 'desc' => $desc, 'ok' => $ok, 'detalle' => $detalle);
}

$pdo = Conexion::obtener();

// P1 — serie nacional = 62
$n = (int) $pdo->query('SELECT COUNT(*) FROM serie_historica_nacional')->fetchColumn();
prueba($resultados, 'P1', 'serie_historica_nacional tiene 62 registros', $n === 62, "obtuvo $n");

// P2 — cada tabla estatal = 32
$ok = true; $det = '';
foreach (array('infraestructura_estatal', 'captacion_estatal', 'credito_estatal', 'entidad_federativa') as $t) {
    $c = (int) $pdo->query("SELECT COUNT(*) FROM $t")->fetchColumn();
    if ($c !== 32) { $ok = false; $det .= "$t=$c "; }
}
prueba($resultados, 'P2', 'cada tabla estatal (y entidad) tiene 32', $ok, $det);

// P3 — KPI 20261T
$f = $pdo->query("SELECT sucursales, cajeros, tpv, corresponsales_unicos
                  FROM serie_historica_nacional WHERE clave_periodo='20261T'")->fetch();
$ok = ((int) $f['sucursales'] === 17612 && (int) $f['cajeros'] === 69810
    && (int) $f['tpv'] === 1415931 && (int) $f['corresponsales_unicos'] === 65316);
prueba($resultados, 'P3', 'KPI 20261T = 17612, 69810, 1415931, 65316', $ok,
       implode(', ', array($f['sucursales'], $f['cajeros'], $f['tpv'], $f['corresponsales_unicos'])));

// P4 — suma estatal ts_
$f = $pdo->query('SELECT SUM(ts_sucursales) s, SUM(ts_cajeros) c, SUM(ts_tpv) t FROM infraestructura_estatal')->fetch();
$ok = ((int) $f['s'] === 17605 && (int) $f['c'] === 69807 && (int) $f['t'] === 1415927);
prueba($resultados, 'P4', 'suma estatal ts = 17605, 69807, 1415927', $ok, "{$f['s']}, {$f['c']}, {$f['t']}");

// P5 — poblacion adulta
$p = (int) $pdo->query('SELECT SUM(poblacion_adulta) FROM entidad_federativa')->fetchColumn();
prueba($resultados, 'P5', 'poblacion adulta suma 102992063', $p === 102992063, "obtuvo $p");

// P6 — entidades por region
$esperado = array('Occidente y Bajío' => 8, 'Sur' => 7, 'Noroeste' => 6,
                  'Centro Sur y Oriente' => 6, 'Noreste' => 4, 'Ciudad de México' => 1);
$got = array();
foreach ($pdo->query('SELECT region, COUNT(*) n FROM entidad_federativa GROUP BY region')->fetchAll() as $r) {
    $got[$r['region']] = (int) $r['n'];
}
$ok = true;
foreach ($esperado as $reg => $cant) { if (!isset($got[$reg]) || $got[$reg] !== $cant) { $ok = false; } }
prueba($resultados, 'P6', 'entidades por region correctas', $ok);

// P7 — cuentas_celular nula 20104T a 20113T, con dato en 20114T
$nulos = $pdo->query("SELECT clave_periodo, cuentas_celular FROM serie_historica_nacional
                      WHERE clave_periodo IN ('20104T','20111T','20112T','20113T','20114T')")
             ->fetchAll(PDO::FETCH_KEY_PAIR);
$ok = ($nulos['20104T'] === null && $nulos['20111T'] === null && $nulos['20112T'] === null
    && $nulos['20113T'] === null && $nulos['20114T'] !== null);
prueba($resultados, 'P7', 'cuentas_celular nula 20104T-20113T y con dato en 20114T', $ok);

// P8 — metrica maliciosa vuelve a la lista blanca
$f8 = Filtros::explorador(array('tema' => 'infraestructura', 'metrica' => 'ts_sucursales; DROP TABLE x'));
prueba($resultados, 'P8', 'metrica maliciosa -> ts_sucursales', $f8['metrica'] === 'ts_sucursales', $f8['metrica']);

// P9 — anios invertidos se corrigen
$f9 = Filtros::f1(array('desde' => '2020', 'hasta' => '2015'));
prueba($resultados, 'P9', 'anios invertidos se corrigen (desde<=hasta)', $f9['desde'] <= $f9['hasta'], "{$f9['desde']}..{$f9['hasta']}");

// P10 — tasa del grupo Sur
$filas = Indicador::consultaEstatal('infraestructura_estatal', 'ts_sucursales', 'Sur', array());
$sv = 0; $sp = 0;
foreach ($filas as $r) { $sv += (int) $r['valor']; $sp += (int) $r['poblacion_adulta']; }
$tasaGrupo = $sp ? ($sv / $sp * 10000) : 0;
$ref = (float) $pdo->query("SELECT SUM(i.ts_sucursales)/SUM(e.poblacion_adulta)*10000
                            FROM infraestructura_estatal i JOIN entidad_federativa e ON e.clave_estado=i.clave_estado
                            WHERE e.region='Sur'")->fetchColumn();
prueba($resultados, 'P10', 'tasa del grupo Sur = suma/suma*10000', abs($tasaGrupo - $ref) < 0.0001, round($tasaGrupo, 4));

// P11 — busqueda hipotecario
$r11 = Diccionario::buscar('hipotecario', 'Todas');
prueba($resultados, 'P11', 'busqueda "hipotecario" devuelve filas', count($r11) > 0, count($r11) . ' filas');

// P12 — exportar CSV sin filtros
$_GET = array();
ob_start();
$ctrl = new ExploradorControlador();
$ctrl->exportar();
$csv = ob_get_clean();
$lineas = array_values(array_filter(explode("\n", $csv), function ($l) { return trim($l) !== ''; }));
$encOk = isset($lineas[0]) && strpos($lineas[0], 'clave_estado,estado,region,poblacion_adulta,ts_sucursales,tasa_por_10000') !== false;
$filasOk = (count($lineas) - 1) === 32;
prueba($resultados, 'P12', 'export CSV: encabezado correcto + 32 filas', $encOk && $filasOk, (count($lineas) - 1) . ' filas');

// --- Reporte ---
$pasa = 0;
$texto = "FinData — Pruebas de funcionalidad\n";
$texto .= 'Fecha: ' . date('Y-m-d H:i:s') . "\n\n";
foreach ($resultados as $r) {
    if ($r['ok']) { $pasa++; }
    $texto .= sprintf("%s %-4s %s%s\n", $r['ok'] ? '[PASA]' : '[FALLA]', $r['id'], $r['desc'],
                      $r['detalle'] !== '' ? "  ({$r['detalle']})" : '');
}
$total = count($resultados);
$texto .= "\nResultado: $pasa/$total pruebas en verde.\n";

file_put_contents(__DIR__ . '/resultados.txt', $texto);
if (!$esCli) { header('Content-Type: text/plain; charset=utf-8'); }
echo $texto;
exit($pasa === $total ? 0 : 1);
