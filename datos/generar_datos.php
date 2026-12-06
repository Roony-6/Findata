<?php
/**
 * generar_datos.php — FinData
 * Lee los 4 CSV, los valida (V1 a V9) y, solo si todo pasa, escribe
 * datos/sql/datos.sql con un INSERT por fila.
 *
 * Uso:   php datos/generar_datos.php     (terminal)
 *        o abrirlo en el navegador en modo 'desarrollo'.
 * No necesita base de datos: solo lee CSV y escribe un archivo .sql.
 *
 * Temas del curso: fopen/fgetcsv/fclose (lectura de CSV) y file_put_contents
 * (escritura de datos.sql).
 */

// --------------------------------------------------------------------------
// Rutas (relativas a este archivo, que vive en datos/).
// --------------------------------------------------------------------------
$DIR          = __DIR__;                       // .../datos
$DIR_CSV      = $DIR . '/csv';
$DIR_APOYO    = $DIR . '/apoyo';
$RUTA_SALIDA  = $DIR . '/sql/datos.sql';
$RUTA_DICC    = $DIR_APOYO . '/diccionario.csv';

$esCli = (php_sapi_name() === 'cli');

// En el navegador, solo se permite en modo desarrollo (seguridad).
if (!$esCli) {
    header('Content-Type: text/plain; charset=utf-8');
    $modo = '';
    $rutaCfg = $DIR . '/../config/config.php';
    if (is_file($rutaCfg)) {
        $cfg = require $rutaCfg;
        $modo = isset($cfg['modo']) ? $cfg['modo'] : '';
    }
    if ($modo !== 'desarrollo') {
        http_response_code(403);
        exit("generar_datos.php solo se ejecuta en terminal o en modo desarrollo.\n");
    }
}

// --------------------------------------------------------------------------
// Utilidades de lectura y de SQL.
// --------------------------------------------------------------------------

/** Lee un CSV completo. Devuelve [encabezado(array), filas(array de arrays)]. */
function leerCsv($ruta) {
    $manejador = fopen($ruta, 'r');
    if ($manejador === false) {
        throw new RuntimeException('No se pudo abrir: ' . $ruta);
    }
    $filas = array();
    while (($fila = fgetcsv($manejador, 0, ',', '"', '')) !== false) {
        $filas[] = $fila;
    }
    fclose($manejador);
    if (count($filas) === 0) {
        throw new RuntimeException('CSV vacío: ' . $ruta);
    }
    $encabezado = array_shift($filas);
    return array($encabezado, $filas);
}

/** Convierte un texto a literal SQL seguro (comillas y barras escapadas). */
function sqlCadena($texto) {
    $texto = str_replace(array('\\', "'"), array('\\\\', "\\'"), $texto);
    return "'" . $texto . "'";
}

/** Convierte una celda numérica a literal SQL. Vacío => NULL; decimal => entero. */
function sqlNumero($valor) {
    if ($valor === '' || $valor === null) {
        return 'NULL';
    }
    if (strpos($valor, '.') !== false) {
        return (string) (int) round((float) $valor); // "482299.0000000011" => 482299
    }
    return (string) (int) $valor;
}

/** Entero para cálculos (vacío => null). */
function aEntero($valor) {
    if ($valor === '' || $valor === null) {
        return null;
    }
    return (int) round((float) $valor);
}

/** ¿El tipo del diccionario es de texto? */
function esTexto($tipo) {
    return stripos($tipo, 'texto') !== false;
}

// --------------------------------------------------------------------------
// 1) Leer el diccionario y armar, por tabla, la lista ordenada de columnas.
//    Cada entrada: numero, campo (encabezado CSV), id (snake_case), tipo, nulos.
// --------------------------------------------------------------------------
list($hDic, $filasDic) = leerCsv($RUTA_DICC);
$cDic = array_flip($hDic); // 'tabla'=>0, 'numero'=>1, 'campo'=>2, ...

$dic = array();
foreach ($filasDic as $r) {
    $tabla = $r[$cDic['tabla']];
    if (!isset($dic[$tabla])) {
        $dic[$tabla] = array();
    }
    $dic[$tabla][] = array(
        'numero' => (int) $r[$cDic['numero']],
        'campo'  => $r[$cDic['campo']],
        'id'     => $r[$cDic['identificador']],
        'tipo'   => $r[$cDic['tipo']],
        'nulos'  => $r[$cDic['nulos']],
    );
}
foreach ($dic as $t => $cols) {
    usort($dic[$t], function ($a, $b) { return $a['numero'] - $b['numero']; });
}

// Columnas esperadas por cada CSV (en orden).
$colsNacional = $dic['historico_nacional'];                                  // 18
$colsInfra    = array_merge($dic['compartidas'], $dic['infraestructura_estados']); // 8 + 18
$colsCapt     = array_merge($dic['compartidas'], $dic['captacion_estados']);       // 8 + 18
$colsCred     = array_merge($dic['compartidas'], $dic['credito_estados']);         // 8 + 18

// Mapa id => posición de columna (para leer celdas por nombre).
function mapaIndices($cols) {
    $m = array();
    foreach ($cols as $i => $c) {
        $m[$c['id']] = $i;
    }
    return $m;
}
$ixNac   = mapaIndices($colsNacional);
$ixInfra = mapaIndices($colsInfra);

// --------------------------------------------------------------------------
// 2) Leer los 4 CSV.
// --------------------------------------------------------------------------
list($hNac,  $fNac)  = leerCsv($DIR_CSV . '/historico_nacional.csv');
list($hInf,  $fInf)  = leerCsv($DIR_CSV . '/infraestructura_estados.csv');
list($hCap,  $fCap)  = leerCsv($DIR_CSV . '/captacion_estados.csv');
list($hCre,  $fCre)  = leerCsv($DIR_CSV . '/credito_estados.csv');

// --------------------------------------------------------------------------
// 3) Validaciones V1 a V9. Se acumulan los resultados y se reporta al final.
// --------------------------------------------------------------------------
$resultados = array();
function anotar(&$res, $codigo, $descripcion, $ok, $detalle = '') {
    $res[] = array('codigo' => $codigo, 'desc' => $descripcion, 'ok' => $ok, 'detalle' => $detalle);
}

// --- V1: serie nacional 62 x 18 ---
$okV1 = (count($hNac) === 18 && count($fNac) === 62);
anotar($resultados, 'V1', 'Serie nacional tiene 62 filas x 18 columnas', $okV1,
       'filas=' . count($fNac) . ' columnas=' . count($hNac));

// --- V2: cada tabla estatal 32 x 26 ---
$okV2 = (count($hInf) === 26 && count($fInf) === 32
      && count($hCap) === 26 && count($fCap) === 32
      && count($hCre) === 26 && count($fCre) === 32);
anotar($resultados, 'V2', 'Cada tabla estatal tiene 32 filas x 26 columnas', $okV2,
       'infra=' . count($fInf) . 'x' . count($hInf)
       . ' capt=' . count($fCap) . 'x' . count($hCap)
       . ' cred=' . count($fCre) . 'x' . count($hCre));

// --- V3: encabezados idénticos a los del diccionario ---
function camposDe($cols) {
    $out = array();
    foreach ($cols as $c) { $out[] = $c['campo']; }
    return $out;
}
$okV3 = ($hNac === camposDe($colsNacional)
      && $hInf === camposDe($colsInfra)
      && $hCap === camposDe($colsCapt)
      && $hCre === camposDe($colsCred));
anotar($resultados, 'V3', 'Encabezados idénticos a los del diccionario', $okV3);

// --- V4: llaves únicas; clave_estado de 1 a 32 ---
$periodos = array();
foreach ($fNac as $r) { $periodos[] = $r[0]; }
$okPeriodos = (count(array_unique($periodos)) === count($periodos));

function clavesEstado($filas) {
    $c = array();
    foreach ($filas as $r) { $c[] = (int) $r[0]; }
    return $c;
}
$esperado = range(1, 32);
$okClaves = true;
foreach (array($fInf, $fCap, $fCre) as $filas) {
    $claves = clavesEstado($filas);
    sort($claves);
    if ($claves !== $esperado) { $okClaves = false; }
}
$okV4 = ($okPeriodos && $okClaves);
anotar($resultados, 'V4', 'Llaves únicas; clave_estado de 1 a 32', $okV4,
       'periodos_unicos=' . ($okPeriodos ? 'si' : 'NO') . ' claves_1a32=' . ($okClaves ? 'si' : 'NO'));

// --- V5: columnas 1 a 8 idénticas en los 3 CSV estatales ---
$okV5 = true;
for ($i = 0; $i < 32 && $okV5; $i++) {
    for ($c = 0; $c < 8; $c++) {
        if ($fInf[$i][$c] !== $fCap[$i][$c] || $fInf[$i][$c] !== $fCre[$i][$c]) {
            $okV5 = false;
            break;
        }
    }
}
anotar($resultados, 'V5', 'Columnas 1-8 idénticas en los 3 CSV estatales', $okV5);

// --- V6: nulos solo donde lo indica el diccionario ---
// Construir, por columna nacional, el conjunto de periodos donde SÍ se permite nulo.
function periodosPermitidosNulos($textoNulos, $periodosOrden) {
    // "No" => sin nulos. "Sí: 20104T, 20111T" o "Sí: 20104T a 20113T".
    $permitidos = array();
    $pos = strpos($textoNulos, ':');
    if ($pos === false) { return $permitidos; } // "No"
    $lista = substr($textoNulos, $pos + 1);
    $tokens = explode(',', $lista);
    foreach ($tokens as $tok) {
        $tok = trim($tok);
        if ($tok === '') { continue; }
        $posR = strpos($tok, ' a ');
        if ($posR !== false) {
            $ini = trim(substr($tok, 0, $posR));
            $fin = trim(substr($tok, $posR + 3));
            $iIni = array_search($ini, $periodosOrden, true);
            $iFin = array_search($fin, $periodosOrden, true);
            if ($iIni !== false && $iFin !== false) {
                for ($k = $iIni; $k <= $iFin; $k++) { $permitidos[$periodosOrden[$k]] = true; }
            }
        } else {
            $permitidos[$tok] = true;
        }
    }
    return $permitidos;
}

$okV6 = true;
$detV6 = '';
// 6a) Nacional: cada celda vacía debe estar en su conjunto permitido.
foreach ($colsNacional as $c) {
    $permit = periodosPermitidosNulos($c['nulos'], $periodos);
    $pos = $ixNac[$c['id']];
    foreach ($fNac as $r) {
        $periodo = $r[0];
        $celda = isset($r[$pos]) ? $r[$pos] : '';
        if ($celda === '') {
            if (!isset($permit[$periodo])) {
                $okV6 = false;
                $detV6 = 'nulo inesperado en ' . $c['id'] . ' @ ' . $periodo;
                break 2;
            }
        }
    }
}
// 6b) Estatales: no se permite ninguna celda vacía.
if ($okV6) {
    foreach (array('infra' => $fInf, 'capt' => $fCap, 'cred' => $fCre) as $nombre => $filas) {
        foreach ($filas as $r) {
            foreach ($r as $celda) {
                if ($celda === '') { $okV6 = false; $detV6 = 'nulo en tabla estatal ' . $nombre; break 3; }
            }
        }
    }
}
anotar($resultados, 'V6', 'Nulos solo donde lo indica el diccionario', $okV6, $detV6);

// --- V7: no hay valores negativos ---
$okV7 = true;
$detV7 = '';
$conjuntos = array(
    array($fNac, $colsNacional),
    array($fInf, $colsInfra),
    array($fCap, $colsCapt),
    array($fCre, $colsCred),
);
foreach ($conjuntos as $par) {
    list($filas, $cols) = $par;
    foreach ($filas as $r) {
        foreach ($cols as $i => $c) {
            if (esTexto($c['tipo'])) { continue; }
            $celda = isset($r[$i]) ? $r[$i] : '';
            if ($celda !== '' && (float) $celda < 0) {
                $okV7 = false; $detV7 = 'negativo en ' . $c['id']; break 3;
            }
        }
    }
}
anotar($resultados, 'V7', 'No hay valores negativos', $okV7, $detV7);

// --- V8: 6 regiones y trimestres solo 1T a 4T ---
$catalogoRegiones = array(
    'Occidente y Bajío', 'Sur', 'Noroeste', 'Centro Sur y Oriente', 'Noreste', 'Ciudad de México'
);
$regiones = array();
foreach ($fInf as $r) { $regiones[$r[1]] = true; } // columna 2 = region
$okRegiones = (count($regiones) === 6);
foreach ($regiones as $reg => $_) {
    if (!in_array($reg, $catalogoRegiones, true)) { $okRegiones = false; }
}
$okTrim = true;
foreach ($fNac as $r) {
    if (!in_array($r[2], array('1T', '2T', '3T', '4T'), true)) { $okTrim = false; break; }
}
$okV8 = ($okRegiones && $okTrim);
anotar($resultados, 'V8', 'Hay 6 regiones y los trimestres son 1T a 4T', $okV8,
       'regiones=' . count($regiones) . ' trimestres_ok=' . ($okTrim ? 'si' : 'NO'));

// --- V9: valores de control (sección 6 del diseño) ---
// Nacional 20261T.
$filaUlt = null;
foreach ($fNac as $r) { if ($r[0] === '20261T') { $filaUlt = $r; break; } }
$ctrlNac = array(
    'sucursales' => 17612, 'cajeros' => 69810, 'tpv' => 1415931,
    'establecimientos_tpv' => 803206, 'corresponsales_unicos' => 65316,
    'cuentas_celular' => 128557974, 'trx_cajeros' => 194313002, 'trx_tpv' => 340520410,
);
$okV9 = ($filaUlt !== null);
$detV9 = ($filaUlt === null) ? 'no se encontró 20261T' : '';
if ($filaUlt !== null) {
    foreach ($ctrlNac as $id => $esp) {
        if (aEntero($filaUlt[$ixNac[$id]]) !== $esp) { $okV9 = false; $detV9 = 'nacional ' . $id; break; }
    }
}
// Sumas estatales (columnas ts_ de infraestructura) + población adulta.
if ($okV9) {
    $ctrlSum = array(
        'ts_sucursales' => 17605, 'ts_cajeros' => 69807, 'ts_tpv' => 1415927,
        'ts_establecimientos_tpv' => 803206, 'ts_corresponsales' => 65316,
        'ts_cuentas_trx_celular' => 128557974, 'ts_trx_cajeros' => 194313002, 'ts_trx_tpv' => 340520410,
    );
    foreach ($ctrlSum as $id => $esp) {
        $suma = 0;
        foreach ($fInf as $r) { $suma += (int) $r[$ixInfra[$id]]; }
        if ($suma !== $esp) { $okV9 = false; $detV9 = 'suma ' . $id . '=' . $suma; break; }
    }
}
if ($okV9) {
    $sumaPob = 0;
    foreach ($fInf as $r) { $sumaPob += (int) $r[$ixInfra['poblacion_adulta']]; }
    if ($sumaPob !== 102992063) { $okV9 = false; $detV9 = 'poblacion_adulta=' . $sumaPob; }
}
anotar($resultados, 'V9', 'Valores de control coinciden', $okV9, $detV9);

// --------------------------------------------------------------------------
// 4) Reporte PASA/FALLA.
// --------------------------------------------------------------------------
$todoOk = true;
$lineas = array();
$lineas[] = 'FinData — generar_datos.php';
$lineas[] = 'Validaciones de los CSV (corte 202603):';
$lineas[] = '';
foreach ($resultados as $v) {
    if (!$v['ok']) { $todoOk = false; }
    $etiqueta = $v['ok'] ? '[PASA]' : '[FALLA]';
    $linea = sprintf('%s %-3s %s', $etiqueta, $v['codigo'], $v['desc']);
    if ($v['detalle'] !== '') { $linea .= '  (' . $v['detalle'] . ')'; }
    $lineas[] = $linea;
}
$lineas[] = '';

if (!$todoOk) {
    $lineas[] = 'ABORTADO: hay validaciones en FALLA; no se escribió datos.sql.';
    echo implode("\n", $lineas) . "\n";
    exit(1);
}

// --------------------------------------------------------------------------
// 5) Construir datos.sql (un INSERT por fila).
// --------------------------------------------------------------------------

/** Arma los nombres de columna separados por coma. */
function nombresColumnas($ids) {
    return implode(', ', $ids);
}

/** Arma el VALUES de una fila, respetando texto/numero por tipo. */
function valoresFila($fila, $cols) {
    $vals = array();
    foreach ($cols as $i => $c) {
        $celda = isset($fila[$i]) ? $fila[$i] : '';
        $vals[] = esTexto($c['tipo']) ? sqlCadena($celda) : sqlNumero($celda);
    }
    return implode(', ', $vals);
}

$sql = array();
$sql[] = '-- ============================================================';
$sql[] = '-- datos.sql — FinData (corte CNBV 202603)';
$sql[] = '-- Generado desde los 4 CSV por generar_datos.php. NO editar a mano.';
$sql[] = '-- Regenerar con:  php datos/generar_datos.php';
$sql[] = '-- Validaciones V1-V9: OK';
$sql[] = '-- Orden de carga: primero esquema.sql, luego este archivo.';
$sql[] = '-- ============================================================';
$sql[] = '';
$sql[] = 'SET NAMES utf8mb4;';
$sql[] = '';

// 5a) entidad_federativa (columnas 1-8 de cualquier CSV estatal; usamos infra).
$idsEnt = array();
foreach ($dic['compartidas'] as $c) { $idsEnt[] = $c['id']; }
$sql[] = '-- entidad_federativa (32 filas)';
foreach ($fInf as $r) {
    $fila8 = array_slice($r, 0, 8);
    $sql[] = 'INSERT INTO entidad_federativa (' . nombresColumnas($idsEnt) . ') VALUES ('
           . valoresFila($fila8, $dic['compartidas']) . ');';
}
$sql[] = '';

// 5b) serie_historica_nacional.
$idsNac = array();
foreach ($colsNacional as $c) { $idsNac[] = $c['id']; }
$sql[] = '-- serie_historica_nacional (62 filas)';
foreach ($fNac as $r) {
    $sql[] = 'INSERT INTO serie_historica_nacional (' . nombresColumnas($idsNac) . ') VALUES ('
           . valoresFila($r, $colsNacional) . ');';
}
$sql[] = '';

// 5c) tablas temáticas estatales (clave_estado + 18 métricas).
$tablas = array(
    'infraestructura_estatal' => array($fInf, $dic['infraestructura_estados']),
    'captacion_estatal'       => array($fCap, $dic['captacion_estados']),
    'credito_estatal'         => array($fCre, $dic['credito_estados']),
);
foreach ($tablas as $nombre => $par) {
    list($filas, $colsMetricas) = $par;
    $ids = array_merge(array('clave_estado'), array_map(function ($c) { return $c['id']; }, $colsMetricas));
    $sql[] = '-- ' . $nombre . ' (32 filas)';
    foreach ($filas as $r) {
        // clave_estado (col 0) + métricas (cols 8..25).
        $valClave = sqlNumero($r[0]);
        $valMetricas = valoresFila(array_slice($r, 8, 18), $colsMetricas);
        $sql[] = 'INSERT INTO ' . $nombre . ' (' . nombresColumnas($ids) . ') VALUES ('
               . $valClave . ', ' . $valMetricas . ');';
    }
    $sql[] = '';
}

$contenido = implode("\n", $sql);
if (file_put_contents($RUTA_SALIDA, $contenido) === false) {
    $lineas[] = 'ERROR: no se pudo escribir ' . $RUTA_SALIDA;
    echo implode("\n", $lineas) . "\n";
    exit(1);
}

$numInserts = 32 + 62 + 32 + 32 + 32;
$lineas[] = 'OK: datos.sql escrito en datos/sql/datos.sql';
$lineas[] = '    ' . number_format(strlen($contenido)) . ' bytes, ' . $numInserts . ' INSERT.';
echo implode("\n", $lineas) . "\n";
exit(0);
