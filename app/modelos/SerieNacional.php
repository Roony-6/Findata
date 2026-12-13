<?php
/**
 * SerieNacional.php — Consultas sobre la serie histórica nacional.
 *
 * Lee la tabla serie_historica_nacional (totales del país por trimestre).
 * La usa InicioControlador para los KPI (G1) y las gráficas de evolución (G2, G3).
 */
class SerieNacional {

    /** KPIs del último corte (20261T): sucursales, cajeros, tpv y corresponsales. */
    public static function obtenerKpis() {
        $sql = 'SELECT clave_periodo, sucursales, cajeros, tpv, corresponsales_unicos
                FROM serie_historica_nacional
                ORDER BY clave_periodo DESC
                LIMIT 1';
        $fila = Conexion::obtener()->query($sql)->fetch();
        return $fila ? $fila : array();
    }

    /**
     * Devuelve la serie de un indicador filtrada por años y trimestre.
     *
     * El indicador se revalida contra la lista blanca antes de usarlo como nombre
     * de columna, por lo que es seguro interpolarlo en el SQL.
     *
     * @return array Filas con [clave_periodo, anio, trimestre, valor].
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
