<?php
/**
 * SerieNacional.php — Consulta la tabla serie_historica_nacional (datos del país).
 * La usa InicioControlador para los KPI (G1) y las gráficas G2 y G3.
 */
class SerieNacional {

    /** KPIs del último corte (20261T): sucursales, cajeros, tpv, corresponsales. */
    public static function obtenerKpis() {
        $sql = 'SELECT clave_periodo, sucursales, cajeros, tpv, corresponsales_unicos
                FROM serie_historica_nacional
                ORDER BY clave_periodo DESC
                LIMIT 1';
        $fila = Conexion::obtener()->query($sql)->fetch();
        return $fila ? $fila : array();
    }

    /**
     * Serie de un indicador filtrada por años y trimestre.
     * $indicador se re-valida contra la lista blanca antes de usarlo como columna.
     * @return array filas [clave_periodo, anio, trimestre, valor]
     */
    public static function obtenerSerie($indicador, $desde, $hasta, $trimestre) {
        // Seguridad: el nombre de columna solo puede salir de la lista blanca.
        $permitidos = array_merge(
            array_keys(Filtros::indicadoresInfra()),
            array_keys(Filtros::indicadoresCaptCred())
        );
        if (!in_array($indicador, $permitidos, true)) { $indicador = 'sucursales'; }

        $sql = 'SELECT clave_periodo, anio, trimestre, ' . $indicador . ' AS valor
                FROM serie_historica_nacional
                WHERE anio BETWEEN :desde AND :hasta';
        $params = array(':desde' => $desde, ':hasta' => $hasta);
        if ($trimestre !== 'Todos') {
            $sql .= ' AND trimestre = :trim';
            $params[':trim'] = $trimestre;
        }
        $sql .= ' ORDER BY clave_periodo';

        $st = Conexion::obtener()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }
}
