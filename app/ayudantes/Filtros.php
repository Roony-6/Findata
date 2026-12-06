<?php
/**
 * Filtros.php — Valida la entrada ($_GET) contra listas blancas y aplica
 * valores por defecto. Regla de seguridad: ningún nombre de columna sale de
 * $_GET directo; solo de estas listas blancas.
 * (En la Fase 4 se amplía con los filtros del Explorador.)
 */
class Filtros {

    const ANIO_MIN = 2010;
    const ANIO_MAX = 2026;

    /** Lista blanca: indicadores de infraestructura de la serie nacional (G2). */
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

    /** Lista blanca: indicadores de captación/crédito de la serie nacional (G3). */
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

    /** Valida y normaliza los filtros de la página de Inicio (F1). */
    public static function f1(array $get) {
        $desde = self::anio(isset($get['desde']) ? $get['desde'] : null, self::ANIO_MIN);
        $hasta = self::anio(isset($get['hasta']) ? $get['hasta'] : null, self::ANIO_MAX);
        if ($desde > $hasta) { $tmp = $desde; $desde = $hasta; $hasta = $tmp; } // se corrigen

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

    /** Un año válido entre 2010 y 2026, o el valor por defecto. */
    private static function anio($valor, $defecto) {
        if ($valor === null || !ctype_digit((string) $valor)) { return $defecto; }
        $n = (int) $valor;
        if ($n < self::ANIO_MIN || $n > self::ANIO_MAX) { return $defecto; }
        return $n;
    }
}
