<?php
/**
 * Filtros.php — Valida y normaliza la entrada ($_GET) contra listas blancas.
 *
 * Es la capa de seguridad de la entrada: aplica valores por defecto y garantiza
 * que ningún nombre de tabla o columna provenga directamente de $_GET, sino solo
 * de estas listas blancas o del catálogo de métricas.
 */
class Filtros {

    const ANIO_MIN = 2010;
    const ANIO_MAX = 2026;

    /** Lista blanca de indicadores de infraestructura de la serie nacional (gráfica G2). */
    public static function indicadoresInfra() {
        return array(
            'sucursales'            => 'Sucursales',
            'cajeros'               => 'Cajeros automáticos',
            'tpv'                   => 'TPV',
            'establecimientos_tpv'  => 'Establecimientos con TPV',
            'corresponsales_unicos' => 'Corresponsales únicos',
            'cuentas_celular'       => 'Cuentas ligadas a celular',
            'trx_cajeros'           => 'Transacciones en cajeros',
            'trx_tpv'               => 'Transacciones en TPV',
        );
    }

    /** Lista blanca de indicadores de captación/crédito de la serie nacional (gráfica G3). */
    public static function indicadoresCaptCred() {
        return array(
            'capt_banca_ahorro'      => 'Captación — Ahorro',
            'capt_banca_plazo'       => 'Captación — Plazo',
            'capt_banca_total'       => 'Captación — Total',
            'cred_banca_personal'    => 'Crédito — Personal',
            'cred_banca_nomina'      => 'Crédito — Nómina',
            'cred_banca_hipotecario' => 'Crédito — Hipotecario',
            'cred_banca_total'       => 'Crédito — Total',
        );
    }

    /** Las 6 regiones del catálogo de la CNBV. */
    public static function regiones() {
        return array('Occidente y Bajío', 'Sur', 'Noroeste', 'Centro Sur y Oriente', 'Noreste', 'Ciudad de México');
    }

    /**
     * Valida los filtros de la página de Inicio (F1): rango de años, trimestre e
     * indicadores de las gráficas G2 y G3. Devuelve siempre valores seguros.
     */
    public static function f1(array $get) {
        $desde = self::anio(isset($get['desde']) ? $get['desde'] : null, self::ANIO_MIN);
        $hasta = self::anio(isset($get['hasta']) ? $get['hasta'] : null, self::ANIO_MAX);
        if ($desde > $hasta) { $tmp = $desde; $desde = $hasta; $hasta = $tmp; } // años invertidos: se corrigen

        $trim = isset($get['trimestre']) ? $get['trimestre'] : 'Todos';
        if (!in_array($trim, array('Todos', '1T', '2T', '3T', '4T'), true)) { $trim = 'Todos'; }

        $infra = self::indicadoresInfra();
        $g2 = isset($get['g2']) ? $get['g2'] : 'sucursales';
        if (!isset($infra[$g2])) { $g2 = 'sucursales'; }

        $captcred = self::indicadoresCaptCred();
        $g3 = isset($get['g3']) ? $get['g3'] : 'capt_banca_total';
        if (!isset($captcred[$g3])) { $g3 = 'capt_banca_total'; }

        return array('desde' => $desde, 'hasta' => $hasta, 'trimestre' => $trim, 'g2' => $g2, 'g3' => $g3);
    }

    /**
     * Valida los filtros del Explorador: tema, región, entidades, métrica y orden
     * de la tabla. La métrica se valida contra el catálogo del tema elegido.
     */
    public static function explorador(array $get) {
        // Tema (dimensión temática).
        $tema = isset($get['tema']) ? $get['tema'] : 'infraestructura';
        if (!in_array($tema, array('infraestructura', 'captacion', 'credito'), true)) { $tema = 'infraestructura'; }

        // Región.
        $region = isset($get['region']) ? $get['region'] : 'Todas';
        if ($region !== 'Todas' && !in_array($region, self::regiones(), true)) { $region = 'Todas'; }

        // Métrica: debe pertenecer al tema (lista blanca del catálogo).
        $metrica = isset($get['metrica']) ? $get['metrica'] : '';
        if (!CatalogoMetricas::existe($tema, $metrica)) { $metrica = self::metricaDefecto($tema); }

        // Entidades: solo se aceptan claves válidas dentro de la región elegida.
        $claves = array();
        if (isset($get['entidades']) && is_array($get['entidades'])) {
            $validas = Entidad::clavesPorRegion($region);
            foreach ($get['entidades'] as $c) {
                if (ctype_digit((string) $c) && in_array((int) $c, $validas, true)) {
                    $claves[] = (int) $c;
                }
            }
        }
        // Sin selección = todas las de la región (así lo interpreta la consulta).

        // Orden de la tabla T1: columna de la lista blanca y dirección asc/desc.
        $columnas = array('clave_estado', 'estado', 'region', 'poblacion_adulta', 'valor', 'tasa');
        $orden = isset($get['orden']) ? $get['orden'] : 'tasa';
        if (!in_array($orden, $columnas, true)) { $orden = 'tasa'; }
        $dir = isset($get['dir']) ? strtolower($get['dir']) : 'desc';
        if (!in_array($dir, array('asc', 'desc'), true)) { $dir = 'desc'; }

        return array('tema' => $tema, 'region' => $region, 'metrica' => $metrica,
                     'claves' => $claves, 'orden' => $orden, 'dir' => $dir);
    }

    /** Métrica mostrada por defecto en cada tema. */
    public static function metricaDefecto($tema) {
        if ($tema === 'infraestructura') { return 'ts_sucursales'; }
        $ids = CatalogoMetricas::idsDe($tema);
        return !empty($ids) ? $ids[0] : '';
    }

    /** Devuelve un año válido entre ANIO_MIN y ANIO_MAX, o el valor por defecto. */
    private static function anio($valor, $defecto) {
        if ($valor === null || !ctype_digit((string) $valor)) { return $defecto; }
        $n = (int) $valor;
        if ($n < self::ANIO_MIN || $n > self::ANIO_MAX) { return $defecto; }
        return $n;
    }
}
