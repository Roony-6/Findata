<?php
/**
 * ExploradorControlador.php — Prepara la página de Explorador y la descarga CSV.
 *
 * Con los filtros validados obtiene las filas estatales y calcula los resúmenes,
 * las gráficas G5 y G6 y la tabla T1. Lo invocan explorador.php (mostrar) y
 * exportar.php (exportar).
 */
class ExploradorControlador {

    /** Consulta las filas filtradas y arma los resúmenes, las gráficas y la tabla. */
    public function mostrar() {
        $f     = Filtros::explorador($_GET);
        $tabla = CatalogoMetricas::tablaDe($f['tema']);
        $info  = CatalogoMetricas::info($f['metrica']);

        // Datos base filtrados (una sola consulta; el resto se calcula en PHP).
        $filas = Indicador::consultaEstatal($tabla, $f['metrica'], $f['region'], $f['claves']);

        // Resúmenes.
        $total = 0; $sumaPob = 0;
        foreach ($filas as $r) { $total += (int) $r['valor']; $sumaPob += (int) $r['poblacion_adulta']; }
        $n = count($filas);
        $resumen = array(
            'total'     => $total,
            'promedio'  => $n ? $total / $n : 0,
            'tasaGrupo' => $sumaPob ? ($total / $sumaPob * 10000) : 0,
            'n'         => $n,
        );

        // Totales por región (solo cuando no hay una sola región elegida).
        $porRegion = array();
        if ($f['region'] === 'Todas') {
            foreach ($filas as $r) {
                $reg = $r['region'];
                if (!isset($porRegion[$reg])) { $porRegion[$reg] = 0; }
                $porRegion[$reg] += (int) $r['valor'];
            }
            arsort($porRegion);
        }

        // G5: tasa por entidad, de mayor a menor.
        $g5 = $filas;
        usort($g5, function ($a, $b) { return ($b['tasa'] <=> $a['tasa']); });
        $graficaG5 = array(
            'id' => 'g5', 'titulo' => 'G5 · Cobertura por entidad (por 10,000 adultos)', 'eje' => 'Entidad',
            'datos' => array(
                'tipo' => 'barras', 'unidad' => 'por 10,000 adultos', 'decimales' => 1,
                'etiquetas' => array_map(function ($r) { return $r['estado']; }, $g5),
                'series' => array(array(
                    'nombre' => 'Tasa /10,000',
                    'valores' => array_map(function ($r) { return round((float) $r['tasa'], 1); }, $g5),
                )),
            ),
        );

        // G6: distribución por sector (barras apiladas al 100 %).
        $graficaG6 = $this->distribucionSector($f['tema'], $info, $tabla, $f['region'], $f['claves']);

        // T1: ordenar según los enlaces de encabezado.
        $t1 = $filas;
        $this->ordenar($t1, $f['orden'], $f['dir']);

        // Opciones del formulario.
        $temas = array('infraestructura' => 'Infraestructura', 'captacion' => 'Captación', 'credito' => 'Crédito');
        $metricasOpc = CatalogoMetricas::opcionesPorTema($f['tema']);
        $entidades = Entidad::listar();

        // Enlaces: orden de columnas de T1 y descarga CSV (conservan los filtros).
        $base = array('tema' => $f['tema'], 'region' => $f['region'], 'metrica' => $f['metrica'], 'entidades' => $f['claves']);
        $urlOrden = function ($col) use ($base, $f) {
            $dir = ($f['orden'] === $col && $f['dir'] === 'asc') ? 'desc' : 'asc';
            return 'explorador.php?' . http_build_query(array_merge($base, array('orden' => $col, 'dir' => $dir)));
        };
        $urlExport = 'exportar.php?' . http_build_query(array_merge($base, array('orden' => $f['orden'], 'dir' => $f['dir'])));

        $vista = new Vista();
        $vista->mostrar('explorador', array(
            'titulo' => 'Explorador', 'activo' => 'explorador',
            'f' => $f, 'info' => $info, 'temas' => $temas,
            'metricasOpc' => $metricasOpc, 'entidades' => $entidades,
            'resumen' => $resumen, 'porRegion' => $porRegion,
            'graficaG5' => $graficaG5, 'graficaG6' => $graficaG6,
            't1' => $t1, 'urlOrden' => $urlOrden, 'urlExport' => $urlExport,
        ));
    }

    /** Descarga en CSV la consulta actual (fputcsv hacia php://output). */
    public function exportar() {
        $f     = Filtros::explorador($_GET);
        $tabla = CatalogoMetricas::tablaDe($f['tema']);
        $filas = Indicador::consultaEstatal($tabla, $f['metrica'], $f['region'], $f['claves']);
        $this->ordenar($filas, $f['orden'], $f['dir']);

        $nombre = 'findata_' . $f['tema'] . '_' . $f['metrica'] . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $nombre . '"');

        $salida = fopen('php://output', 'w');
        // El 5.º parámetro ($escape = '') evita un aviso en PHP 8.4 y es válido desde 7.4.
        fputcsv($salida, array('clave_estado', 'estado', 'region', 'poblacion_adulta', $f['metrica'], 'tasa_por_10000'), ',', '"', '');
        foreach ($filas as $r) {
            fputcsv($salida, array(
                $r['clave_estado'], $r['estado'], $r['region'], $r['poblacion_adulta'],
                (int) $r['valor'], round((float) $r['tasa'], 2),
            ), ',', '"', '');
        }
        fclose($salida);
    }

    /**
     * Arma la gráfica G6 (distribución por sector, apilada al 100 %).
     * Si el concepto de la métrica solo existe en un sector, devuelve un aviso.
     */
    private function distribucionSector($tema, $info, $tabla, $region, $claves) {
        $concepto = $info['concepto'];
        if ($tema === 'infraestructura') {
            $total = 'ts_' . $concepto;
            $posibles = array('bm_' . $concepto => 'Banca múltiple', 'bd_' . $concepto => 'Banca de desarrollo');
            $restoLabel = 'Otros sectores';
        } else {
            $total = 'ts_banca_' . $concepto;
            $posibles = array('bm_' . $concepto => 'Banca múltiple');
            $restoLabel = 'Otra banca';
        }

        $segmentos = array();
        foreach ($posibles as $col => $lab) {
            if (CatalogoMetricas::existe($tema, $col)) { $segmentos[$col] = $lab; }
        }
        if (!CatalogoMetricas::existe($tema, $total) || empty($segmentos)) {
            return array('aviso' => 'Esta métrica solo existe para un sector; no hay distribución que mostrar.');
        }

        $cols = array_merge(array($total), array_keys($segmentos));
        $filas = Indicador::consultaColumnas($tabla, $cols, $region, $claves);

        $etiquetas = array();
        $vals = array();
        foreach ($segmentos as $lab) { $vals[$lab] = array(); }
        $vals[$restoLabel] = array();
        foreach ($filas as $r) {
            $etiquetas[] = $r['estado'];
            $tot = (float) $r[$total];
            $sumaSeg = 0;
            foreach ($segmentos as $col => $lab) {
                $v = (float) $r[$col];
                $sumaSeg += $v;
                $vals[$lab][] = $tot > 0 ? round($v / $tot * 100, 1) : 0;
            }
            $vals[$restoLabel][] = $tot > 0 ? round(($tot - $sumaSeg) / $tot * 100, 1) : 0;
        }

        $series = array();
        foreach ($vals as $lab => $v) { $series[] = array('nombre' => $lab, 'valores' => $v); }

        return array(
            'id' => 'g6', 'titulo' => 'G6 · Distribución por sector (' . $info['etiqueta'] . ')', 'eje' => 'Entidad',
            'datos' => array('tipo' => 'apiladas_100', 'etiquetas' => $etiquetas, 'series' => $series,
                             'unidad' => '%', 'decimales' => 1),
        );
    }

    /** Ordena las filas de T1 por una columna validada, de forma ascendente o descendente. */
    private function ordenar(&$filas, $orden, $dir) {
        usort($filas, function ($a, $b) use ($orden) {
            $va = $a[$orden]; $vb = $b[$orden];
            if (is_numeric($va) && is_numeric($vb)) { return ($va <=> $vb); }
            return strcmp((string) $va, (string) $vb);
        });
        if ($dir === 'desc') { $filas = array_reverse($filas); }
    }
}
